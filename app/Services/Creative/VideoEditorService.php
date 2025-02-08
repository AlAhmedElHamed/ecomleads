<?php

namespace App\Services\Creative;

use FFMpeg\FFMpeg;
use FFMpeg\Coordinate\TimeCode;
use FFMpeg\Coordinate\Dimension;
use FFMpeg\Filters\Video\VideoFilters;
use FFMpeg\Format\Video\X264;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VideoEditorService
{
    protected FFMpeg $ffmpeg;
    protected string $storageDir = 'creatives/videos';
    protected array $allowedExtensions = ['mp4', 'mov', 'avi', 'webm'];
    protected array $allowedMimeTypes = [
        'video/mp4',
        'video/quicktime',
        'video/x-msvideo',
        'video/webm',
    ];

    public function __construct()
    {
        $this->ffmpeg = FFMpeg::create([
            'ffmpeg.binaries' => config('ffmpeg.ffmpeg_path'),
            'ffprobe.binaries' => config('ffmpeg.ffprobe_path'),
            'timeout' => 3600,
            'ffmpeg.threads' => 12,
        ]);
    }

    public function createVideo(array $data): string
    {
        $video = $this->ffmpeg->open($data['source']);
        
        if (isset($data['duration'])) {
            $video->filters()
                  ->clip(TimeCode::fromSeconds(0), TimeCode::fromSeconds($data['duration']));
        }

        if (isset($data['dimensions'])) {
            $video->filters()
                  ->resize(new Dimension($data['dimensions']['width'], $data['dimensions']['height']));
        }

        if (isset($data['watermark'])) {
            $video->filters()
                  ->watermark($data['watermark']['path'], [
                      'position' => $data['watermark']['position'] ?? 'bottom-right',
                      'x' => $data['watermark']['x'] ?? 10,
                      'y' => $data['watermark']['y'] ?? 10,
                  ]);
        }

        $filename = $this->generateFilename();
        $format = new X264();
        $format->setKiloBitrate($data['bitrate'] ?? 2000);

        $video->save($format, Storage::disk('public')->path($this->storageDir . '/' . $filename));

        return $filename;
    }

    public function trim(string $filename, float $start, float $duration): string
    {
        $video = $this->ffmpeg->open(Storage::disk('public')->path($this->storageDir . '/' . $filename));
        
        $video->filters()
              ->clip(TimeCode::fromSeconds($start), TimeCode::fromSeconds($duration));

        $newFilename = $this->generateFilename();
        $format = new X264();
        
        $video->save($format, Storage::disk('public')->path($this->storageDir . '/' . $newFilename));

        return $newFilename;
    }

    public function resize(string $filename, int $width, int $height): string
    {
        $video = $this->ffmpeg->open(Storage::disk('public')->path($this->storageDir . '/' . $filename));
        
        $video->filters()
              ->resize(new Dimension($width, $height));

        $newFilename = $this->generateFilename();
        $format = new X264();
        
        $video->save($format, Storage::disk('public')->path($this->storageDir . '/' . $newFilename));

        return $newFilename;
    }

    public function addWatermark(string $filename, string $watermarkPath, array $options = []): string
    {
        $video = $this->ffmpeg->open(Storage::disk('public')->path($this->storageDir . '/' . $filename));
        
        $video->filters()
              ->watermark($watermarkPath, [
                  'position' => $options['position'] ?? 'bottom-right',
                  'x' => $options['x'] ?? 10,
                  'y' => $options['y'] ?? 10,
              ]);

        $newFilename = $this->generateFilename();
        $format = new X264();
        
        $video->save($format, Storage::disk('public')->path($this->storageDir . '/' . $newFilename));

        return $newFilename;
    }

    public function addText(string $filename, string $text, array $options = []): string
    {
        $video = $this->ffmpeg->open(Storage::disk('public')->path($this->storageDir . '/' . $filename));
        
        $filter = "drawtext=text='" . addslashes($text) . "'";
        $filter .= ":fontsize=" . ($options['size'] ?? 24);
        $filter .= ":fontcolor=" . ($options['color'] ?? 'white');
        $filter .= ":x=" . ($options['x'] ?? 10);
        $filter .= ":y=" . ($options['y'] ?? 10);
        
        if (isset($options['font'])) {
            $filter .= ":fontfile='" . $options['font'] . "'";
        }

        $video->filters()
              ->custom($filter);

        $newFilename = $this->generateFilename();
        $format = new X264();
        
        $video->save($format, Storage::disk('public')->path($this->storageDir . '/' . $newFilename));

        return $newFilename;
    }

    public function concat(array $filenames): string
    {
        $videos = [];
        foreach ($filenames as $filename) {
            $videos[] = $this->ffmpeg->open(Storage::disk('public')->path($this->storageDir . '/' . $filename));
        }

        $newFilename = $this->generateFilename();
        $format = new X264();
        
        $this->ffmpeg->concat($videos)
                    ->saveFromSameCodecs(Storage::disk('public')->path($this->storageDir . '/' . $newFilename), true);

        return $newFilename;
    }

    public function resizeForPlatform(string $filename, string $platform, string $adFormat): string
    {
        $dimensions = $this->getPlatformDimensions($platform, $adFormat);
        return $this->resize($filename, $dimensions['width'], $dimensions['height']);
    }

    protected function generateFilename(): string
    {
        return Str::uuid() . '.mp4';
    }

    protected function getPlatformDimensions(string $platform, string $adFormat): array
    {
        return match("$platform:$adFormat") {
            'facebook:feed' => ['width' => 1280, 'height' => 720],
            'facebook:story' => ['width' => 1080, 'height' => 1920],
            'instagram:feed' => ['width' => 1080, 'height' => 1080],
            'instagram:story' => ['width' => 1080, 'height' => 1920],
            'linkedin:feed' => ['width' => 1920, 'height' => 1080],
            'twitter:feed' => ['width' => 1280, 'height' => 720],
            default => ['width' => 1280, 'height' => 720],
        };
    }
}
