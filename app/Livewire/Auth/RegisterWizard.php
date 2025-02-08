<?php

namespace App\Livewire\Auth;

use App\Models\User;
use App\Models\SubscriptionPlan;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Rule;

class RegisterWizard extends Component
{
    use WithFileUploads;

    public $currentStep = 1;
    public $totalSteps = 4;

    // Step 1: Basic Information
    #[Rule('required|min:2|max:50')]
    public $firstName = '';

    #[Rule('required|min:2|max:50')]
    public $lastName = '';

    #[Rule('required|email|unique:users,email')]
    public $email = '';

    #[Rule('required|min:8|confirmed')]
    public $password = '';

    #[Rule('required|min:8')]
    public $password_confirmation = '';

    // Step 2: Company Information
    #[Rule('required|min:2|max:100')]
    public $companyName = '';

    #[Rule('required|min:2|max:50')]
    public $position = '';

    #[Rule('required|min:2|max:50')]
    public $industry = '';

    // Step 3: Business Details
    #[Rule('nullable|image|max:1024')]
    public $avatar;

    #[Rule('required|string|max:500')]
    public $bio = '';

    #[Rule('required|string|in:agency,freelancer,business')]
    public $businessType = '';

    #[Rule('required|string|in:facebook,instagram,tiktok,snapchat,linkedin,all')]
    public $primaryPlatform = '';

    #[Rule('required|numeric|min:0|max:1000000')]
    public $monthlyAdSpend = 0;

    // Step 4: Subscription
    #[Rule('required|exists:subscription_plans,id')]
    public $selectedPlan = '';

    #[Rule('required|in:monthly,annual')]
    public $billingCycle = 'monthly';

    public $subscriptionPlans = [];

    public function mount()
    {
        $this->fill(request()->only('email'));
        $this->loadSubscriptionPlans();
    }

    public function loadSubscriptionPlans()
    {
        $this->subscriptionPlans = SubscriptionPlan::where('is_active', true)
            ->where('is_custom', false)
            ->get();
    }

    public function nextStep()
    {
        if ($this->currentStep === 1) {
            $this->validateOnly('firstName');
            $this->validateOnly('lastName');
            $this->validateOnly('email');
            $this->validateOnly('password');
            $this->validateOnly('password_confirmation');
        } elseif ($this->currentStep === 2) {
            $this->validateOnly('companyName');
            $this->validateOnly('position');
            $this->validateOnly('industry');
        } elseif ($this->currentStep === 3) {
            $this->validateOnly('businessType');
            $this->validateOnly('primaryPlatform');
            $this->validateOnly('monthlyAdSpend');
            $this->validateOnly('bio');
        }

        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
        }
    }

    public function previousStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function register()
    {
        $this->validate();

        $user = User::create([
            'name' => $this->firstName . ' ' . $this->lastName,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'company_name' => $this->companyName,
            'position' => $this->position,
            'industry' => $this->industry,
            'bio' => $this->bio,
            'account_type' => $this->businessType,
            'primary_platform' => $this->primaryPlatform,
            'monthly_ad_spend' => $this->monthlyAdSpend,
            'subscription_plan_id' => $this->selectedPlan,
            'billing_cycle' => $this->billingCycle,
            'subscription_starts_at' => now(),
            'subscription_ends_at' => $this->billingCycle === 'annual' ? now()->addYear() : now()->addMonth(),
        ]);

        if ($this->avatar) {
            $avatarPath = $this->avatar->store('avatars', 'public');
            $user->update(['avatar' => $avatarPath]);
        }

        auth()->login($user);

        // Get the subscription plan
        $plan = SubscriptionPlan::find($this->selectedPlan);
        if ($plan && $plan->slug === 'enterprise') {
            return $this->redirect('/onboarding/enterprise');
        }

        return $this->redirect('/onboarding/welcome');
    }

    public function render()
    {
        return view('livewire.auth.register-wizard')
            ->layout('components.layouts.guest');
    }
}
