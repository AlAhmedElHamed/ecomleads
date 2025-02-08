<?php

namespace App\Services\Support;

use App\Models\SupportTicket;
use App\Models\Team;
use App\Models\User;
use App\Models\TicketActivity;
use App\Models\TicketReply;
use App\Models\TicketAttachment;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TicketService
{
    public function createTicket(array $data, User $user): SupportTicket
    {
        return DB::transaction(function () use ($data, $user) {
            $ticket = SupportTicket::create([
                'team_id' => $user->currentTeam->id,
                'user_id' => $user->id,
                'title' => $data['title'],
                'description' => $data['description'],
                'category' => $data['category'],
                'priority' => $data['priority'] ?? SupportTicket::PRIORITY_MEDIUM,
                'due_date' => $data['due_date'] ?? null,
                'metadata' => $data['metadata'] ?? null,
            ]);

            // Create activity log
            $this->logActivity($ticket, $user, TicketActivity::TYPE_CREATED, 'Ticket created');

            // Handle attachments
            if (isset($data['attachments'])) {
                foreach ($data['attachments'] as $attachment) {
                    $this->addAttachment($ticket, $attachment, $user);
                }
            }

            // Auto-assign if needed
            if (isset($data['auto_assign']) && $data['auto_assign']) {
                $this->autoAssignTicket($ticket);
            }

            return $ticket->fresh(['user', 'assignee', 'attachments']);
        });
    }

    public function updateTicket(SupportTicket $ticket, array $data, User $user): SupportTicket
    {
        return DB::transaction(function () use ($ticket, $data, $user) {
            $changes = [];

            // Track changes for activity log
            foreach ($data as $field => $value) {
                if ($ticket->$field !== $value) {
                    $changes[$field] = [
                        'from' => $ticket->$field,
                        'to' => $value
                    ];
                }
            }

            $ticket->update($data);

            // Log changes
            foreach ($changes as $field => $change) {
                $description = "Changed $field from '{$change['from']}' to '{$change['to']}'";
                $this->logActivity($ticket, $user, TicketActivity::TYPE_UPDATED, $description, ['field' => $field]);
            }

            return $ticket->fresh(['user', 'assignee', 'attachments']);
        });
    }

    public function addReply(SupportTicket $ticket, array $data, User $user): TicketReply
    {
        return DB::transaction(function () use ($ticket, $data, $user) {
            $reply = $ticket->replies()->create([
                'user_id' => $user->id,
                'content' => $data['content'],
                'is_internal' => $data['is_internal'] ?? false,
                'metadata' => $data['metadata'] ?? null,
            ]);

            // Handle attachments
            if (isset($data['attachments'])) {
                foreach ($data['attachments'] as $attachment) {
                    $this->addAttachment($ticket, $attachment, $user, $reply);
                }
            }

            // Log activity
            $activityType = $data['is_internal'] ?? false
                ? TicketActivity::TYPE_INTERNAL_NOTE
                : TicketActivity::TYPE_REPLIED;

            $this->logActivity($ticket, $user, $activityType, 'Added reply to ticket');

            // Update ticket status if needed
            if (!$data['is_internal'] && $ticket->status === SupportTicket::STATUS_PENDING) {
                $ticket->update(['status' => SupportTicket::STATUS_IN_PROGRESS]);
            }

            return $reply->load(['user', 'attachments']);
        });
    }

    public function assignTicket(SupportTicket $ticket, User $assignee, User $assigner): void
    {
        DB::transaction(function () use ($ticket, $assignee, $assigner) {
            $previousAssignee = $ticket->assignee;

            $ticket->update([
                'assigned_to' => $assignee->id,
                'status' => SupportTicket::STATUS_IN_PROGRESS,
            ]);

            $description = $previousAssignee
                ? "Reassigned from {$previousAssignee->name} to {$assignee->name}"
                : "Assigned to {$assignee->name}";

            $this->logActivity($ticket, $assigner, TicketActivity::TYPE_ASSIGNED, $description, [
                'previous_assignee' => $previousAssignee?->id,
                'new_assignee' => $assignee->id,
            ]);
        });
    }

    public function resolveTicket(SupportTicket $ticket, array $data, User $user): void
    {
        DB::transaction(function () use ($ticket, $data, $user) {
            $ticket->update([
                'status' => SupportTicket::STATUS_RESOLVED,
                'resolution' => $data['resolution'],
                'resolution_time' => now(),
            ]);

            $this->logActivity($ticket, $user, TicketActivity::TYPE_STATUS_CHANGED, 'Ticket resolved', [
                'resolution' => $data['resolution'],
            ]);

            if (isset($data['reply'])) {
                $this->addReply($ticket, [
                    'content' => $data['reply'],
                    'is_internal' => false,
                ], $user);
            }
        });
    }

    public function closeTicket(SupportTicket $ticket, User $user, ?string $reason = null): void
    {
        DB::transaction(function () use ($ticket, $user, $reason) {
            $ticket->update([
                'status' => SupportTicket::STATUS_CLOSED,
                'metadata' => array_merge($ticket->metadata ?? [], [
                    'closed_reason' => $reason,
                    'closed_at' => now(),
                ]),
            ]);

            $this->logActivity($ticket, $user, TicketActivity::TYPE_CLOSED, 'Ticket closed', [
                'reason' => $reason,
            ]);
        });
    }

    public function reopenTicket(SupportTicket $ticket, User $user, ?string $reason = null): void
    {
        DB::transaction(function () use ($ticket, $user, $reason) {
            $ticket->update([
                'status' => SupportTicket::STATUS_OPEN,
                'metadata' => array_merge($ticket->metadata ?? [], [
                    'reopened_reason' => $reason,
                    'reopened_at' => now(),
                ]),
            ]);

            $this->logActivity($ticket, $user, TicketActivity::TYPE_REOPENED, 'Ticket reopened', [
                'reason' => $reason,
            ]);
        });
    }

    protected function addAttachment(
        SupportTicket $ticket,
        UploadedFile $file,
        User $user,
        ?TicketReply $reply = null
    ): TicketAttachment {
        $path = $file->store("teams/{$ticket->team_id}/tickets/{$ticket->id}/attachments");

        $attachment = $ticket->attachments()->create([
            'reply_id' => $reply?->id,
            'user_id' => $user->id,
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
        ]);

        $this->logActivity($ticket, $user, TicketActivity::TYPE_ATTACHMENT_ADDED, 'Added attachment', [
            'attachment_id' => $attachment->id,
            'file_name' => $attachment->file_name,
        ]);

        return $attachment;
    }

    protected function autoAssignTicket(SupportTicket $ticket): void
    {
        // Get available support staff
        $availableStaff = $ticket->team
            ->users()
            ->whereHas('roles', fn($q) => $q->where('name', 'support_staff'))
            ->get();

        if ($availableStaff->isEmpty()) {
            return;
        }

        // Simple round-robin assignment
        $assignee = $availableStaff->sortBy(function ($staff) {
            return $staff->assignedTickets()
                ->where('status', '!=', SupportTicket::STATUS_CLOSED)
                ->count();
        })->first();

        if ($assignee) {
            $this->assignTicket($ticket, $assignee, $assignee);
        }
    }

    protected function logActivity(
        SupportTicket $ticket,
        User $user,
        string $type,
        string $description,
        ?array $metadata = null
    ): TicketActivity {
        return $ticket->activities()->create([
            'user_id' => $user->id,
            'activity_type' => $type,
            'description' => $description,
            'metadata' => $metadata,
        ]);
    }
}
