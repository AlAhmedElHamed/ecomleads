<?php

namespace App\Livewire\Support;

use App\Models\Team;
use App\Models\User;
use App\Models\Ticket;
use App\Models\Article;
use App\Models\Activity;
use Livewire\Component;
use App\Services\Support\MetricsService;
use App\Models\Support\AgentPerformanceMetric;
use App\Models\Support\QualityAssessmentRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class SupportMetrics extends Component
{
    public Team $team;
    public string $timeframe = 'today';
    public ?string $agentId = null;
    public array $metrics = [];
    public array $trends = [];
    public array $satisfaction = [];
    public array $performance = [];

    // Quality Assessment Modal
    public $showQualityAssessmentModal = false;
    public $selectedTicket = null;
    public $communicationScore;
    public $technicalScore;
    public $processScore;
    public $resolutionScore;
    public $assessmentFeedback;
    public $assessmentDetails = [];

    // Satisfaction Modal
    public $showSatisfactionModal = false;
    public $satisfactionRating;
    public $satisfactionFeedback;
    public $surveyResponses = [];

    protected $queryString = [
        'timeframe' => ['except' => 'today'],
        'agentId' => ['except' => ''],
    ];

    protected $rules = [
        'communicationScore' => 'required|numeric|min:0|max:100',
        'technicalScore' => 'required|numeric|min:0|max:100',
        'processScore' => 'required|numeric|min:0|max:100',
        'resolutionScore' => 'required|numeric|min:0|max:100',
        'assessmentFeedback' => 'nullable|string|max:1000',
        'assessmentDetails' => 'array',
        'satisfactionRating' => 'required|integer|min:1|max:5',
        'satisfactionFeedback' => 'nullable|string|max:1000',
        'surveyResponses' => 'array',
    ];

    public function mount(Team $team)
    {
        $this->team = $team;
        $this->loadMetrics();
    }

    public function loadMetrics()
    {
        $cacheKey = "support_metrics:{$this->team->id}:{$this->timeframe}:{$this->agentId}";
        
        $this->metrics = Cache::remember($cacheKey, now()->addMinutes(5), function () {
            return $this->calculateMetrics();
        });

        $this->trends = $this->calculateTrends();
        $this->satisfaction = $this->calculateSatisfaction();
        $this->performance = $this->calculatePerformance();
    }

    public function recordQualityAssessment()
    {
        $this->validate([
            'communicationScore' => $this->rules['communicationScore'],
            'technicalScore' => $this->rules['technicalScore'],
            'processScore' => $this->rules['processScore'],
            'resolutionScore' => $this->rules['resolutionScore'],
            'assessmentFeedback' => $this->rules['assessmentFeedback'],
        ]);

        try {
            $metricsService = app(MetricsService::class);
            $metricsService->recordQualityAssessment(
                Ticket::find($this->selectedTicket),
                Auth::user(),
                [
                    'communication' => $this->communicationScore,
                    'technical' => $this->technicalScore,
                    'process' => $this->processScore,
                    'resolution' => $this->resolutionScore,
                ],
                $this->assessmentFeedback,
                $this->assessmentDetails
            );

            $this->showQualityAssessmentModal = false;
            $this->reset(['communicationScore', 'technicalScore', 'processScore', 'resolutionScore', 'assessmentFeedback', 'assessmentDetails']);
            $this->dispatchBrowserEvent('metrics-updated');
            $this->loadMetrics(); // Refresh metrics after recording
        } catch (\Exception $e) {
            $this->addError('assessment', $e->getMessage());
        }
    }

    public function recordSatisfaction()
    {
        $this->validate([
            'satisfactionRating' => $this->rules['satisfactionRating'],
            'satisfactionFeedback' => $this->rules['satisfactionFeedback'],
        ]);

        try {
            $metricsService = app(MetricsService::class);
            $metricsService->recordSatisfaction(
                Ticket::find($this->selectedTicket),
                $this->satisfactionRating,
                $this->satisfactionFeedback,
                $this->surveyResponses
            );

            $this->showSatisfactionModal = false;
            $this->reset(['satisfactionRating', 'satisfactionFeedback', 'surveyResponses']);
            $this->dispatchBrowserEvent('metrics-updated');
            $this->loadMetrics(); // Refresh metrics after recording
        } catch (\Exception $e) {
            $this->addError('satisfaction', $e->getMessage());
        }
    }

    public function getQualityAssessments()
    {
        if (!$this->agentId) {
            return collect();
        }

        $dateRange = $this->getDateRange();
        return QualityAssessmentRecord::forAgent(User::find($this->agentId))
            ->forPeriod($dateRange[0], $dateRange[1])
            ->with(['assessor', 'ticket'])
            ->latest()
            ->get();
    }

    protected function calculateMetrics(): array
    {
        $query = Ticket::query()
            ->where('team_id', $this->team->id)
            ->when($this->agentId, fn($q) => $q->where('assigned_to', $this->agentId));

        $dateRange = $this->getDateRange();
        if ($dateRange) {
            $query->whereBetween('created_at', $dateRange);
        }

        $metrics = [
            'total_tickets' => $query->count(),
            'open_tickets' => $query->where('status', 'open')->count(),
            'resolved_tickets' => $query->where('status', 'resolved')->count(),
            'avg_response_time' => $this->calculateAverageResponseTime(),
            'avg_resolution_time' => $this->calculateAverageResolutionTime(),
            'satisfaction_rate' => $this->calculateSatisfactionRate(),
            'kb_article_views' => $this->calculateKnowledgeBaseViews(),
            'kb_article_helpfulness' => $this->calculateKnowledgeBaseHelpfulness(),
        ];

        // Calculate agent-specific metrics if an agent is selected
        if ($this->agentId) {
            $metrics = array_merge($metrics, [
                'agent_response_time' => $this->calculateAgentResponseTime($this->agentId),
                'agent_resolution_rate' => $this->calculateAgentResolutionRate($this->agentId),
                'agent_satisfaction_rate' => $this->calculateAgentSatisfactionRate($this->agentId),
                'agent_ticket_volume' => $this->calculateAgentTicketVolume($this->agentId),
            ]);
        }

        return $metrics;
    }

    protected function calculateTrends(): array
    {
        $dateRange = $this->getDateRange();
        $query = Activity::query()
            ->where('team_id', $this->team->id)
            ->where('type', 'ticket')
            ->when($dateRange, fn($q) => $q->whereBetween('created_at', $dateRange))
            ->when($this->agentId, fn($q) => $q->where('causer_id', $this->agentId));

        return [
            'ticket_volume' => $query->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count')
            )
                ->groupBy('date')
                ->orderBy('date')
                ->get()
                ->pluck('count', 'date')
                ->toArray(),

            'response_times' => $query->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('AVG(TIMESTAMPDIFF(MINUTE, tickets.created_at, activities.created_at)) as avg_time')
            )
                ->join('tickets', 'activities.subject_id', '=', 'tickets.id')
                ->where('activities.description', 'replied_to_ticket')
                ->groupBy('date')
                ->orderBy('date')
                ->get()
                ->pluck('avg_time', 'date')
                ->toArray(),
        ];
    }

    protected function calculateSatisfaction(): array
    {
        $dateRange = $this->getDateRange();
        $query = Ticket::query()
            ->where('team_id', $this->team->id)
            ->whereNotNull('satisfaction_rating')
            ->when($dateRange, fn($q) => $q->whereBetween('created_at', $dateRange))
            ->when($this->agentId, fn($q) => $q->where('assigned_to', $this->agentId));

        return [
            'ratings_distribution' => $query->select(
                'satisfaction_rating',
                DB::raw('COUNT(*) as count')
            )
                ->groupBy('satisfaction_rating')
                ->pluck('count', 'satisfaction_rating')
                ->toArray(),

            'trending' => $query->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('AVG(satisfaction_rating) as avg_rating')
            )
                ->groupBy('date')
                ->orderBy('date')
                ->get()
                ->pluck('avg_rating', 'date')
                ->toArray(),
        ];
    }

    protected function calculatePerformance(): array
    {
        $agents = User::query()
            ->whereHas('roles', fn($q) => $q->where('name', 'support_agent'))
            ->where('team_id', $this->team->id)
            ->when($this->agentId, fn($q) => $q->where('id', $this->agentId))
            ->get();

        $performance = [];
        foreach ($agents as $agent) {
            $performance[$agent->id] = [
                'name' => $agent->name,
                'metrics' => [
                    'response_time' => $this->calculateAgentResponseTime($agent->id),
                    'resolution_rate' => $this->calculateAgentResolutionRate($agent->id),
                    'satisfaction_rate' => $this->calculateAgentSatisfactionRate($agent->id),
                    'ticket_volume' => $this->calculateAgentTicketVolume($agent->id),
                ],
            ];
        }

        return $performance;
    }

    protected function calculateAverageResponseTime(): float
    {
        $dateRange = $this->getDateRange();
        return Activity::query()
            ->where('team_id', $this->team->id)
            ->where('type', 'ticket')
            ->where('description', 'replied_to_ticket')
            ->when($dateRange, fn($q) => $q->whereBetween('created_at', $dateRange))
            ->when($this->agentId, fn($q) => $q->where('causer_id', $this->agentId))
            ->join('tickets', 'activities.subject_id', '=', 'tickets.id')
            ->avg(DB::raw('TIMESTAMPDIFF(MINUTE, tickets.created_at, activities.created_at)')) ?? 0;
    }

    protected function calculateAverageResolutionTime(): float
    {
        $dateRange = $this->getDateRange();
        return Ticket::query()
            ->where('team_id', $this->team->id)
            ->where('status', 'resolved')
            ->when($dateRange, fn($q) => $q->whereBetween('created_at', $dateRange))
            ->when($this->agentId, fn($q) => $q->where('assigned_to', $this->agentId))
            ->avg(DB::raw('TIMESTAMPDIFF(MINUTE, created_at, resolved_at)')) ?? 0;
    }

    protected function calculateSatisfactionRate(): float
    {
        $dateRange = $this->getDateRange();
        $query = Ticket::query()
            ->where('team_id', $this->team->id)
            ->whereNotNull('satisfaction_rating')
            ->when($dateRange, fn($q) => $q->whereBetween('created_at', $dateRange))
            ->when($this->agentId, fn($q) => $q->where('assigned_to', $this->agentId));

        $total = $query->count();
        if ($total === 0) {
            return 0;
        }

        $satisfied = $query->where('satisfaction_rating', '>=', 4)->count();
        return ($satisfied / $total) * 100;
    }

    protected function calculateKnowledgeBaseViews(): int
    {
        $dateRange = $this->getDateRange();
        return Activity::query()
            ->where('team_id', $this->team->id)
            ->where('type', 'article')
            ->where('description', 'viewed_article')
            ->when($dateRange, fn($q) => $q->whereBetween('created_at', $dateRange))
            ->count();
    }

    protected function calculateKnowledgeBaseHelpfulness(): float
    {
        $dateRange = $this->getDateRange();
        $query = Article::query()
            ->where('team_id', $this->team->id)
            ->whereNotNull('helpful_votes')
            ->when($dateRange, fn($q) => $q->whereBetween('created_at', $dateRange));

        $totalVotes = $query->sum(DB::raw('helpful_votes + unhelpful_votes'));
        if ($totalVotes === 0) {
            return 0;
        }

        $helpfulVotes = $query->sum('helpful_votes');
        return ($helpfulVotes / $totalVotes) * 100;
    }

    protected function calculateAgentResponseTime(string $agentId): float
    {
        $dateRange = $this->getDateRange();
        return Activity::query()
            ->where('team_id', $this->team->id)
            ->where('type', 'ticket')
            ->where('description', 'replied_to_ticket')
            ->where('causer_id', $agentId)
            ->when($dateRange, fn($q) => $q->whereBetween('created_at', $dateRange))
            ->join('tickets', 'activities.subject_id', '=', 'tickets.id')
            ->avg(DB::raw('TIMESTAMPDIFF(MINUTE, tickets.created_at, activities.created_at)')) ?? 0;
    }

    protected function calculateAgentResolutionRate(string $agentId): float
    {
        $dateRange = $this->getDateRange();
        $query = Ticket::query()
            ->where('team_id', $this->team->id)
            ->where('assigned_to', $agentId)
            ->when($dateRange, fn($q) => $q->whereBetween('created_at', $dateRange));

        $total = $query->count();
        if ($total === 0) {
            return 0;
        }

        $resolved = $query->where('status', 'resolved')->count();
        return ($resolved / $total) * 100;
    }

    protected function calculateAgentSatisfactionRate(string $agentId): float
    {
        $dateRange = $this->getDateRange();
        $query = Ticket::query()
            ->where('team_id', $this->team->id)
            ->where('assigned_to', $agentId)
            ->whereNotNull('satisfaction_rating')
            ->when($dateRange, fn($q) => $q->whereBetween('created_at', $dateRange));

        $total = $query->count();
        if ($total === 0) {
            return 0;
        }

        $satisfied = $query->where('satisfaction_rating', '>=', 4)->count();
        return ($satisfied / $total) * 100;
    }

    protected function calculateAgentTicketVolume(string $agentId): int
    {
        $dateRange = $this->getDateRange();
        return Ticket::query()
            ->where('team_id', $this->team->id)
            ->where('assigned_to', $agentId)
            ->when($dateRange, fn($q) => $q->whereBetween('created_at', $dateRange))
            ->count();
    }

    protected function getDateRange(): ?array
    {
        return match($this->timeframe) {
            'today' => [now()->startOfDay(), now()->endOfDay()],
            'yesterday' => [now()->subDay()->startOfDay(), now()->subDay()->endOfDay()],
            'this_week' => [now()->startOfWeek(), now()->endOfWeek()],
            'last_week' => [now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek()],
            'this_month' => [now()->startOfMonth(), now()->endOfMonth()],
            'last_month' => [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()],
            'this_year' => [now()->startOfYear(), now()->endOfYear()],
            'last_year' => [now()->subYear()->startOfYear(), now()->subYear()->endOfYear()],
            default => null,
        };
    }

    public function render()
    {
        $agents = User::query()
            ->whereHas('roles', fn($q) => $q->where('name', 'support_agent'))
            ->where('team_id', $this->team->id)
            ->get();

        return view('livewire.support.metrics-manager', [
            'agents' => $agents,
            'qualityAssessments' => $this->getQualityAssessments(),
        ])->layout('layouts.app');
    }
}
