<?php

namespace App\Livewire\AdSets;

use App\Models\Campaign;
use App\Services\Facebook\FacebookService;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;

#[Layout('components.layouts.app')]
class CreateAdSet extends Component
{
    public Campaign $campaign;

    #[Rule('required|min:3')]
    public $name = '';

    #[Rule('required')]
    public $optimization_goal = '';

    #[Rule('required')]
    public $billing_event = '';

    #[Rule('required_without:lifetime_budget|numeric|min:1|nullable')]
    public $daily_budget;

    #[Rule('required_without:daily_budget|numeric|min:1|nullable')]
    public $lifetime_budget;

    #[Rule('required|date')]
    public $start_time;

    #[Rule('nullable|date|after:start_time')]
    public $end_time;

    #[Rule('required')]
    public $bid_strategy = 'LOWEST_COST_WITHOUT_CAP';

    #[Rule('nullable|numeric|min:0.01')]
    public $bid_amount;

    // Targeting Rules
    #[Rule('required|array')]
    public $targeting = [
        'age_min' => 18,
        'age_max' => 65,
        'genders' => [1, 2], // 1 for men, 2 for women
        'geo_locations' => [
            'countries' => [],
            'cities' => [],
            'regions' => [],
        ],
        'interests' => [],
        'behaviors' => [],
        'custom_audiences' => [],
        'excluded_custom_audiences' => [],
    ];

    public function mount(Campaign $campaign)
    {
        $this->campaign = $campaign;
        $this->start_time = now()->format('Y-m-d');
        
        if ($campaign->daily_budget) {
            $this->daily_budget = $campaign->daily_budget;
        } elseif ($campaign->lifetime_budget) {
            $this->lifetime_budget = $campaign->lifetime_budget;
        }
    }

    public function render()
    {
        return view('livewire.ad-sets.create-ad-set', [
            'optimizationGoals' => [
                'LEAD_GENERATION' => 'Lead Generation',
                'LINK_CLICKS' => 'Link Clicks',
                'POST_ENGAGEMENT' => 'Post Engagement',
                'REACH' => 'Reach',
                'IMPRESSIONS' => 'Impressions'
            ],
            'billingEvents' => [
                'IMPRESSIONS' => 'Impressions',
                'LINK_CLICKS' => 'Link Clicks'
            ],
            'bidStrategies' => [
                'LOWEST_COST_WITHOUT_CAP' => 'Lowest Cost',
                'LOWEST_COST_WITH_BID_CAP' => 'Lowest Cost with Bid Cap',
                'COST_CAP' => 'Cost Cap'
            ]
        ]);
    }

    public function save()
    {
        $this->validate();

        try {
            $adAccount = $this->campaign->adAccount;
            
            // Create ad set on Facebook
            $facebook = app(FacebookService::class);
            $facebook->setAccount($adAccount->socialAccount);
            
            $adSetData = $facebook->createAdSet([
                'campaign_id' => $this->campaign->platform_campaign_id,
                'name' => $this->name,
                'optimization_goal' => $this->optimization_goal,
                'billing_event' => $this->billing_event,
                'bid_strategy' => $this->bid_strategy,
                'bid_amount' => $this->bid_amount ? $this->bid_amount * 100 : null,
                'daily_budget' => $this->daily_budget ? $this->daily_budget * 100 : null,
                'lifetime_budget' => $this->lifetime_budget ? $this->lifetime_budget * 100 : null,
                'start_time' => $this->start_time,
                'end_time' => $this->end_time,
                'targeting' => $this->targeting,
                'status' => 'ACTIVE'
            ]);

            // Create local ad set record
            $this->campaign->adSets()->create([
                'user_id' => auth()->id(),
                'platform_adset_id' => $adSetData['id'],
                'name' => $this->name,
                'optimization_goal' => $this->optimization_goal,
                'billing_event' => $this->billing_event,
                'bid_strategy' => $this->bid_strategy,
                'bid_amount' => $this->bid_amount,
                'daily_budget' => $this->daily_budget,
                'lifetime_budget' => $this->lifetime_budget,
                'start_time' => $this->start_time,
                'end_time' => $this->end_time,
                'targeting' => $this->targeting,
                'status' => 'ACTIVE'
            ]);

            return redirect()->route('campaigns.show', $this->campaign)
                ->with('success', 'Ad set created successfully');
        } catch (\Exception $e) {
            report($e);
            
            $this->addError('general', 'Failed to create ad set. Please try again.');
        }
    }

    public function addLocation($type, $location)
    {
        if (!isset($this->targeting['geo_locations'][$type])) {
            $this->targeting['geo_locations'][$type] = [];
        }

        if (!in_array($location, $this->targeting['geo_locations'][$type])) {
            $this->targeting['geo_locations'][$type][] = $location;
        }
    }

    public function removeLocation($type, $index)
    {
        if (isset($this->targeting['geo_locations'][$type][$index])) {
            unset($this->targeting['geo_locations'][$type][$index]);
            $this->targeting['geo_locations'][$type] = array_values($this->targeting['geo_locations'][$type]);
        }
    }

    public function addInterest($interest)
    {
        if (!in_array($interest, $this->targeting['interests'])) {
            $this->targeting['interests'][] = $interest;
        }
    }

    public function removeInterest($index)
    {
        if (isset($this->targeting['interests'][$index])) {
            unset($this->targeting['interests'][$index]);
            $this->targeting['interests'] = array_values($this->targeting['interests']);
        }
    }

    public function addBehavior($behavior)
    {
        if (!in_array($behavior, $this->targeting['behaviors'])) {
            $this->targeting['behaviors'][] = $behavior;
        }
    }

    public function removeBehavior($index)
    {
        if (isset($this->targeting['behaviors'][$index])) {
            unset($this->targeting['behaviors'][$index]);
            $this->targeting['behaviors'] = array_values($this->targeting['behaviors']);
        }
    }

    public function updateAgeRange($min, $max)
    {
        $this->targeting['age_min'] = max(13, min((int)$min, 65));
        $this->targeting['age_max'] = max(13, min((int)$max, 65));
    }

    public function toggleGender($gender)
    {
        $index = array_search($gender, $this->targeting['genders']);
        
        if ($index !== false) {
            unset($this->targeting['genders'][$index]);
            $this->targeting['genders'] = array_values($this->targeting['genders']);
        } else {
            $this->targeting['genders'][] = $gender;
        }
    }
}
