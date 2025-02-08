<?php

namespace App\Livewire\AbTests;

use App\Models\AbTest;
use App\Services\AbTestingService;
use Livewire\Component;

class EditAbTest extends Component
{
    public AbTest $abTest;
    public $name;
    public $description;
    public $successMetric;
    public $secondaryMetrics = [];
    public $confidenceLevel;
    public $minSampleSize;
    public $startDate;
    public $endDate;
    public $showAddVariantModal = false;
    public $showEditVariantModal = false;
    public $selectedVariant = null;
    public $editingVariant = [
        'name' => '',
        'description' => '',
        'traffic_allocation' => 0.5,
        'metadata' => []
    ];

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'successMetric' => 'required|string|in:conversion_rate,cost_per_conversion,roas',
        'secondaryMetrics' => 'array',
        'secondaryMetrics.*' => 'string|in:conversion_rate,cost_per_conversion,roas',
        'confidenceLevel' => 'required|numeric|min:0.8|max:0.99',
        'minSampleSize' => 'required|integer|min:100',
        'startDate' => 'required|date',
        'endDate' => 'required|date|after:startDate',
        'editingVariant.name' => 'required|string|max:255',
        'editingVariant.description' => 'nullable|string',
        'editingVariant.traffic_allocation' => 'required|numeric|min:0.1|max:0.9',
        'editingVariant.metadata' => 'array'
    ];

    public function mount(AbTest $abTest)
    {
        $this->authorize('update', $abTest);
        $this->abTest = $abTest->load('variants.conversions');
        $this->name = $abTest->name;
        $this->description = $abTest->description;
        $this->successMetric = $abTest->success_metric;
        $this->secondaryMetrics = $abTest->secondary_metrics ?? [];
        $this->confidenceLevel = $abTest->confidence_level;
        $this->minSampleSize = $abTest->min_sample_size;
        $this->startDate = $abTest->start_date->format('Y-m-d');
        $this->endDate = $abTest->end_date->format('Y-m-d');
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
        if ($this->abTest->status === 'active') {
            session()->flash('error', 'Cannot edit an active test.');
            return;
        }

        $this->validate();

        try {
            $this->abTest->update([
                'name' => $this->name,
                'description' => $this->description,
                'success_metric' => $this->successMetric,
                'secondary_metrics' => $this->secondaryMetrics,
                'confidence_level' => $this->confidenceLevel,
                'min_sample_size' => $this->minSampleSize,
                'start_date' => $this->startDate,
                'end_date' => $this->endDate
            ]);

            session()->flash('success', 'A/B test updated successfully.');
            return redirect()->route('ab-tests.index');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function showVariantEditModal($variantId)
    {
        $this->selectedVariant = $this->abTest->variants->find($variantId);
        $this->editingVariant = [
            'name' => $this->selectedVariant->name,
            'description' => $this->selectedVariant->description,
            'traffic_allocation' => $this->selectedVariant->traffic_allocation,
            'metadata' => $this->selectedVariant->metadata ?? []
        ];
        $this->showEditVariantModal = true;
    }

    public function updateVariant()
    {
        if ($this->abTest->status === 'active') {
            session()->flash('error', 'Cannot edit variants of an active test.');
            return;
        }

        $this->validate([
            'editingVariant.name' => 'required|string|max:255',
            'editingVariant.description' => 'nullable|string',
            'editingVariant.traffic_allocation' => 'required|numeric|min:0.1|max:0.9',
            'editingVariant.metadata' => 'array'
        ]);

        try {
            $this->selectedVariant->update([
                'name' => $this->editingVariant['name'],
                'description' => $this->editingVariant['description'],
                'traffic_allocation' => $this->editingVariant['traffic_allocation'],
                'metadata' => $this->editingVariant['metadata']
            ]);

            // Adjust other variants' traffic allocation
            $otherVariants = $this->abTest->variants->where('id', '!=', $this->selectedVariant->id);
            $remainingTraffic = 1 - $this->editingVariant['traffic_allocation'];
            $totalOtherTraffic = $otherVariants->sum('traffic_allocation');
            
            foreach ($otherVariants as $variant) {
                $newAllocation = ($variant->traffic_allocation / $totalOtherTraffic) * $remainingTraffic;
                $variant->update(['traffic_allocation' => $newAllocation]);
            }

            session()->flash('success', 'Variant updated successfully.');
            $this->showEditVariantModal = false;
            $this->abTest->refresh();
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function deleteVariant($variantId)
    {
        if ($this->abTest->status === 'active') {
            session()->flash('error', 'Cannot delete variants from an active test.');
            return;
        }

        $variant = $this->abTest->variants->find($variantId);
        
        if ($variant->is_control) {
            session()->flash('error', 'Cannot delete the control variant.');
            return;
        }

        try {
            $variant->delete();
            
            // Redistribute traffic allocation
            $remainingVariants = $this->abTest->variants;
            $equalShare = 1 / $remainingVariants->count();
            
            foreach ($remainingVariants as $v) {
                $v->update(['traffic_allocation' => $equalShare]);
            }

            session()->flash('success', 'Variant deleted successfully.');
            $this->abTest->refresh();
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.ab-tests.edit-ab-test');
    }
}
