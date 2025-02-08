<?php

namespace App\Http\Controllers\Support;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\User;
use App\Services\Support\TicketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    public function __construct(
        protected TicketService $ticketService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'status' => ['string', Rule::in([
                SupportTicket::STATUS_OPEN,
                SupportTicket::STATUS_IN_PROGRESS,
                SupportTicket::STATUS_PENDING,
                SupportTicket::STATUS_RESOLVED,
                SupportTicket::STATUS_CLOSED,
            ])],
            'priority' => ['string', Rule::in([
                SupportTicket::PRIORITY_LOW,
                SupportTicket::PRIORITY_MEDIUM,
                SupportTicket::PRIORITY_HIGH,
                SupportTicket::PRIORITY_URGENT,
            ])],
            'category' => 'string',
            'assigned_to' => 'exists:users,id',
            'search' => 'string|max:100',
            'from_date' => 'date',
            'to_date' => 'date|after:from_date',
            'per_page' => 'integer|min:1|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $query = SupportTicket::query()
            ->where('team_id', $request->user()->currentTeam->id)
            ->with(['user', 'assignee'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->priority, fn($q) => $q->where('priority', $request->priority))
            ->when($request->category, fn($q) => $q->where('category', $request->category))
            ->when($request->assigned_to, fn($q) => $q->where('assigned_to', $request->assigned_to))
            ->when($request->search, function($q) use ($request) {
                $search = "%{$request->search}%";
                $q->where(function($query) use ($search) {
                    $query->where('title', 'like', $search)
                        ->orWhere('description', 'like', $search)
                        ->orWhereHas('user', fn($q) => $q->where('name', 'like', $search));
                });
            })
            ->when($request->from_date, fn($q) => $q->where('created_at', '>=', $request->from_date))
            ->when($request->to_date, fn($q) => $q->where('created_at', '<=', $request->to_date));

        $tickets = $query->latest()->paginate($request->per_page ?? 15);

        return response()->json($tickets);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string',
            'priority' => ['string', Rule::in([
                SupportTicket::PRIORITY_LOW,
                SupportTicket::PRIORITY_MEDIUM,
                SupportTicket::PRIORITY_HIGH,
                SupportTicket::PRIORITY_URGENT,
            ])],
            'due_date' => 'date|after:now',
            'attachments.*' => 'file|max:10240|mimes:jpg,jpeg,png,gif,pdf,doc,docx,xls,xlsx',
            'auto_assign' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $ticket = $this->ticketService->createTicket($request->all(), $request->user());

        return response()->json($ticket, 201);
    }

    public function show(SupportTicket $ticket): JsonResponse
    {
        $this->authorize('view', $ticket);

        $ticket->load([
            'user',
            'assignee',
            'replies' => fn($q) => $q->with(['user', 'attachments']),
            'attachments',
            'activities' => fn($q) => $q->with('user'),
        ]);

        return response()->json($ticket);
    }

    public function update(Request $request, SupportTicket $ticket): JsonResponse
    {
        $this->authorize('update', $ticket);

        $validator = Validator::make($request->all(), [
            'title' => 'string|max:255',
            'description' => 'string',
            'category' => 'string',
            'priority' => ['string', Rule::in([
                SupportTicket::PRIORITY_LOW,
                SupportTicket::PRIORITY_MEDIUM,
                SupportTicket::PRIORITY_HIGH,
                SupportTicket::PRIORITY_URGENT,
            ])],
            'due_date' => 'date|after:now',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $ticket = $this->ticketService->updateTicket($ticket, $request->all(), $request->user());

        return response()->json($ticket);
    }

    public function reply(Request $request, SupportTicket $ticket): JsonResponse
    {
        $this->authorize('reply', $ticket);

        $validator = Validator::make($request->all(), [
            'content' => 'required|string',
            'is_internal' => 'boolean',
            'attachments.*' => 'file|max:10240|mimes:jpg,jpeg,png,gif,pdf,doc,docx,xls,xlsx',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $reply = $this->ticketService->addReply($ticket, $request->all(), $request->user());

        return response()->json($reply, 201);
    }

    public function assign(Request $request, SupportTicket $ticket): JsonResponse
    {
        $this->authorize('assign', $ticket);

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $assignee = User::findOrFail($request->user_id);
        $this->ticketService->assignTicket($ticket, $assignee, $request->user());

        return response()->json($ticket->fresh(['assignee']));
    }

    public function resolve(Request $request, SupportTicket $ticket): JsonResponse
    {
        $this->authorize('resolve', $ticket);

        $validator = Validator::make($request->all(), [
            'resolution' => 'required|string',
            'reply' => 'string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $this->ticketService->resolveTicket($ticket, $request->all(), $request->user());

        return response()->json($ticket->fresh());
    }

    public function close(Request $request, SupportTicket $ticket): JsonResponse
    {
        $this->authorize('close', $ticket);

        $validator = Validator::make($request->all(), [
            'reason' => 'string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $this->ticketService->closeTicket($ticket, $request->user(), $request->reason);

        return response()->json($ticket->fresh());
    }

    public function reopen(Request $request, SupportTicket $ticket): JsonResponse
    {
        $this->authorize('reopen', $ticket);

        $validator = Validator::make($request->all(), [
            'reason' => 'string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $this->ticketService->reopenTicket($ticket, $request->user(), $request->reason);

        return response()->json($ticket->fresh());
    }
}
