<?php

namespace App\View\Components;

use Illuminate\View\Component;

class MetricCard extends Component
{
    public string $title;
    public string $value;
    public ?string $change = null;
    public ?string $trend = null;
    public ?string $description = null;

    public function __construct(
        string $title,
        string $value,
        ?string $change = null,
        ?string $trend = null,
        ?string $description = null
    ) {
        $this->title = $title;
        $this->value = $value;
        $this->change = $change;
        $this->trend = $trend;
        $this->description = $description;
    }

    public function render()
    {
        return view('components.metric-card');
    }
}
