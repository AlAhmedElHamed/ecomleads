<?php

declare(strict_types=1);

namespace App\Services\Lead;

use App\Models\Lead;
use App\Models\Team;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class LeadScoringService
{
    private const CACHE_TTL = 3600; // 1 hour
    private const MAX_SCORE = 100;
    private const MIN_SCORE = 0;

    public function updateRules(Team $team, array $rules): array
    {
        $this->validateRules($rules);

        $settings = $team->settings;
        $settings['lead_scoring_rules'] = $rules;
        
        $team->update(['settings' => $settings]);
        
        // Clear cache
        Cache::forget("team:{$team->id}:scoring_rules");

        return $rules;
    }

    public function calculateScore(Lead $lead): array
    {
        $rules = $this->getTeamScoringRules($lead->team);
        $score = 0;
        $breakdown = [];

        // Basic Information Score
        $basicScore = $this->calculateBasicInfoScore($lead, $rules['basic_info']);
        $score += $basicScore['score'];
        $breakdown['basic_info'] = $basicScore;

        // Behavioral Score
        $behavioralScore = $this->calculateBehavioralScore($lead, $rules['behavioral']);
        $score += $behavioralScore['score'];
        $breakdown['behavioral'] = $behavioralScore;

        // Demographic Score
        $demographicScore = $this->calculateDemographicScore($lead, $rules['demographic']);
        $score += $demographicScore['score'];
        $breakdown['demographic'] = $demographicScore;

        // Custom Fields Score
        $customScore = $this->calculateCustomFieldsScore($lead, $rules['custom_fields']);
        $score += $customScore['score'];
        $breakdown['custom_fields'] = $customScore;

        // Ensure score is within bounds
        $finalScore = min(max($score, self::MIN_SCORE), self::MAX_SCORE);

        // Save the score
        $this->saveScore($lead, $finalScore, $breakdown, 'automatic');

        return [
            'score' => $finalScore,
            'breakdown' => $breakdown,
            'calculated_at' => Carbon::now(),
            'type' => 'automatic'
        ];
    }

    public function setManualScore(Lead $lead, int $score, ?string $notes = null): array
    {
        $score = min(max($score, self::MIN_SCORE), self::MAX_SCORE);

        $scoreData = [
            'score' => $score,
            'breakdown' => ['manual_score' => ['score' => $score, 'notes' => $notes]],
            'calculated_at' => Carbon::now(),
            'type' => 'manual'
        ];

        $this->saveScore($lead, $score, $scoreData['breakdown'], 'manual', $notes);

        return $scoreData;
    }

    public function recalculateTeamScores(Team $team): array
    {
        $leads = Lead::where('team_id', $team->id)
            ->where(function ($query) {
                $query->whereNull('last_scored_at')
                    ->orWhere('last_scored_at', '<=', Carbon::now()->subHours(24));
            })
            ->get();

        $results = [
            'total_leads' => $leads->count(),
            'processed' => 0,
            'failed' => 0,
            'score_changes' => 0
        ];

        foreach ($leads as $lead) {
            try {
                $oldScore = $lead->score;
                $newScore = $this->calculateScore($lead);
                
                $results['processed']++;
                if ($oldScore !== $newScore['score']) {
                    $results['score_changes']++;
                }
            } catch (\Exception $e) {
                $results['failed']++;
            }
        }

        return $results;
    }

    public function getScoreHistory(Lead $lead): Collection
    {
        return DB::table('lead_score_history')
            ->where('lead_id', $lead->id)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getTeamScoreStats(Team $team): array
    {
        $stats = DB::table('leads')
            ->where('team_id', $team->id)
            ->select(
                DB::raw('COUNT(*) as total_leads'),
                DB::raw('AVG(score) as avg_score'),
                DB::raw('MIN(score) as min_score'),
                DB::raw('MAX(score) as max_score'),
                DB::raw('COUNT(CASE WHEN score >= 80 THEN 1 END) as high_value_leads'),
                DB::raw('COUNT(CASE WHEN score >= 50 AND score < 80 THEN 1 END) as medium_value_leads'),
                DB::raw('COUNT(CASE WHEN score < 50 THEN 1 END) as low_value_leads')
            )
            ->first();

        $conversionStats = DB::table('leads')
            ->where('team_id', $team->id)
            ->where('status', 'converted')
            ->select(
                DB::raw('AVG(score) as avg_conversion_score'),
                DB::raw('COUNT(*) as total_conversions')
            )
            ->first();

        return [
            'total_leads' => $stats->total_leads,
            'score_distribution' => [
                'average' => round($stats->avg_score ?? 0, 2),
                'minimum' => $stats->min_score ?? 0,
                'maximum' => $stats->max_score ?? 0
            ],
            'lead_categories' => [
                'high_value' => $stats->high_value_leads,
                'medium_value' => $stats->medium_value_leads,
                'low_value' => $stats->low_value_leads
            ],
            'conversion_metrics' => [
                'total_conversions' => $conversionStats->total_conversions,
                'avg_conversion_score' => round($conversionStats->avg_conversion_score ?? 0, 2),
                'conversion_rate' => $stats->total_leads > 0 
                    ? round(($conversionStats->total_conversions / $stats->total_leads) * 100, 2)
                    : 0
            ]
        ];
    }

    private function calculateBasicInfoScore(Lead $lead, array $rules): array
    {
        $score = 0;
        $details = [];

        foreach ($rules as $field => $points) {
            if (!empty($lead->$field)) {
                $score += $points;
                $details[$field] = $points;
            }
        }

        return [
            'score' => $score,
            'details' => $details
        ];
    }

    private function calculateBehavioralScore(Lead $lead, array $rules): array
    {
        $score = 0;
        $details = [];

        // Website Visits
        if (isset($rules['visit_frequency'])) {
            $visits = $lead->visits()->count();
            foreach ($rules['visit_frequency'] as $threshold => $points) {
                if ($visits >= $threshold) {
                    $score += $points;
                    $details['visits'] = $points;
                    break;
                }
            }
        }

        // Form Submissions
        if (isset($rules['form_submissions'])) {
            $submissions = $lead->submissions()->count();
            foreach ($rules['form_submissions'] as $threshold => $points) {
                if ($submissions >= $threshold) {
                    $score += $points;
                    $details['submissions'] = $points;
                    break;
                }
            }
        }

        // Email Engagement
        if (isset($rules['email_engagement'])) {
            $engagement = $this->calculateEmailEngagement($lead);
            foreach ($rules['email_engagement'] as $threshold => $points) {
                if ($engagement >= $threshold) {
                    $score += $points;
                    $details['email_engagement'] = $points;
                    break;
                }
            }
        }

        return [
            'score' => $score,
            'details' => $details
        ];
    }

    private function calculateDemographicScore(Lead $lead, array $rules): array
    {
        $score = 0;
        $details = [];

        foreach ($rules as $field => $criteria) {
            if (isset($lead->$field) && isset($criteria[$lead->$field])) {
                $points = $criteria[$lead->$field];
                $score += $points;
                $details[$field] = $points;
            }
        }

        return [
            'score' => $score,
            'details' => $details
        ];
    }

    private function calculateCustomFieldsScore(Lead $lead, array $rules): array
    {
        $score = 0;
        $details = [];

        $customFields = $lead->custom_fields ?? [];

        foreach ($rules as $field => $criteria) {
            if (isset($customFields[$field])) {
                $value = $customFields[$field];
                if (isset($criteria[$value])) {
                    $points = $criteria[$value];
                    $score += $points;
                    $details[$field] = $points;
                }
            }
        }

        return [
            'score' => $score,
            'details' => $details
        ];
    }

    private function calculateEmailEngagement(Lead $lead): float
    {
        $emailStats = $lead->emailStats()->first();
        
        if (!$emailStats) {
            return 0;
        }

        $opens = $emailStats->opens ?? 0;
        $clicks = $emailStats->clicks ?? 0;
        $replies = $emailStats->replies ?? 0;

        return ($opens * 0.3) + ($clicks * 0.5) + ($replies * 1.0);
    }

    private function saveScore(Lead $lead, int $score, array $breakdown, string $type, ?string $notes = null): void
    {
        // Update lead
        $lead->update([
            'score' => $score,
            'last_scored_at' => Carbon::now()
        ]);

        // Save to history
        DB::table('lead_score_history')->insert([
            'lead_id' => $lead->id,
            'score' => $score,
            'breakdown' => json_encode($breakdown),
            'type' => $type,
            'notes' => $notes,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }

    private function validateRules(array $rules): void
    {
        $requiredSections = ['basic_info', 'behavioral', 'demographic', 'custom_fields'];

        foreach ($requiredSections as $section) {
            if (!isset($rules[$section])) {
                throw new \Exception("Missing required scoring section: {$section}");
            }
        }

        // Validate basic info rules
        foreach ($rules['basic_info'] as $field => $points) {
            if (!is_numeric($points)) {
                throw new \Exception("Invalid points value for basic info field: {$field}");
            }
        }

        // Validate behavioral rules
        $behavioralFields = ['visit_frequency', 'form_submissions', 'email_engagement'];
        foreach ($behavioralFields as $field) {
            if (isset($rules['behavioral'][$field])) {
                foreach ($rules['behavioral'][$field] as $threshold => $points) {
                    if (!is_numeric($threshold) || !is_numeric($points)) {
                        throw new \Exception("Invalid threshold or points for behavioral field: {$field}");
                    }
                }
            }
        }
    }

    private function getTeamScoringRules(Team $team): array
    {
        return Cache::remember("team:{$team->id}:scoring_rules", self::CACHE_TTL, function () use ($team) {
            $settings = $team->settings;
            return $settings['lead_scoring_rules'] ?? $this->getDefaultScoringRules();
        });
    }

    private function getDefaultScoringRules(): array
    {
        return [
            'basic_info' => [
                'email' => 10,
                'phone' => 15,
                'company' => 10,
                'position' => 5
            ],
            'behavioral' => [
                'visit_frequency' => [
                    1 => 5,
                    5 => 10,
                    10 => 15
                ],
                'form_submissions' => [
                    1 => 10,
                    3 => 20,
                    5 => 30
                ],
                'email_engagement' => [
                    1 => 5,
                    3 => 10,
                    5 => 15
                ]
            ],
            'demographic' => [
                'industry' => [
                    'technology' => 15,
                    'healthcare' => 12,
                    'finance' => 10,
                    'other' => 5
                ],
                'company_size' => [
                    '1-10' => 5,
                    '11-50' => 10,
                    '51-200' => 15,
                    '201+' => 20
                ]
            ],
            'custom_fields' => []
        ];
    }
}
