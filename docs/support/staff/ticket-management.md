# Ticket Management Guide

## Ticket Workflow

### Ticket States
```php
// app/Enums/TicketStatus.php
enum TicketStatus: string
{
    case NEW = 'new';
    case ASSIGNED = 'assigned';
    case IN_PROGRESS = 'in_progress';
    case PENDING = 'pending';
    case RESOLVED = 'resolved';
    case CLOSED = 'closed';
}

// app/Enums/TicketPriority.php
enum TicketPriority: string
{
    case LOW = 'low';
    case MEDIUM = 'medium';
    case HIGH = 'high';
    case URGENT = 'urgent';
}
```

### Ticket Assignment
```php
// app/Services/TicketAssignmentService.php
class TicketAssignmentService
{
    public function autoAssign(Ticket $ticket): ?User
    {
        $availableAgents = User::role('support_agent')
            ->where('is_available', true)
            ->whereDoesntHave('tickets', function ($query) {
                $query->whereIn('status', ['assigned', 'in_progress'])
                    ->where('updated_at', '>', now()->subHours(2));
            })
            ->get();

        if ($availableAgents->isEmpty()) {
            return null;
        }

        $agent = $availableAgents->sortBy(function ($agent) {
            return $agent->tickets()
                ->whereDate('created_at', today())
                ->count();
        })->first();

        $ticket->update([
            'assigned_to' => $agent->id,
            'status' => TicketStatus::ASSIGNED,
        ]);

        event(new TicketAssigned($ticket, $agent));

        return $agent;
    }
}
```

## Response Management

### Response Templates
```php
// app/Models/ResponseTemplate.php
class ResponseTemplate extends Model
{
    protected $fillable = [
        'title',
        'content',
        'category',
        'tags',
    ];

    protected $casts = [
        'tags' => 'array',
    ];

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByTags($query, array $tags)
    {
        return $query->whereJsonContains('tags', $tags);
    }
}
```

### Response Generation
```php
// app/Services/ResponseGeneratorService.php
class ResponseGeneratorService
{
    public function generateResponse(Ticket $ticket, ResponseTemplate $template)
    {
        $response = $template->content;

        $replacements = [
            '{customer_name}' => $ticket->customer->name,
            '{ticket_id}' => $ticket->reference,
            '{company_name}' => config('app.name'),
            '{agent_name}' => auth()->user()->name,
        ];

        return strtr($response, $replacements);
    }
}
```

## Performance Tracking

### Agent Metrics
```php
// app/Services/AgentPerformanceService.php
class AgentPerformanceService
{
    public function getMetrics(User $agent, $period = 'today'): array
    {
        $query = $agent->tickets();

        switch ($period) {
            case 'today':
                $query->whereDate('created_at', today());
                break;
            case 'week':
                $query->whereBetween('created_at', [now()->startOfWeek(), now()]);
                break;
            case 'month':
                $query->whereMonth('created_at', now()->month);
                break;
        }

        $tickets = $query->get();

        return [
            'total_tickets' => $tickets->count(),
            'resolved_tickets' => $tickets->where('status', TicketStatus::RESOLVED)->count(),
            'average_response_time' => $this->calculateAverageResponseTime($tickets),
            'customer_satisfaction' => $this->calculateSatisfactionScore($tickets),
        ];
    }

    private function calculateAverageResponseTime($tickets)
    {
        return $tickets->avg(function ($ticket) {
            return $ticket->first_response_at?->diffInMinutes($ticket->created_at);
        });
    }

    private function calculateSatisfactionScore($tickets)
    {
        $ratedTickets = $tickets->whereNotNull('rating');
        
        if ($ratedTickets->isEmpty()) {
            return 0;
        }

        return $ratedTickets->avg('rating');
    }
}
```

## Escalation Procedures

### Ticket Escalation
```php
// app/Services/TicketEscalationService.php
class TicketEscalationService
{
    private $rules = [
        TicketPriority::URGENT => [
            'threshold' => 30, // minutes
            'notify_roles' => ['support_supervisor', 'support_manager'],
        ],
        TicketPriority::HIGH => [
            'threshold' => 120,
            'notify_roles' => ['support_supervisor'],
        ],
    ];

    public function checkForEscalation()
    {
        $tickets = Ticket::whereIn('status', [
            TicketStatus::NEW,
            TicketStatus::ASSIGNED,
            TicketStatus::IN_PROGRESS,
        ])->get();

        foreach ($tickets as $ticket) {
            $this->processTicket($ticket);
        }
    }

    private function processTicket(Ticket $ticket)
    {
        $rule = $this->rules[$ticket->priority] ?? null;
        
        if (!$rule) {
            return;
        }

        $waitingTime = $ticket->updated_at->diffInMinutes(now());
        
        if ($waitingTime >= $rule['threshold']) {
            $this->escalateTicket($ticket, $rule['notify_roles']);
        }
    }

    private function escalateTicket(Ticket $ticket, array $roles)
    {
        $supervisors = User::role($roles)->get();

        Notification::send($supervisors, new TicketEscalated($ticket));

        $ticket->update([
            'is_escalated' => true,
            'escalated_at' => now(),
        ]);

        event(new TicketEscalatedEvent($ticket));
    }
}
```

## Quality Assurance

### Response Review
```php
// app/Services/QualityAssuranceService.php
class QualityAssuranceService
{
    public function reviewResponse(TicketResponse $response): array
    {
        $checks = [
            'grammar' => $this->checkGrammar($response->content),
            'tone' => $this->checkTone($response->content),
            'completeness' => $this->checkCompleteness($response),
            'accuracy' => $this->checkAccuracy($response),
        ];

        $score = collect($checks)->avg('score');

        return [
            'checks' => $checks,
            'overall_score' => $score,
            'needs_review' => $score < 0.8,
        ];
    }

    private function checkGrammar($content)
    {
        // Implement grammar checking logic
        return ['score' => 0.9, 'issues' => []];
    }

    private function checkTone($content)
    {
        // Implement tone analysis
        return ['score' => 0.85, 'issues' => []];
    }
}
```
