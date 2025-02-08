<?php

namespace App\Services\Creative;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Intervention\Image\Filters\FilterInterface;

class ImageEditorService
{
    protected string $storageDir = 'creatives/images';
    protected array $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    protected array $allowedMimeTypes = [
        'image/jpeg',
        'image/png',
        'image/gif',
        'image/webp',
    ];

    public function createImage(array $data): string
    {
        $image = Image::canvas(
            $data['width'] ?? 1200,
            $data['height'] ?? 628,
            $data['background'] ?? '#ffffff'
        );

        if (isset($data['elements'])) {
            foreach ($data['elements'] as $element) {
                $this->addElement($image, $element);
            }
        }

        $filename = $this->generateFilename();
        $this->saveImage($image, $filename, $data['format'] ?? 'jpg', $data['quality'] ?? 90);

        return $filename;
    }

    public function editImage(string $filename, array $operations): string
    {
        $image = Image::make(Storage::disk('public')->path($this->storageDir . '/' . $filename));

        foreach ($operations as $operation) {
            $this->applyOperation($image, $operation);
        }

        $newFilename = $this->generateFilename();
        $this->saveImage($image, $newFilename);

        return $newFilename;
    }

    public function applyFilter(string $filename, string $filterName, array $params = []): string
    {
        $image = Image::make(Storage::disk('public')->path($this->storageDir . '/' . $filename));
        
        $filterClass = "App\\Services\\Creative\\Filters\\{$filterName}Filter";
        if (class_exists($filterClass)) {
            $filter = new $filterClass($params);
            if ($filter instanceof FilterInterface) {
                $image->filter($filter);
            }
        }

        $newFilename = $this->generateFilename();
        $this->saveImage($image, $newFilename);

        return $newFilename;
    }

    public function resizeForPlatform(string $filename, string $platform, string $adFormat): string
    {
        $dimensions = $this->getPlatformDimensions($platform, $adFormat);
        
        $image = Image::make(Storage::disk('public')->path($this->storageDir . '/' . $filename));
        $image->fit($dimensions['width'], $dimensions['height']);

        $newFilename = $this->generateFilename();
        $this->saveImage($image, $newFilename);

        return $newFilename;
    }

    protected function addElement($image, array $element): void
    {
        switch ($element['type']) {
            case 'text':
                $image->text($element['content'], $element['x'], $element['y'], function ($font) use ($element) {
                    $font->file($element['font'] ?? public_path('fonts/OpenSans-Regular.ttf'));
                    $font->size($element['size'] ?? 24);
                    $font->color($element['color'] ?? '#000000');
                    $font->align($element['align'] ?? 'left');
                    if (isset($element['angle'])) {
                        $font->angle($element['angle']);
                    }
                });
                break;

            case 'image':
                $overlay = Image::make($element['path']);
                if (isset($element['width'], $element['height'])) {
                    $overlay->fit($element['width'], $element['height']);
                }
                $image->insert($overlay, $element['position'] ?? 'top-left', $element['x'] ?? 0, $element['y'] ?? 0);
                break;

            case 'shape':
                switch ($element['shape']) {
                    case 'rectangle':
                        $image->rectangle(
                            $element['x1'],
                            $element['y1'],
                            $element['x2'],
                            $element['y2'],
                            function ($draw) use ($element) {
                                $this->configureShape($draw, $element);
                            }
                        );
                        break;
                    case 'circle':
                        $image->circle(
                            $element['diameter'],
                            $element['x'],
                            $element['y'],
                            function ($draw) use ($element) {
                                $this->configureShape($draw, $element);
                            }
                        );
                        break;
                }
                break;
        }
    }

    protected function applyOperation($image, array $operation): void
    {
        switch ($operation['type']) {
            case 'resize':
                $image->resize($operation['width'], $operation['height'], function ($constraint) use ($operation) {
                    if ($operation['maintain_aspect'] ?? true) {
                        $constraint->aspectRatio();
                    }
                    if ($operation['prevent_upsizing'] ?? true) {
                        $constraint->upsize();
                    }
                });
                break;

            case 'crop':
                $image->crop($operation['width'], $operation['height'], $operation['x'], $operation['y']);
                break;

            case 'rotate':
                $image->rotate($operation['angle']);
                break;

            case 'flip':
                $image->flip($operation['direction']);
                break;

            case 'adjust':
                if (isset($operation['brightness'])) {
                    $image->brightness($operation['brightness']);
                }
                if (isset($operation['contrast'])) {
                    $image->contrast($operation['contrast']);
                }
                if (isset($operation['gamma'])) {
                    $image->gamma($operation['gamma']);
                }
                break;

            case 'filter':
                if (isset($operation['name'])) {
                    $this->applyFilter($image, $operation['name'], $operation['params'] ?? []);
                }
                break;
        }
    }

    protected function configureShape($draw, array $element): void
    {
        if (isset($element['background'])) {
            $draw->background($element['background']);
        }
        if (isset($element['border_color'])) {
            $draw->border($element['border_width'] ?? 1, $element['border_color']);
        }
    }

    protected function generateFilename(): string
    {
        return Str::uuid() . '.jpg';
    }

    protected function saveImage($image, string $filename, string $format = 'jpg', int $quality = 90): void
    {
        $image->save(
            Storage::disk('public')->path($this->storageDir . '/' . $filename),
            $quality,
            $format
        );
    }

    protected function getPlatformDimensions(string $platform, string $adFormat): array
    {
        return match("$platform:$adFormat") {
            'facebook:feed' => ['width' => 1200, 'height' => 628],
            'facebook:story' => ['width' => 1080, 'height' => 1920],
            'instagram:feed' => ['width' => 1080, 'height' => 1080],
            'instagram:story' => ['width' => 1080, 'height' => 1920],
            'linkedin:feed' => ['width' => 1200, 'height' => 627],
            'twitter:feed' => ['width' => 1200, 'height' => 675],
            default => ['width' => 1200, 'height' => 628],
        };
    }
}
