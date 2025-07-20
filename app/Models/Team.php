<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Team extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'name',
        'owner_id',
        'user_id',
        'personal_team',
        'description',
        'settings',
        'status'
    ];

    protected $casts = [
        'settings' => 'array',
        'status' => 'string',
        'owner_id' => 'integer',
        'user_id' => 'integer',
        'personal_team' => 'boolean',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'description', 'settings', 'status'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "Team has been {$eventName}");
    }

    public function getSettings(string $key = null, $default = null)
    {
        if ($key === null) {
            return $this->settings;
        }

        return data_get($this->settings, $key, $default);
    }

    public function updateSettings(array $settings)
    {
        $this->settings = array_merge($this->settings ?? [], $settings);
        return $this->save();
    }

    /**
     * Get the users that belong to the team.
     */
    public function socialAccounts(): HasMany
    {
        return $this->hasMany(SocialAccount::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withTimestamps()
            ->withPivot('role');
    }

    public function campaigns()
    {
        return $this->hasMany(Campaign::class);
    }

    public function leads()
    {
        return $this->hasManyThrough(Lead::class, Campaign::class, 'team_id', 'campaign_id');
    }

    public function budgets()
    {
        return $this->hasMany(Budget::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function abTests()
    {
        return $this->hasMany(AbTest::class);
    }

    /**
     * Get the owner of the team.
     */
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'team_members')
            ->withPivot('role', 'permissions')
            ->withTimestamps();
    }

    public function invitations()
    {
        return $this->hasMany(TeamInvitation::class);
    }

    public function addMember(User $user, string $role = 'member', array $permissions = [])
    {
        return $this->members()->attach($user, [
            'role' => $role,
            'permissions' => json_encode($permissions)
        ]);
    }

    public function removeMember(User $user)
    {
        return $this->members()->detach($user);
    }

    public function hasMember(User $user)
    {
        return $this->members()->where('user_id', $user->id)->exists();
    }

    public function isOwner(User $user)
    {
        return $this->owner_id === $user->id;
    }

    public function getMemberRole(User $user)
    {
        $member = $this->members()->where('user_id', $user->id)->first();
        return $member ? $member->pivot->role : null;
    }

    public function getMemberPermissions(User $user)
    {
        $member = $this->members()->where('user_id', $user->id)->first();
        return $member ? json_decode($member->pivot->permissions, true) : [];
    }

    public function canManageCampaigns(User $user)
    {
        if ($this->isOwner($user)) return true;
        
        $permissions = $this->getMemberPermissions($user);
        return in_array('manage_campaigns', $permissions);
    }

    public function canManageBudgets(User $user)
    {
        if ($this->isOwner($user)) return true;
        
        $permissions = $this->getMemberPermissions($user);
        return in_array('manage_budgets', $permissions);
    }

    public function canManageMembers(User $user)
    {
        if ($this->isOwner($user)) return true;
        
        $role = $this->getMemberRole($user);
        return $role === 'admin';
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeOwned($query, User $user)
    {
        return $query->where('owner_id', $user->id);
    }

    public function scopeMemberOf($query, User $user)
    {
        return $query->whereHas('members', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        });
    }

    public function subscription()
    {
        return $this->hasOne(Subscription::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function paymentMethods()
    {
        return $this->hasMany(PaymentMethod::class);
    }

    public function defaultPaymentMethod()
    {
        return $this->paymentMethods()->where('is_default', true)->first();
    }
}
