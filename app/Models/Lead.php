<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;

class Lead extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'status',
        'source',
        'notes',
        'value',
        'data',
        'campaign_id',
        'user_id',
        'team_id',
        'assigned_to',
        'first_response_at',
        'last_contacted_at',
    ];

    protected $casts = [
        'data' => 'array',
        'value' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }

    public function toSearchableArray()
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'company' => $this->company,
            'status' => $this->status,
            'source' => $this->source,
            'notes' => $this->notes,
            'value' => $this->value,
        ];
    }
}
