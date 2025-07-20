<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\LeadForm;
use App\Models\Campaign;
use App\Models\LeadFormField;
use App\Models\LeadFormSubmission;
use Illuminate\Database\Seeder;

class LeadFormsSeeder extends Seeder
{
    public function run(): void
    {
        $teams = Team::all();
        $formTypes = ['contact', 'newsletter', 'quote', 'registration'];

        foreach ($teams as $team) {
            // Get campaigns for this team
            $campaigns = Campaign::where('team_id', $team->id)->get();
            
            if ($campaigns->isEmpty()) {
                continue;
            }
            
            foreach ($formTypes as $type) {
                // Create form for each campaign
                foreach ($campaigns as $campaign) {
                    $form = LeadForm::create([
                        'user_id' => $team->owner->id,
                        'team_id' => $team->id,
                        'campaign_id' => $campaign->id,
                        'name' => ucfirst($type) . ' Form - ' . $campaign->name,
                        'type' => $type,
                        'status' => 'active',
                        'fields' => json_encode([
                            'first_name' => ['type' => 'text', 'required' => true],
                            'last_name' => ['type' => 'text', 'required' => true],
                            'email' => ['type' => 'email', 'required' => true],
                            'phone' => ['type' => 'phone', 'required' => false],
                        ]),
                        'settings' => json_encode([
                            'privacy_policy_url' => 'https://example.com/privacy',
                            'context_card' => [
                                'heading' => 'Get in Touch',
                                'description' => 'Fill out this form to get started',
                            ],
                            'thank_you' => [
                                'heading' => 'Thank You!',
                                'description' => 'We will get back to you soon.',
                            ],
                            'custom_questions' => [
                                ['question' => 'How did you hear about us?', 'type' => 'select', 'options' => ['Search', 'Social Media', 'Referral']],
                                ['question' => 'What services are you interested in?', 'type' => 'checkbox', 'options' => ['Consulting', 'Development', 'Marketing']],
                            ],
                            'submit_button_text' => $this->getSubmitText($type),
                            'enable_recaptcha' => true,
                            'double_opt_in' => $type === 'newsletter',
                        ])
                    ]);
                }
            }
        }
    }

    private function getSubmitText(string $type): string
    {
        return match($type) {
            'contact' => 'Send Message',
            'newsletter' => 'Subscribe Now',
            'quote' => 'Request Quote',
            'registration' => 'Sign Up',
            default => 'Submit',
        };
    }
}
