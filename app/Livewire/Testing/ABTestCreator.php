<?php

namespace App\Livewire\Testing;

use App\Models\ABTest;
use App\Models\ABTestVariant;
use Livewire\Component;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ABTestCreator extends Component
{
    public $name;
    public $description;
    public $startDate;
    public $endDate;
    public $targetAudience = 'all';
    public $testType = 'feature';
    public $status = 'draft';
    public $variants = [];
    public $trafficAllocation = 100;
    public $conversionMetric = 'leads';
    public $isEditing = false;
    public $testId;

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'startDate' => 'required|date|after_or_equal:today',
        'endDate' => 'required|date|after:startDate',
        'targetAudience' => 'required|in:all,new,existing',
        'testType' => 'required|in:feature,content,layout',
        'status' => 'required|in:draft,active,paused,completed',
        'variants' => 'required|array|min:2',
        'variants.*.name' => 'required|string|max:255',
        'variants.*.description' => 'required|string',
        'variants.*.traffic_percentage' => 'required|numeric|min:1|max:100',
        'trafficAllocation' => 'required|numeric|min:1|max:100',
        'conversionMetric' => 'required|in:leads,conversions,engagement'
    ];

    public function mount($testId = null)
    {
        if ($testId) {
            $this->loadTest($testId);
        } else {
            $this->initializeVariants();
        }
    }

    protected function loadTest($testId)
    {
        $test = ABTest::with('variants')->findOrFail($testId);
        $this->testId = $test->id;
        $this->name = $test->name;
        $this->description = $test->description;
        $this->startDate = $test->start_date;
        $this->endDate = $test->end_date;
        $this->targetAudience = $test->target_audience;
        $this->testType = $test->test_type;
        $this->status = $test->status;
        $this->trafficAllocation = $test->traffic_allocation;
        $this->conversionMetric = $test->conversion_metric;
        $this->variants = $test->variants->map(function ($variant) {
            return [
                'id' => $variant->id,
                'name' => $variant->name,
                'description' => $variant->description,
                'traffic_percentage' => $variant->traffic_percentage,
                'is_control' => $variant->is_control
            ];
        })->toArray();
        $this->isEditing = true;
    }

    protected function initializeVariants()
    {
        $this->variants = [
            [
                'name' => 'Control',
                'description' => 'Original version',
                'traffic_percentage' => 50,
                'is_control' => true
            ],
            [
                'name' => 'Variant A',
                'description' => 'Test variation',
                'traffic_percentage' => 50,
                'is_control' => false
            ]
        ];
    }

    public function addVariant()
    {
        $variantLetter = chr(65 + count($this->variants) - 1);
        $this->variants[] = [
            'name' => "Variant {$variantLetter}",
            'description' => '',
            'traffic_percentage' => 0,
            'is_control' => false
        ];
        $this->redistributeTraffic();
    }

    public function removeVariant($index)
    {
        if (count($this->variants) > 2) {
            unset($this->variants[$index]);
            $this->variants = array_values($this->variants);
            $this->redistributeTraffic();
        }
    }

    protected function redistributeTraffic()
    {
        $variantCount = count($this->variants);
        $equalShare = floor($this->trafficAllocation / $variantCount);
        $remainder = $this->trafficAllocation % $variantCount;

        foreach ($this->variants as $index => &$variant) {
            $variant['traffic_percentage'] = $equalShare + ($index < $remainder ? 1 : 0);
        }
    }

    public function updateTrafficAllocation()
    {
        $this->redistributeTraffic();
    }

    public function save()
    {
        $this->validate();

        try {
            \DB::beginTransaction();

            $test = $this->isEditing ? ABTest::findOrFail($this->testId) : new ABTest();
            
            $test->fill([
                'name' => $this->name,
                'description' => $this->description,
                'start_date' => $this->startDate,
                'end_date' => $this->endDate,
                'target_audience' => $this->targetAudience,
                'test_type' => $this->testType,
                'status' => $this->status,
                'traffic_allocation' => $this->trafficAllocation,
                'conversion_metric' => $this->conversionMetric,
                'created_by' => auth()->id()
            ]);

            $test->save();

            // Handle variants
            if ($this->isEditing) {
                // Delete removed variants
                $variantIds = collect($this->variants)->pluck('id')->filter()->toArray();
                $test->variants()->whereNotIn('id', $variantIds)->delete();
            }

            foreach ($this->variants as $variant) {
                if (isset($variant['id'])) {
                    $test->variants()->where('id', $variant['id'])->update([
                        'name' => $variant['name'],
                        'description' => $variant['description'],
                        'traffic_percentage' => $variant['traffic_percentage'],
                        'is_control' => $variant['is_control']
                    ]);
                } else {
                    $test->variants()->create([
                        'name' => $variant['name'],
                        'description' => $variant['description'],
                        'traffic_percentage' => $variant['traffic_percentage'],
                        'is_control' => $variant['is_control']
                    ]);
                }
            }

            \DB::commit();

            session()->flash('message', __('A/B test saved successfully.'));
            return redirect()->route('testing.dashboard');

        } catch (\Exception $e) {
            \DB::rollBack();
            session()->flash('error', __('Failed to save A/B test. Please try again.'));
        }
    }

    public function getTestTypesProperty()
    {
        return [
            'feature' => __('Feature Test'),
            'content' => __('Content Test'),
            'layout' => __('Layout Test')
        ];
    }

    public function getTargetAudiencesProperty()
    {
        return [
            'all' => __('All Users'),
            'new' => __('New Users'),
            'existing' => __('Existing Users')
        ];
    }

    public function getStatusesProperty()
    {
        return [
            'draft' => __('Draft'),
            'active' => __('Active'),
            'paused' => __('Paused'),
            'completed' => __('Completed')
        ];
    }

    public function getConversionMetricsProperty()
    {
        return [
            'leads' => __('Lead Generation'),
            'conversions' => __('Sales Conversions'),
            'engagement' => __('User Engagement')
        ];
    }

    public function render()
    {
        return view('livewire.testing.ab-test-creator');
    }
}
