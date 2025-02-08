<?php

namespace App\Services\Creative;

use App\Models\Asset;
use App\Models\VideoTemplate;
use FFMpeg\FFMpeg;
use FFMpeg\Coordinate\TimeCode;
use FFMpeg\Coordinate\Dimension;
use FFMpeg\Format\Video\X264;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VideoCreationService
{
    protected $ffmpeg;
    protected $outputFormat;

    public function __construct()
    {
        $this->ffmpeg = FFMpeg::create([
            'ffmpeg.binaries' => config('video.ffmpeg_path'),
            'ffprobe.binaries' => config('video.ffprobe_path'),
            'timeout' => 3600,
            'threads' => 12,
        ]);

        $this->outputFormat = new X264('aac', 'libx264');
    }

    public function createVideo(VideoTemplate $template, array $data): Asset
    {
        $outputPath = $this->generateOutputPath();
        $video = $this->ffmpeg->open($template->asset->path);

        // Apply video configurations
        $this->applyVideoConfigurations($video, $data);

        // Add overlays (text, images, logos)
        if (!empty($data['overlays'])) {
            $this->addOverlays($video, $data['overlays']);
        }

        // Add audio if specified
        if (!empty($data['audio'])) {
            $this->addAudio($video, $data['audio']);
        }

        // Add transitions if specified
        if (!empty($data['transitions'])) {
            $this->addTransitions($video, $data['transitions']);
        }

        // Save the video
        $video->save($this->outputFormat, $outputPath);

        // Create asset record
        return Asset::create([
            'name' => $data['name'] ?? basename($outputPath),
            'type' => 'video',
            'mime_type' => 'video/mp4',
            'size' => filesize($outputPath),
            'path' => $outputPath,
            'disk' => config('filesystems.default'),
            'team_id' => $data['team_id'],
            'created_by' => $data['created_by'],
            'metadata' => [
                'duration' => $this->getVideoDuration($outputPath),
                'dimensions' => $this->getVideoDimensions($outputPath),
                'template_id' => $template->id,
                'settings' => $data,
            ],
        ]);
    }

    public function addWatermark(Asset $video, Asset $watermark, array $options = []): Asset
    {
        $outputPath = $this->generateOutputPath();
        $videoFile = $this->ffmpeg->open($video->path);

        $position = $options['position'] ?? 'bottom-right';
        $opacity = $options['opacity'] ?? 0.8;

        // Add watermark with position and opacity
        $filter = $this->getWatermarkFilter($position, $opacity);
        $videoFile
            ->addFilter($filter)
            ->addFilter(['-i', $watermark->path]);

        $videoFile->save($this->outputFormat, $outputPath);

        return Asset::create([
            'name' => 'watermarked_' . $video->name,
            'type' => 'video',
            'mime_type' => 'video/mp4',
            'size' => filesize($outputPath),
            'path' => $outputPath,
            'disk' => config('filesystems.default'),
            'team_id' => $video->team_id,
            'created_by' => auth()->id(),
            'metadata' => array_merge($video->metadata ?? [], [
                'watermark' => [
                    'asset_id' => $watermark->id,
                    'options' => $options,
                ],
            ]),
        ]);
    }

    public function trim(Asset $video, int $startTime, int $duration): Asset
    {
        $outputPath = $this->generateOutputPath();
        $videoFile = $this->ffmpeg->open($video->path);

        $videoFile
            ->filters()
            ->clip(TimeCode::fromSeconds($startTime), TimeCode::fromSeconds($duration));

        $videoFile->save($this->outputFormat, $outputPath);

        return Asset::create([
            'name' => 'trimmed_' . $video->name,
            'type' => 'video',
            'mime_type' => 'video/mp4',
            'size' => filesize($outputPath),
            'path' => $outputPath,
            'disk' => config('filesystems.default'),
            'team_id' => $video->team_id,
            'created_by' => auth()->id(),
            'metadata' => array_merge($video->metadata ?? [], [
                'trim' => [
                    'start_time' => $startTime,
                    'duration' => $duration,
                ],
            ]),
        ]);
    }

    public function resize(Asset $video, int $width, int $height): Asset
    {
        $outputPath = $this->generateOutputPath();
        $videoFile = $this->ffmpeg->open($video->path);

        $videoFile
            ->filters()
            ->resize(new Dimension($width, $height));

        $videoFile->save($this->outputFormat, $outputPath);

        return Asset::create([
            'name' => "resized_{$width}x{$height}_" . $video->name,
            'type' => 'video',
            'mime_type' => 'video/mp4',
            'size' => filesize($outputPath),
            'path' => $outputPath,
            'disk' => config('filesystems.default'),
            'team_id' => $video->team_id,
            'created_by' => auth()->id(),
            'metadata' => array_merge($video->metadata ?? [], [
                'resize' => [
                    'width' => $width,
                    'height' => $height,
                ],
            ]),
        ]);
    }

    protected function applyVideoConfigurations($video, array $data): void
    {
        $filters = $video->filters();

        // Apply resolution if specified
        if (!empty($data['resolution'])) {
            $filters->resize(new Dimension(
                $data['resolution']['width'],
                $data['resolution']['height']
            ));
        }

        // Apply framerate if specified
        if (!empty($data['framerate'])) {
            $filters->framerate(new \FFMpeg\Coordinate\FrameRate($data['framerate']));
        }

        // Apply video codec settings
        if (!empty($data['codec_settings'])) {
            $this->outputFormat
                ->setKiloBitrate($data['codec_settings']['bitrate'] ?? 1000)
                ->setAudioKiloBitrate($data['codec_settings']['audio_bitrate'] ?? 128);
        }
    }

    protected function addOverlays($video, array $overlays): void
    {
        foreach ($overlays as $overlay) {
            switch ($overlay['type']) {
                case 'text':
                    $this->addTextOverlay($video, $overlay);
                    break;
                case 'image':
                    $this->addImageOverlay($video, $overlay);
                    break;
                case 'shape':
                    $this->addShapeOverlay($video, $overlay);
                    break;
            }
        }
    }

    protected function addTextOverlay($video, array $overlay): void
    {
        $filter = sprintf(
            'drawtext=text=\'%s\':fontfile=\'%s\':fontsize=%d:fontcolor=%s:x=%s:y=%s',
            $overlay['text'],
            $overlay['font'] ?? '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',
            $overlay['size'] ?? 24,
            $overlay['color'] ?? 'white',
            $overlay['x'] ?? '(w-text_w)/2',
            $overlay['y'] ?? '(h-text_h)/2'
        );

        $video->addFilter($filter);
    }

    protected function addImageOverlay($video, array $overlay): void
    {
        $filter = sprintf(
            'overlay=%s:%s',
            $overlay['x'] ?? '(W-w)/2',
            $overlay['y'] ?? '(H-h)/2'
        );

        $video
            ->addFilter(['-i', $overlay['path']])
            ->addFilter($filter);
    }

    protected function addAudio($video, array $audio): void
    {
        $video
            ->addFilter(['-i', $audio['path']])
            ->addFilter(['-map', '0:v:0'])
            ->addFilter(['-map', '1:a:0']);

        if (!empty($audio['volume'])) {
            $video->addFilter(['volume=' . $audio['volume']]);
        }
    }

    protected function addTransitions($video, array $transitions): void
    {
        foreach ($transitions as $transition) {
            $filter = $this->getTransitionFilter($transition);
            $video->addFilter($filter);
        }
    }

    protected function getTransitionFilter(array $transition): string
    {
        $filters = [
            'fade' => 'fade=t=%s:st=%d:d=%d',
            'dissolve' => 'dissolve=duration=%d',
            'wipe' => 'wipe=duration=%d:type=%s',
        ];

        return sprintf(
            $filters[$transition['type']],
            ...array_values($transition['params'])
        );
    }

    protected function getWatermarkFilter(string $position, float $opacity): string
    {
        $positions = [
            'top-left' => '10:10',
            'top-right' => 'W-w-10:10',
            'bottom-left' => '10:H-h-10',
            'bottom-right' => 'W-w-10:H-h-10',
            'center' => '(W-w)/2:(H-h)/2',
        ];

        return sprintf(
            'overlay=%s:alpha=%f',
            $positions[$position] ?? $positions['bottom-right'],
            $opacity
        );
    }

    protected function generateOutputPath(): string
    {
        return Storage::path(
            'videos/generated/' . 
            date('Y/m/d') . '/' . 
            Str::uuid() . '.mp4'
        );
    }

    protected function getVideoDuration(string $path): float
    {
        $ffprobe = $this->ffmpeg->getFFProbe();
        return $ffprobe
            ->format($path)
            ->get('duration');
    }

    protected function getVideoDimensions(string $path): array
    {
        $ffprobe = $this->ffmpeg->getFFProbe();
        $dimensions = $ffprobe
            ->streams($path)
            ->videos()
            ->first()
            ->getDimensions();

        return [
            'width' => $dimensions->getWidth(),
            'height' => $dimensions->getHeight(),
        ];
    }
}
