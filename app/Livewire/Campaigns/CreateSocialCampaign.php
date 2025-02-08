<?php

namespace App\Livewire\Campaigns;

use App\Models\Campaign;
use App\Models\AdAccount;
use App\Models\SocialAccount;
use App\Services\SocialMedia\SocialCampaignService;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CreateSocialCampaign extends Component
{
    use WithFileUploads;

    // Step tracking
    public $currentStep = 1;
    public $totalSteps = 4;

    // Basic Info
    public $name;
    public $objective = 'LEAD_GENERATION';
    public $adAccountId;
    public $startDate;
    public $endDate;
    public $dailyBudget;
    public $status = 'draft';

    // Targeting
    public $targetingData = [
        'age_range' => ['min' => 18, 'max' => 65],
        'genders' => [],
        'countries' => [],
        'cities' => [],
        'regions' => [],
        'interests' => [],
        'behaviors' => [],
        'exclusions' => []
    ];

    // Creative
    public $creativeData = [
        'message' => '',
        'headline' => '',
        'description' => '',
        'cta_type' => 'LEARN_MORE',
        'image' => null,
        'link' => ''
    ];

    // Lead Form
    public $formData = [
        'name' => '',
        'questions' => [],
        'privacy_policy_url' => '',
        'context_card' => [
            'enabled' => false,
            'title' => '',
            'content' => ''
        ]
    ];

    protected $rules = [
        // Basic Info
        'name' => 'required|string|max:255',
        'objective' => 'required|string',
        'adAccountId' => 'required|exists:ad_accounts,id',
        'startDate' => 'required|date|after_or_equal:today',
        'endDate' => 'nullable|date|after:startDate',
        'dailyBudget' => 'required|numeric|min:1',
        'status' => 'required|string|in:draft,active,paused',

        // Targeting
        'targetingData.age_range.min' => 'required|integer|min:18|max:65',
        'targetingData.age_range.max' => 'required|integer|min:18|max:65|gte:targetingData.age_range.min',
        'targetingData.genders' => 'required|array',
        'targetingData.genders.*' => 'integer|in:1,2',
        'targetingData.countries' => 'required|array|min:1',
        'targetingData.countries.*' => 'string|size:2',
        'targetingData.cities' => 'array',
        'targetingData.cities.*' => 'string',
        'targetingData.regions' => 'array',
        'targetingData.regions.*' => 'string',
        'targetingData.interests' => 'array',
        'targetingData.interests.*' => 'string',
        'targetingData.behaviors' => 'array',
        'targetingData.behaviors.*' => 'string',
        'targetingData.exclusions' => 'array',
        'targetingData.exclusions.*' => 'string',

        // Creative
        'creativeData.message' => 'required|string|max:500',
        'creativeData.headline' => 'required|string|max:125',
        'creativeData.description' => 'required|string|max:500',
        'creativeData.cta_type' => 'required|string',
        'creativeData.image' => 'required|image|max:10240',
        'creativeData.link' => 'required|url',

        // Lead Form
        'formData.name' => 'required|string|max:255',
        'formData.questions' => 'required|array|min:1',
        'formData.questions.*.type' => 'required|string',
        'formData.questions.*.label' => 'required|string',
        'formData.questions.*.required' => 'boolean',
        'formData.privacy_policy_url' => 'required|url',
        'formData.context_card.enabled' => 'boolean',
        'formData.context_card.title' => 'required_if:formData.context_card.enabled,true|string|max:255',
        'formData.context_card.content' => 'required_if:formData.context_card.enabled,true|string'
    ];

    public function mount()
    {
        $this->startDate = now()->format('Y-m-d');
    }

    public function getAdAccountsProperty()
    {
        return AdAccount::whereHas('socialAccount', function ($query) {
            $query->where('user_id', Auth::id())->where('status', true);
        })->get();
    }

    public function getSelectedAdAccountProperty()
    {
        return $this->adAccountId ? AdAccount::find($this->adAccountId) : null;
    }

    public function getAvailableCtaTypesProperty()
    {
        return [
            'LEARN_MORE' => 'Learn More',
            'SIGN_UP' => 'Sign Up',
            'DOWNLOAD' => 'Download',
            'GET_QUOTE' => 'Get Quote',
            'SUBSCRIBE' => 'Subscribe',
            'GET_OFFER' => 'Get Offer'
        ];
    }

    public function getAvailableQuestionTypesProperty()
    {
        return [
            'full_name' => 'Full Name',
            'email' => 'Email',
            'phone' => 'Phone Number',
            'short_text' => 'Short Answer',
            'multiple_choice' => 'Multiple Choice',
            'dropdown' => 'Dropdown'
        ];
    }

    public function nextStep()
    {
        $this->validate($this->getStepRules());
        $this->currentStep = min($this->currentStep + 1, $this->totalSteps);
    }

    public function previousStep()
    {
        $this->currentStep = max($this->currentStep - 1, 1);
    }

    public function addQuestion()
    {
        $this->formData['questions'][] = [
            'type' => 'short_text',
            'label' => '',
            'required' => true,
            'options' => []
        ];
    }

    public function removeQuestion($index)
    {
        unset($this->formData['questions'][$index]);
        $this->formData['questions'] = array_values($this->formData['questions']);
    }

    public function createCampaign()
    {
        $this->validate();

        try {
            // Upload image and get hash
            if ($this->creativeData['image']) {
                $path = $this->creativeData['image']->store('campaign-images', 'public');
                $this->creativeData['image_hash'] = Storage::url($path);
            }

            // Create campaign
            $campaign = Campaign::create([
                'name' => $this->name,
                'ad_account_id' => $this->adAccountId,
                'objective' => $this->objective,
                'status' => $this->status,
                'start_date' => $this->startDate,
                'end_date' => $this->endDate,
                'daily_budget' => $this->dailyBudget,
                'targeting_data' => $this->targetingData,
                'creative_data' => $this->creativeData,
                'lead_form_data' => $this->formData
            ]);

            // Create campaign on platform
            if ($this->status === 'active') {
                app(SocialCampaignService::class)->createCampaign($campaign);
            }

            session()->flash('success', 'Campaign created successfully.');
            return redirect()->route('campaigns.show', $campaign);

        } catch (\Exception $e) {
            session()->flash('error', 'Failed to create campaign: ' . $e->getMessage());
        }
    }

    protected function getStepRules()
    {
        return match($this->currentStep) {
            1 => [
                'name' => $this->rules['name'],
                'objective' => $this->rules['objective'],
                'adAccountId' => $this->rules['adAccountId'],
                'startDate' => $this->rules['startDate'],
                'endDate' => $this->rules['endDate'],
                'dailyBudget' => $this->rules['dailyBudget'],
                'status' => $this->rules['status']
            ],
            2 => [
                'targetingData.age_range.min' => $this->rules['targetingData.age_range.min'],
                'targetingData.age_range.max' => $this->rules['targetingData.age_range.max'],
                'targetingData.genders' => $this->rules['targetingData.genders'],
                'targetingData.countries' => $this->rules['targetingData.countries']
            ],
            3 => [
                'creativeData.message' => $this->rules['creativeData.message'],
                'creativeData.headline' => $this->rules['creativeData.headline'],
                'creativeData.description' => $this->rules['creativeData.description'],
                'creativeData.cta_type' => $this->rules['creativeData.cta_type'],
                'creativeData.image' => $this->rules['creativeData.image'],
                'creativeData.link' => $this->rules['creativeData.link']
            ],
            4 => [
                'formData.name' => $this->rules['formData.name'],
                'formData.questions' => $this->rules['formData.questions'],
                'formData.privacy_policy_url' => $this->rules['formData.privacy_policy_url']
            ],
            default => []
        };
    }

    public function render()
    {
        return view('livewire.campaigns.create-social-campaign');
    }
}
