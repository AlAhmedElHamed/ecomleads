<?php

namespace App\Livewire\Campaigns;

use App\Models\Campaign;
use App\Services\Facebook\FacebookService;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;

#[Layout('components.layouts.app')]
class EditCampaign extends Component
{
    public Campaign $campaign;

    #[Rule('required|min:3')]
    public $name = '';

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

    public function mount(Campaign $campaign)
    {
        $this->campaign = $campaign;
        $this->name = $campaign->name;
        $this->daily_budget = $campaign->daily_budget;
        $this->lifetime_budget = $campaign->lifetime_budget;
        $this->start_time = $campaign->start_time?->format('Y-m-d');
        $this->end_time = $campaign->end_time?->format('Y-m-d');
        $this->bid_strategy = $campaign->bid_strategy;
    }

    public function render()
    {
        return view('livewire.campaigns.edit-campaign', [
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
            
            // Update campaign on Facebook
            $facebook = app(FacebookService::class);
            $facebook->setAccount($adAccount->socialAccount);
            
            $facebook->updateCampaign($this->campaign->platform_campaign_id, [
                'name' => $this->name,
                'daily_budget' => $this->daily_budget ? $this->daily_budget * 100 : null, // Convert to cents
                'lifetime_budget' => $this->lifetime_budget ? $this->lifetime_budget * 100 : null,
                'start_time' => $this->start_time,
                'end_time' => $this->end_time,
                'bid_strategy' => $this->bid_strategy
            ]);

            // Update local campaign record
            $this->campaign->update([
                'name' => $this->name,
                'daily_budget' => $this->daily_budget,
                'lifetime_budget' => $this->lifetime_budget,
                'start_time' => $this->start_time,
                'end_time' => $this->end_time,
                'bid_strategy' => $this->bid_strategy
            ]);

            return redirect()->route('campaigns')
                ->with('success', 'Campaign updated successfully');
        } catch (\Exception $e) {
            report($e);
            
            $this->addError('general', 'Failed to update campaign. Please try again.');
        }
    }
}
