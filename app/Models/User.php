<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Scout\Searchable;
use App\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, Searchable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'company_name',
        'position',
        'industry',
        'bio',
        'account_type',
        'avatar',
        'subscription_features',
        'business_type',
        'primary_platform',
        'monthly_ad_spend',
        'connected_platforms',
        'business_settings',
        'notification_preferences',
        'onboarding_completed_at',
        'country',
        'interests',
        'age',
        'subscription_starts_at',
        'subscription_ends_at',
        'profile',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'subscription_features' => 'json',
        'connected_platforms' => 'json',
        'business_settings' => 'json',
        'notification_preferences' => 'json',
        'interests' => 'json',
        'onboarding_completed_at' => 'datetime',
        'subscription_starts_at' => 'datetime',
        'subscription_ends_at' => 'datetime',
        'monthly_ad_spend' => 'decimal:2',
        'age' => 'integer',
        'profile' => 'array',
    ];

    public function twoFactorAuth(): HasOne
    {
        return $this->hasOne(TwoFactorAuth::class);
    }

    public function has2FAEnabled(): bool
    {
        return $this->twoFactorAuth && $this->twoFactorAuth->isEnabled();
    }

    /**
     * Check if two-factor authentication is enabled for the user.
     */
    public function hasTwoFactorEnabled(): bool
    {
        return ! is_null($this->two_factor_confirmed_at);
    }

    /**
     * Check if two-factor authentication is required for the user.
     */
    public function isTwoFactorRequired(): bool
    {
        if (! $this->two_factor_required_at) {
            return false;
        }

        return $this->two_factor_required_at->isPast() && ! $this->hasTwoFactorEnabled();
    }

    /**
     * Get the remaining days until two-factor authentication becomes required.
     */
    public function getTwoFactorGraceDaysRemaining(): ?int
    {
        if (! $this->two_factor_required_at || $this->hasTwoFactorEnabled()) {
            return null;
        }

        return max(0, now()->diffInDays($this->two_factor_required_at));
    }

    /**
     * Generate new recovery codes for the user.
     */
    public function generateRecoveryCodes(): array
    {
        $this->two_factor_recovery_codes = collect(range(1, 8))->map(function () {
            return sprintf('%s-%s', Str::random(10), Str::random(10));
        })->all();

        $this->save();

        return $this->two_factor_recovery_codes;
    }

    /**
     * Get all teams that the user belongs to.
     */
    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'team_user')
                    ->withTimestamps()
                    ->withPivot('role');
    }

    /**
     * Get the current team of the user.
     */
    public function currentTeam()
    {
        return $this->belongsTo(Team::class, 'current_team_id');
    }

    /**
     * Get all teams owned by the user.
     */
    public function ownedTeams()
    {
        return $this->hasMany(Team::class, 'owner_id');
    }

    public function campaigns()
    {
        return $this->hasMany(Campaign::class);
    }

    public function ownedCampaigns()
    {
        return $this->hasMany(Campaign::class, 'user_id');
    }

    public function ownedLeads()
    {
        return $this->hasMany(Lead::class, 'user_id');
    }

    public function abTests(): HasMany
    {
        return $this->hasMany(AbTest::class);
    }

    public function toSearchableArray()
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'status' => $this->status,
            'created_at' => $this->created_at,
        ];
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_user')
                    ->withPivot('team_id')
                    ->withTimestamps();
    }

    public function hasRole($role)
    {
        if (is_array($role)) {
            return $this->roles()->whereIn('name', $role)->exists();
        }
        return $this->roles()->where('name', $role)->exists();
    }

    public function assignRole($role)
    {
        if (is_string($role)) {
            $role = Role::where('name', $role)->firstOrFail();
        }
        $this->roles()->syncWithoutDetaching([$role->id]);
    }

    public function removeRole($role)
    {
        if (is_string($role)) {
            $role = Role::where('name', $role)->firstOrFail();
        }
        $this->roles()->detach($role);
    }

    public function scopeRole($query, $roles)
    {
        if (is_array($roles)) {
            return $query->whereHas('roles', function ($query) use ($roles) {
                $query->whereIn('name', $roles);
            });
        }
        return $query->whereHas('roles', function ($query) use ($roles) {
            $query->where('name', $roles);
        });
    }
}
