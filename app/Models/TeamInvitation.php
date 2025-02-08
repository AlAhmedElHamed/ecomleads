<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class TeamInvitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'team_id',
        'email',
        'role',
        'permissions',
        'token',
        'status',
        'expires_at'
    ];

    protected $casts = [
        'permissions' => 'array',
        'expires_at' => 'datetime',
        'status' => 'string'
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($invitation) {
            $invitation->token = $invitation->token ?? Str::random(32);
            $invitation->expires_at = $invitation->expires_at ?? now()->addDays(7);
        });
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function isExpired()
    {
        return $this->expires_at->isPast();
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function accept(User $user)
    {
        if ($this->isExpired()) {
            throw new \Exception('Invitation has expired.');
        }

        if (!$this->isPending()) {
            throw new \Exception('Invitation has already been used.');
        }

        if ($this->email !== $user->email) {
            throw new \Exception('This invitation is for a different email address.');
        }

        $this->team->addMember($user, $this->role, $this->permissions);

        $this->update(['status' => 'accepted']);

        return true;
    }

    public function decline()
    {
        if (!$this->isPending()) {
            throw new \Exception('Invitation has already been used.');
        }

        $this->update(['status' => 'declined']);

        return true;
    }

    public function cancel()
    {
        if (!$this->isPending()) {
            throw new \Exception('Invitation has already been used.');
        }

        $this->update(['status' => 'cancelled']);

        return true;
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending')
            ->where('expires_at', '>', now());
    }

    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<=', now());
    }
}
