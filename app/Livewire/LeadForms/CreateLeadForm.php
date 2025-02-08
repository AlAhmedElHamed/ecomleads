<?php

namespace App\Livewire\LeadForms;

use App\Models\LeadForm;
use App\Services\Facebook\FacebookService;
use Livewire\Component;

class CreateLeadForm extends Component
{
    public $name = '';
    public $privacyPolicyUrl = '';
    public $contextCardHeading = '';
    public $contextCardDescription = '';
    public $thankYouHeading = '';
    public $thankYouDescription = '';
    public $fields = [];
    public $customQuestions = [];
    public $selectedFields = [];
    public $newCustomQuestion = [
        'key' => '',
        'label' => '',
        'type' => 'text',
        'options' => []
    ];

    protected $rules = [
        'name' => 'required|string|max:255',
        'privacyPolicyUrl' => 'required|url',
        'contextCardHeading' => 'nullable|string|max:255',
        'contextCardDescription' => 'nullable|string',
        'thankYouHeading' => 'nullable|string|max:255',
        'thankYouDescription' => 'nullable|string',
        'selectedFields' => 'required|array|min:1',
        'customQuestions' => 'nullable|array',
        'customQuestions.*.key' => 'required|string|max:255',
        'customQuestions.*.label' => 'required|string|max:255',
        'customQuestions.*.type' => 'required|in:text,multiple_choice,dropdown',
        'customQuestions.*.options' => 'required_if:customQuestions.*.type,multiple_choice,dropdown|array'
    ];

    public function mount()
    {
        $this->fields = [
            'email' => 'Email',
            'full_name' => 'Full Name',
            'phone_number' => 'Phone Number',
            'job_title' => 'Job Title',
            'company_name' => 'Company Name',
            'work_email' => 'Work Email',
            'work_phone' => 'Work Phone',
            'relationship_status' => 'Relationship Status',
            'education_status' => 'Education Status'
        ];
    }

    public function addCustomQuestion()
    {
        $this->validate([
            'newCustomQuestion.key' => 'required|string|max:255',
            'newCustomQuestion.label' => 'required|string|max:255',
            'newCustomQuestion.type' => 'required|in:text,multiple_choice,dropdown'
        ]);

        $this->customQuestions[] = $this->newCustomQuestion;
        $this->newCustomQuestion = [
            'key' => '',
            'label' => '',
            'type' => 'text',
            'options' => []
        ];
    }

    public function removeCustomQuestion($index)
    {
        unset($this->customQuestions[$index]);
        $this->customQuestions = array_values($this->customQuestions);
    }

    public function addOption($questionIndex)
    {
        $this->customQuestions[$questionIndex]['options'][] = '';
    }

    public function removeOption($questionIndex, $optionIndex)
    {
        unset($this->customQuestions[$questionIndex]['options'][$optionIndex]);
        $this->customQuestions[$questionIndex]['options'] = array_values($this->customQuestions[$questionIndex]['options']);
    }

    public function save()
    {
        $this->validate();

        try {
            // Create form on Facebook
            $facebookService = app(FacebookService::class);
            $facebookService->setAccount(auth()->user()->socialAccounts()->where('provider', 'facebook')->first());

            $response = $facebookService->createLeadForm([
                'page_id' => auth()->user()->activePage()->platform_page_id,
                'name' => $this->name,
                'privacy_policy_url' => $this->privacyPolicyUrl,
                'context_card_heading' => $this->contextCardHeading,
                'context_card_description' => $this->contextCardDescription,
                'thank_you_heading' => $this->thankYouHeading,
                'thank_you_description' => $this->thankYouDescription,
                'fields' => $this->selectedFields,
                'custom_questions' => $this->customQuestions
            ]);

            // Create local lead form record
            LeadForm::create([
                'user_id' => auth()->id(),
                'platform_form_id' => $response['id'],
                'name' => $this->name,
                'status' => 'active',
                'privacy_policy_url' => $this->privacyPolicyUrl,
                'context_card_heading' => $this->contextCardHeading,
                'context_card_description' => $this->contextCardDescription,
                'thank_you_heading' => $this->thankYouHeading,
                'thank_you_description' => $this->thankYouDescription,
                'fields' => $this->selectedFields,
                'custom_questions' => $this->customQuestions
            ]);

            session()->flash('success', 'Lead form created successfully.');
            return redirect()->route('lead-forms.index');
        } catch (\Exception $e) {
            report($e);
            session()->flash('error', 'Failed to create lead form. Please try again.');
        }
    }

    public function render()
    {
        return view('livewire.lead-forms.create-lead-form');
    }
}
