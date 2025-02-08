<?php

namespace App\Livewire\AbTests;

use App\Models\AbTest;
use App\Models\Campaign;
use App\Models\AdSet;
use App\Services\AbTestingService;
use Livewire\Component;

class CreateAbTest extends Component
{
    public $name = '';
    public $description = '';
    public $successMetric = 'conversion_rate';
    public $secondaryMetrics = [];
    public $confidenceLevel = 0.95;
    public $minSampleSize = 1000;
    public $startDate = '';
    public $endDate = '';

    // Control variant
    public $controlType = '';
    public $controlId = '';

    // Test variant
    public $testType = '';
    public $testId = '';

    public function mount()
    {
        $this->authorize('create', AbTest::class);
        $this->startDate = now()->format('Y-m-d');
        $this->endDate = now()->addMonth()->format('Y-m-d');
    }

    public function getTestableTypesProperty()
    {
        return [
            Campaign::class => 'Campaign',
            AdSet::class => 'Ad Set'
        ];
    }

    public function getAvailableControlsProperty()
    {
        if (!$this->controlType) {
            return collect();
        }

        return $this->controlType::query()
            ->where('user_id', auth()->id())
            ->whereDoesntHave('abTestVariants')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name
                ];
            });
    }

    public function getAvailableTestsProperty()
    {
        if (!$this->testType) {
            return collect();
        }

        return $this->testType::query()
            ->where('user_id', auth()->id())
            ->whereDoesntHave('abTestVariants')
            ->when($this->controlType === $this->testType && $this->controlId, function ($query) {
                $query->where('id', '!=', $this->controlId);
            })
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name
                ];
            });
    }

    public function getMetricsProperty()
    {
        return [
            'conversion_rate' => 'Conversion Rate',
            'cost_per_conversion' => 'Cost per Conversion',
            'roas' => 'Return on Ad Spend'
        ];
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'successMetric' => 'required|string|in:' . implode(',', array_keys($this->metrics)),
            'secondaryMetrics' => 'array',
            'secondaryMetrics.*' => 'string|in:' . implode(',', array_keys($this->metrics)),
            'confidenceLevel' => 'required|numeric|min:0.8|max:0.99',
            'minSampleSize' => 'required|integer|min:100',
            'startDate' => 'required|date',
            'endDate' => 'required|date|after:startDate',
            'controlType' => 'required|string|in:' . implode(',', array_keys($this->testableTypes)),
            'controlId' => 'required|exists:' . $this->controlType . ',id',
            'testType' => 'required|string|in:' . implode(',', array_keys($this->testableTypes)),
            'testId' => 'required|exists:' . $this->testType . ',id'
        ]);

        $control = $this->controlType::findOrFail($this->controlId);
        $test = $this->testType::findOrFail($this->testId);

        $this->authorize('update', $control);
        $this->authorize('update', $test);

        try {
            $abTestingService = app(AbTestingService::class);
            
            // Create the A/B test
            $abTest = $abTestingService->createTest([
                'name' => $this->name,
                'description' => $this->description,
                'success_metric' => $this->successMetric,
                'secondary_metrics' => $this->secondaryMetrics,
                'confidence_level' => $this->confidenceLevel,
                'min_sample_size' => $this->minSampleSize,
                'start_date' => $this->startDate,
                'end_date' => $this->endDate
            ]);

            // Add control variant
            $abTestingService->addVariant($abTest, $control, [
                'name' => 'Control',
                'description' => 'Control variant',
                'is_control' => true,
                'traffic_allocation' => 0.5
            ]);

            // Add test variant
            $abTestingService->addVariant($abTest, $test, [
                'name' => 'Test',
                'description' => 'Test variant',
                'is_control' => false,
                'traffic_allocation' => 0.5
            ]);

            session()->flash('success', 'A/B test created successfully.');
            return redirect()->route('ab-tests.index');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.ab-tests.create-ab-test');
    }
}
