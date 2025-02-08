<?php

namespace App\Livewire\Testing;

use App\Models\ABTest;
use App\Models\ABTestVariant;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class VariantManager extends Component
{
    use WithFileUploads;

    public $test;
    public $editingVariant = null;
    public $showVariantModal = false;
    public $variantForm = [
        'name' => '',
        'description' => '',
        'traffic_percentage' => 0,
        'is_control' => false,
        'configuration' => [],
        'preview_image' => null
    ];
    public $previewImage;
    public $showDeleteModal = false;
    public $variantToDelete = null;

    protected $listeners = ['refreshVariants' => '$refresh'];

    protected function rules()
    {
        return [
            'variantForm.name' => ['required', 'string', 'max:255'],
            'variantForm.description' => ['required', 'string'],
            'variantForm.traffic_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'variantForm.is_control' => ['boolean'],
            'variantForm.configuration' => ['array'],
            'previewImage' => ['nullable', 'image', 'max:2048']
        ];
    }

    public function mount(ABTest $test)
    {
        $this->test = $test;
    }

    public function createVariant()
    {
        $this->resetVariantForm();
        $this->showVariantModal = true;
    }

    public function editVariant(ABTestVariant $variant)
    {
        $this->editingVariant = $variant;
        $this->variantForm = [
            'name' => $variant->name,
            'description' => $variant->description,
            'traffic_percentage' => $variant->traffic_percentage,
            'is_control' => $variant->is_control,
            'configuration' => $variant->configuration ?? []
        ];
        $this->showVariantModal = true;
    }

    public function saveVariant()
    {
        $this->validate();

        try {
            \DB::beginTransaction();

            if ($this->editingVariant) {
                $variant = $this->editingVariant;
            } else {
                $variant = new ABTestVariant();
                $variant->test_id = $this->test->id;
            }

            // Handle control variant logic
            if ($this->variantForm['is_control']) {
                // Ensure only one control variant exists
                $this->test->variants()->where('id', '!=', $variant->id)->update(['is_control' => false]);
            } elseif (!$this->editingVariant && !$this->test->variants()->where('is_control', true)->exists()) {
                // If this is a new variant and no control exists, make it control
                $this->variantForm['is_control'] = true;
            }

            $variant->fill([
                'name' => $this->variantForm['name'],
                'description' => $this->variantForm['description'],
                'traffic_percentage' => $this->variantForm['traffic_percentage'],
                'is_control' => $this->variantForm['is_control'],
                'configuration' => $this->variantForm['configuration']
            ]);

            // Handle preview image upload
            if ($this->previewImage) {
                $path = $this->previewImage->store('variant-previews', 'public');
                if ($variant->preview_image) {
                    Storage::disk('public')->delete($variant->preview_image);
                }
                $variant->preview_image = $path;
            }

            $variant->save();

            // Redistribute traffic if needed
            $this->redistributeTraffic($variant);

            \DB::commit();

            session()->flash('message', __('Variant saved successfully.'));
            $this->showVariantModal = false;
            $this->emit('refreshVariants');

        } catch (\Exception $e) {
            \DB::rollBack();
            session()->flash('error', __('Failed to save variant. Please try again.'));
        }
    }

    protected function redistributeTraffic(ABTestVariant $excludeVariant = null)
    {
        $variants = $this->test->variants()
            ->when($excludeVariant, fn($q) => $q->where('id', '!=', $excludeVariant->id))
            ->get();

        $totalTraffic = $variants->sum('traffic_percentage');
        $availableTraffic = 100 - ($excludeVariant ? $excludeVariant->traffic_percentage : 0);

        if ($totalTraffic > 0) {
            foreach ($variants as $variant) {
                $newPercentage = ($variant->traffic_percentage / $totalTraffic) * $availableTraffic;
                $variant->update(['traffic_percentage' => round($newPercentage, 2)]);
            }
        }
    }

    public function confirmDelete(ABTestVariant $variant)
    {
        if ($variant->is_control) {
            session()->flash('error', __('Cannot delete control variant.'));
            return;
        }

        $this->variantToDelete = $variant;
        $this->showDeleteModal = true;
    }

    public function deleteVariant()
    {
        if (!$this->variantToDelete) {
            return;
        }

        try {
            \DB::beginTransaction();

            // Store traffic percentage before deletion
            $deletedTraffic = $this->variantToDelete->traffic_percentage;

            // Delete preview image if exists
            if ($this->variantToDelete->preview_image) {
                Storage::disk('public')->delete($this->variantToDelete->preview_image);
            }

            $this->variantToDelete->delete();

            // Redistribute the deleted variant's traffic
            $remainingVariants = $this->test->variants()->get();
            $totalRemainingTraffic = $remainingVariants->sum('traffic_percentage');

            if ($totalRemainingTraffic > 0) {
                foreach ($remainingVariants as $variant) {
                    $newPercentage = $variant->traffic_percentage + 
                        ($variant->traffic_percentage / $totalRemainingTraffic) * $deletedTraffic;
                    $variant->update(['traffic_percentage' => round($newPercentage, 2)]);
                }
            }

            \DB::commit();

            session()->flash('message', __('Variant deleted successfully.'));
            $this->showDeleteModal = false;
            $this->variantToDelete = null;
            $this->emit('refreshVariants');

        } catch (\Exception $e) {
            \DB::rollBack();
            session()->flash('error', __('Failed to delete variant. Please try again.'));
        }
    }

    public function updateVariantOrder($orderedIds)
    {
        foreach ($orderedIds as $order => $id) {
            ABTestVariant::where('id', $id)->update(['order' => $order]);
        }
        
        session()->flash('message', __('Variant order updated successfully.'));
    }

    public function getConfigurationTypesProperty()
    {
        return [
            'feature_flag' => __('Feature Flag'),
            'content' => __('Content Change'),
            'style' => __('Style Change'),
            'component' => __('Component Change')
        ];
    }

    protected function resetVariantForm()
    {
        $this->editingVariant = null;
        $this->variantForm = [
            'name' => '',
            'description' => '',
            'traffic_percentage' => 0,
            'is_control' => false,
            'configuration' => []
        ];
        $this->previewImage = null;
    }

    public function render()
    {
        return view('livewire.testing.variant-manager', [
            'variants' => $this->test->variants()->orderBy('order')->get()
        ]);
    }
}
