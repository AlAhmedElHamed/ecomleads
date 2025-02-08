<?php

namespace App\Livewire\AbTests;

use App\Models\AbTest;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class ViewAbTestResults extends Component
{
    public AbTest $abTest;
    public $selectedMetric;

    public function mount(AbTest $abTest)
    {
        $this->authorize('view', $abTest);
        $this->abTest = $abTest->load(['variants.conversions', 'variants.results']);
        $this->selectedMetric = $abTest->success_metric;
    }

    public function getMetricsProperty()
    {
        return array_merge(
            [$this->abTest->success_metric],
            $this->abTest->secondary_metrics ?? []
        );
    }

    public function getResultsForMetricProperty()
    {
        return $this->abTest->variants->map(function ($variant) {
            $result = $variant->results->firstWhere('metric', $this->selectedMetric);
            
            return [
                'name' => $variant->name,
                'is_control' => $variant->is_control,
                'is_winner' => $result?->is_winner ?? false,
                'value' => $result?->value ?? 0,
                'improvement' => $result?->improvement ?? 0,
                'confidence' => $result?->confidence ?? 0,
                'conversions' => $variant->conversions_count,
                'metadata' => $variant->metadata
            ];
        });
    }

    public function getHasSignificantResultProperty()
    {
        return $this->abTest->results()
            ->where('metric', $this->selectedMetric)
            ->where('confidence', '>=', $this->abTest->confidence_level)
            ->exists();
    }

    public function export()
    {
        return Excel::download(
            new \App\Exports\AbTestResultsExport($this->abTest),
            "ab-test-{$this->abTest->id}-results.xlsx"
        );
    }

    public function render()
    {
        return view('livewire.ab-tests.view-ab-test-results');
    }
}
