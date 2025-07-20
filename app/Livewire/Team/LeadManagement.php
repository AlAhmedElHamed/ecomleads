<?php

namespace App\Livewire\Team;

use Livewire\Component;
use App\Models\Team;
use App\Models\LeadForm;
use App\Models\LeadScoringRule;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class LeadManagement extends Component
{
    use WithFileUploads, WithPagination;

    public Team $team;
    public $activeTab = 'forms';
    public $showFormModal = false;
    public $showRuleModal = false;
    
    // Form Builder
    public $formData = [
        'name' => '',
        'description' => '',
        'fields' => [],
        'settings' => [
            'redirect_url' => '',
            'success_message' => '',
            'email_notification' => true,
            'auto_responder' => false,
            'captcha_enabled' => true,
        ]
    ];

    // Lead Assignment
    public $assignmentRules = [
        'distribution_method' => 'round-robin', // round-robin, load-balancing, manual
        'auto_assign' => true,
        'working_hours' => [
            'enabled' => false,
            'start' => '09:00',
            'end' => '17:00',
            'timezone' => 'UTC',
            'workdays' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday']
        ],
        'max_leads_per_day' => 50,
        'lead_scoring_enabled' => false
    ];

    // Lead Scoring
    public $scoringRule = [
        'name' => '',
        'description' => '',
        'conditions' => [],
        'score' => 0,
        'is_active' => true
    ];

    protected $rules = [
        'formData.name' => 'required|string|max:255',
        'formData.description' => 'nullable|string|max:1000',
        'formData.fields' => 'required|array|min:1',
        'formData.fields.*.name' => 'required|string|max:255',
        'formData.fields.*.type' => 'required|string|in:text,email,phone,textarea,select,checkbox,radio',
        'formData.fields.*.required' => 'boolean',
        'formData.settings.redirect_url' => 'nullable|url|max:255',
        'formData.settings.success_message' => 'nullable|string|max:1000',
        
        'assignmentRules.distribution_method' => 'required|string|in:round-robin,load-balancing,manual',
        'assignmentRules.auto_assign' => 'boolean',
        'assignmentRules.working_hours.enabled' => 'boolean',
        'assignmentRules.working_hours.start' => 'required_if:assignmentRules.working_hours.enabled,true|date_format:H:i',
        'assignmentRules.working_hours.end' => 'required_if:assignmentRules.working_hours.enabled,true|date_format:H:i',
        'assignmentRules.max_leads_per_day' => 'required|integer|min:1|max:1000',
        
        'scoringRule.name' => 'required|string|max:255',
        'scoringRule.description' => 'nullable|string|max:1000',
        'scoringRule.conditions' => 'required|array|min:1',
        'scoringRule.conditions.*.field' => 'required|string',
        'scoringRule.conditions.*.operator' => 'required|string|in:equals,contains,greater_than,less_than,between',
        'scoringRule.conditions.*.value' => 'required|string',
        'scoringRule.score' => 'required|integer|min:1|max:100'
    ];

    public function mount()
    {
        $this->team = Auth::user()->currentTeam;
        
        if (!Auth::user()->hasRole('team-owner')) {
            abort(403);
        }

        // Load existing settings
        $settings = $this->team->settings;
        $this->assignmentRules = $settings['lead_assignment_rules'] ?? $this->assignmentRules;
    }

    public function createLeadForm()
    {
        $this->validate([
            'formData.name' => 'required|string|max:255',
            'formData.fields' => 'required|array|min:1',
        ]);

        $form = new LeadForm();
        $form->team_id = $this->team->id;
        $form->name = $this->formData['name'];
        $form->description = $this->formData['description'];
        $form->fields = $this->formData['fields'];
        $form->settings = $this->formData['settings'];
        $form->save();

        $this->showFormModal = false;
        $this->reset('formData');
        session()->flash('success', 'Lead form created successfully.');
    }

    public function createScoringRule()
    {
        $this->validate([
            'scoringRule.name' => 'required|string|max:255',
            'scoringRule.conditions' => 'required|array|min:1',
        ]);

        $rule = new LeadScoringRule();
        $rule->team_id = $this->team->id;
        $rule->name = $this->scoringRule['name'];
        $rule->description = $this->scoringRule['description'];
        $rule->conditions = $this->scoringRule['conditions'];
        $rule->score = $this->scoringRule['score'];
        $rule->is_active = $this->scoringRule['is_active'];
        $rule->save();

        $this->showRuleModal = false;
        $this->reset('scoringRule');
        session()->flash('success', 'Scoring rule created successfully.');
    }

    public function updateAssignmentRules()
    {
        $this->validate([
            'assignmentRules.distribution_method' => 'required|string|in:round-robin,load-balancing,manual',
            'assignmentRules.max_leads_per_day' => 'required|integer|min:1|max:1000',
        ]);

        $settings = $this->team->settings;
        $settings['lead_assignment_rules'] = $this->assignmentRules;
        $this->team->settings = $settings;
        $this->team->save();

        session()->flash('success', 'Lead assignment rules updated successfully.');
    }

    public function addFormField()
    {
        $this->formData['fields'][] = [
            'name' => '',
            'type' => 'text',
            'required' => false,
            'placeholder' => '',
            'options' => [],
        ];
    }

    public function removeFormField($index)
    {
        unset($this->formData['fields'][$index]);
        $this->formData['fields'] = array_values($this->formData['fields']);
    }

    public function addScoringCondition()
    {
        $this->scoringRule['conditions'][] = [
            'field' => '',
            'operator' => 'equals',
            'value' => '',
        ];
    }

    public function removeScoringCondition($index)
    {
        unset($this->scoringRule['conditions'][$index]);
        $this->scoringRule['conditions'] = array_values($this->scoringRule['conditions']);
    }

    public function render()
    {
        $forms = LeadForm::where('team_id', $this->team->id)
            ->latest()
            ->paginate(10);

        $scoringRules = LeadScoringRule::where('team_id', $this->team->id)
            ->latest()
            ->paginate(10);

        return view('livewire.team.lead-management', [
            'forms' => $forms,
            'scoringRules' => $scoringRules,
        ])->layout('layouts.app');
    }
}
