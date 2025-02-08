<?php

namespace App\Services\Creative\Filters;

use Intervention\Image\Filters\FilterInterface;
use Intervention\Image\Image;

class BrandFilter implements FilterInterface
{
    protected array $params;

    public function __construct(array $params = [])
    {
        $this->params = array_merge([
            'brightness' => 10,
            'contrast' => 10,
            'saturation' => 20,
            'overlay_color' => '#000000',
            'overlay_opacity' => 0.1,
        ], $params);
    }

    public function applyFilter(Image $image): Image
    {
        // Adjust basic parameters
        $image->brightness($this->params['brightness'])
              ->contrast($this->params['contrast']);

        // Apply color overlay
        $overlay = clone $image;
        $overlay->fill($this->params['overlay_color'])
                ->opacity($this->params['overlay_opacity']);
        
        $image->insert($overlay, 'top-left', 0, 0);

        // Adjust color saturation
        if ($this->params['saturation'] !== 0) {
            $image->colorize($this->params['saturation'], 0, 0);
        }

        return $image;
    }
}
