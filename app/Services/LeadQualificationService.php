<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\Team;
use App\Models\User;
use App\Models\LeadScore;
use App\Models\LeadAssignment;
use App\Models\LeadScoringRule;
use App\Notifications\LeadAssignedNotification;
use App\Services\CRM\CRMService;
use Illuminate\Support\Facades\Log;

class LeadQualificationService
{
    protected CRMService $crmService;

    public function __construct(CRMService $crmService)
    {
        $this->crmService = $crmService;
    }

    public function qualifyLead(Lead $lead): LeadScore
    {
        try {
            // Get team's scoring rules
            $rules = LeadScoringRule::where('team_id', $lead->campaign->team_id)
                ->where('is_active', true)
                ->get();

            $totalScore = 0;
            $ruleMatches = [];

            // Evaluate each rule against the lead data
            foreach ($rules as $rule) {
                $fieldValue = $this->extractFieldValue($lead, $rule->field);
                
                if ($rule->evaluateField($fieldValue)) {
                    $totalScore += $rule->score;
                    $ruleMatches[] = [
                        'rule_id' => $rule->id,
                        'rule_name' => $rule->name,
                        'score' => $rule->score,
                    ];
                }
            }

            // Create or update lead score
            $leadScore = LeadScore::updateOrCreate(
                ['lead_id' => $lead->id],
                [
                    'total_score' => $totalScore,
                    'qualification_status' => $this->determineQualificationStatus($totalScore),
                    'rule_matches' => $ruleMatches,
                ]
            );

            // Update lead status
            $lead->update(['status' => 'qualified']);

            // Sync with CRM
            $this->crmService->syncLead($lead);

            // Assign lead if it's qualified enough
            if ($leadScore->qualification_status === 'hot') {
                $this->assignLead($lead);
            }

            Log::info('Lead qualified successfully', [
                'lead_id' => $lead->id,
                'score' => $totalScore,
                'status' => $leadScore->qualification_status,
            ]);

            return $leadScore;
        } catch (\Exception $e) {
            Log::error('Failed to qualify lead', [
                'lead_id' => $lead->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function assignLead(Lead $lead): LeadAssignment
    {
        try {
            // Get team members who can handle leads
            $availableUsers = $lead->campaign->team->members()
                ->whereHas('permissions', function ($query) {
                    $query->where('name', 'handle_leads');
                })
                ->get();

            if ($availableUsers->isEmpty()) {
                throw new \Exception('No available users to handle the lead');
            }

            // Find the user with the least number of active assignments
            $selectedUser = $availableUsers
                ->sortBy(function ($user) {
                    return $user->leadAssignments()
                        ->where('status', 'pending')
                        ->count();
                })
                ->first();

            // Create assignment
            $assignment = LeadAssignment::create([
                'lead_id' => $lead->id,
                'user_id' => $selectedUser->id,
                'status' => 'pending',
                'assigned_at' => now(),
            ]);

            // Notify user
            $selectedUser->notify(new LeadAssignedNotification($assignment));

            Log::info('Lead assigned successfully', [
                'lead_id' => $lead->id,
                'user_id' => $selectedUser->id,
            ]);

            return $assignment;
        } catch (\Exception $e) {
            Log::error('Failed to assign lead', [
                'lead_id' => $lead->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    protected function extractFieldValue(Lead $lead, string $field): mixed
    {
        // Handle nested fields using dot notation
        $parts = explode('.', $field);
        $value = $lead->form_data;

        foreach ($parts as $part) {
            if (!isset($value[$part])) {
                return null;
            }
            $value = $value[$part];
        }

        return $value;
    }

    protected function determineQualificationStatus(int $score): string
    {
        return match(true) {
            $score >= 80 => 'hot',
            $score >= 50 => 'warm',
            default => 'cold',
        };
    }
}
