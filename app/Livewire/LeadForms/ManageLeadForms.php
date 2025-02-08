<?php

namespace App\Livewire\LeadForms;

use App\Models\LeadForm;
use App\Services\Facebook\FacebookService;
use Livewire\Component;
use Livewire\WithPagination;

class ManageLeadForms extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedForm = null;
    public $showDeleteModal = false;

    protected $queryString = [
        'search' => ['except' => '']
    ];

    public function getPreviewLink($formId)
    {
        try {
            $facebookService = app(FacebookService::class);
            $facebookService->setAccount(auth()->user()->socialAccounts()->where('provider', 'facebook')->first());
            
            $previewLink = $facebookService->getLeadFormPreviewLink($formId);
            return redirect()->away($previewLink);
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to get preview link. Please try again.');
        }
    }

    public function confirmDelete(LeadForm $form)
    {
        $this->selectedForm = $form;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        try {
            $this->selectedForm->delete();
            session()->flash('success', 'Lead form deleted successfully.');
        } catch (\Exception $e) {
            report($e);
            session()->flash('error', 'Failed to delete lead form. Please try again.');
        }

        $this->selectedForm = null;
        $this->showDeleteModal = false;
    }

    public function render()
    {
        $forms = LeadForm::query()
            ->where('user_id', auth()->id())
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('livewire.lead-forms.manage-lead-forms', [
            'forms' => $forms
        ]);
    }
}
