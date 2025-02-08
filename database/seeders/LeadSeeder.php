<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Lead;
use App\Models\LeadForm;
use App\Models\LeadScore;
use App\Models\LeadScoringRule;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

class LeadSeeder extends Seeder
{
    private array $formTypes = ['contact', 'newsletter', 'product_interest', 'event_registration'];
    private array $leadStatuses = ['new', 'contacted', 'qualified', 'converted', 'lost'];
    private array $industries = ['technology', 'healthcare', 'finance'];

    public function run(): void
    {
        Team::with('members')->get()->each(function ($team) {
            // Get team owner
            $owner = $team->members()->where('team_members.role', 'owner')->first();
            if (!$owner) {
                return;
            }

            // Create scoring rules
            $this->createScoringRules($team, $owner);

            // Create lead forms and leads for each campaign
            Campaign::where('team_id', $team->id)->get()->each(function ($campaign) use ($team, $owner) {
                // Create 1-2 forms per campaign
                for ($i = 1; $i <= rand(1, 2); $i++) {
                    $form = $this->createLeadForm($campaign, $owner);

                    // Create 10-20 leads per form
                    $this->createLeads($form, rand(10, 20), $owner);
                }
            });
        });
    }

    private function createScoringRules(Team $team, User $owner): void
    {
        // Demographic scoring rules
        LeadScoringRule::create([
            'name' => 'Location Score',
            'rule_type' => 'demographic',
            'criteria' => [
                'field' => 'country',
                'values' => ['US', 'CA', 'UK'],
                'points' => 10,
            ],
            'team_id' => $team->id,
            'created_by' => $owner->id,
        ]);

        LeadScoringRule::create([
            'name' => 'Industry Score',
            'rule_type' => 'demographic',
            'criteria' => [
                'field' => 'industry',
                'values' => $this->industries,
                'points' => 15,
            ],
            'team_id' => $team->id,
            'created_by' => $owner->id,
        ]);

        // Behavioral scoring rules
        LeadScoringRule::create([
            'name' => 'Page Views Score',
            'rule_type' => 'behavioral',
            'criteria' => [
                'field' => 'page_views',
                'operator' => '>',
                'value' => 5,
                'points' => 20,
            ],
            'team_id' => $team->id,
            'created_by' => $owner->id,
        ]);

        LeadScoringRule::create([
            'name' => 'Form Submissions Score',
            'rule_type' => 'behavioral',
            'criteria' => [
                'field' => 'form_submissions',
                'operator' => '>=',
                'value' => 2,
                'points' => 25,
            ],
            'team_id' => $team->id,
            'created_by' => $owner->id,
        ]);
    }

    private function createLeadForm(Campaign $campaign, User $owner): LeadForm
    {
        return LeadForm::create([
            'campaign_id' => $campaign->id,
            'user_id' => $owner->id,
            'team_id' => $campaign->team->id,
            'name' => ucwords(str_replace('_', ' ', fake()->randomElement($this->formTypes))) . ' Form',
            'type' => fake()->randomElement($this->formTypes),
            'status' => 'active',
            'fields' => $this->getFormFields(),
            'settings' => [
                'submit_button_text' => 'Submit',
                'success_message' => 'Thank you for your interest!',
                'redirect_url' => 'https://example.com/thank-you',
                'notification_emails' => ['notifications@example.com'],
            ],
        ]);
    }

    private function getFormFields(): array
    {
        return [
            [
                'name' => 'first_name',
                'label' => 'First Name',
                'type' => 'text',
                'required' => true,
            ],
            [
                'name' => 'last_name',
                'label' => 'Last Name',
                'type' => 'text',
                'required' => true,
            ],
            [
                'name' => 'email',
                'label' => 'Email Address',
                'type' => 'email',
                'required' => true,
            ],
            [
                'name' => 'phone',
                'label' => 'Phone Number',
                'type' => 'tel',
                'required' => false,
            ],
            [
                'name' => 'company',
                'label' => 'Company Name',
                'type' => 'text',
                'required' => false,
            ],
            [
                'name' => 'industry',
                'label' => 'Industry',
                'type' => 'select',
                'options' => $this->industries,
                'required' => true,
            ],
            [
                'name' => 'country',
                'label' => 'Country',
                'type' => 'select',
                'options' => ['US', 'CA', 'UK', 'AU', 'DE', 'FR'],
                'required' => true,
            ],
        ];
    }

    private function createLeads(LeadForm $form, int $count, User $owner): void
    {
        for ($i = 1; $i <= $count; $i++) {
            $lead = Lead::create([
                'form_id' => $form->id,
                'campaign_id' => $form->campaign_id,
                'team_id' => $form->team_id,
                'user_id' => $owner->id,
                'status' => fake()->randomElement($this->leadStatuses),
                'data' => [
                    'first_name' => fake()->firstName(),
                    'last_name' => fake()->lastName(),
                    'email' => fake()->email(),
                    'phone' => fake()->phoneNumber(),
                    'company' => fake()->company(),
                    'industry' => fake()->randomElement($this->industries),
                    'country' => fake()->randomElement(['US', 'CA', 'UK', 'AU', 'DE', 'FR']),
                ],
                'metadata' => [
                    'ip_address' => fake()->ipv4(),
                    'user_agent' => fake()->userAgent(),
                    'page_views' => fake()->numberBetween(1, 10),
                    'form_submissions' => fake()->numberBetween(1, 3),
                    'source' => $form->campaign->platform,
                    'medium' => 'cpc',
                    'campaign' => $form->campaign->name,
                ],
            ]);

            // Calculate and save lead score
            $this->calculateLeadScore($lead);
        }
    }

    private function calculateLeadScore(Lead $lead): void
    {
        $totalScore = 0;
        $details = [];

        // Apply scoring rules
        LeadScoringRule::where('team_id', $lead->team_id)->get()->each(function ($rule) use (&$totalScore, &$details, $lead) {
            $score = $this->applyRule($rule, $lead);
            if ($score > 0) {
                $totalScore += $score;
                $details[$rule->name] = $score;
            }
        });

        // Create lead score record
        LeadScore::create([
            'lead_id' => $lead->id,
            'score' => $totalScore,
            'details' => $details,
        ]);
    }

    private function applyRule(LeadScoringRule $rule, Lead $lead): int
    {
        if ($rule->rule_type === 'demographic') {
            $value = $lead->data[$rule->criteria['field']] ?? null;
            if ($value && in_array($value, $rule->criteria['values'])) {
                return $rule->criteria['points'];
            }
        } elseif ($rule->rule_type === 'behavioral') {
            $value = $lead->metadata[$rule->criteria['field']] ?? null;
            if ($value && $this->compareValues($value, $rule->criteria['operator'], $rule->criteria['value'])) {
                return $rule->criteria['points'];
            }
        }

        return 0;
    }

    private function compareValues($value1, string $operator, $value2): bool
    {
        return match($operator) {
            '>' => $value1 > $value2,
            '<' => $value1 < $value2,
            '>=' => $value1 >= $value2,
            '<=' => $value1 <= $value2,
            '=' => $value1 == $value2,
            '!=' => $value1 != $value2,
            default => false,
        };
    }
}
