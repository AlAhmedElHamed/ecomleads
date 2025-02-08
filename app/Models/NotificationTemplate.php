<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'event',
        'title_template',
        'body_template',
        'channels',
        'metadata',
        'is_active',
    ];

    protected $casts = [
        'channels' => 'array',
        'metadata' => 'array',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeForEvent($query, $event)
    {
        return $query->where('event', $event);
    }

    public function renderTitle(array $data = []): string
    {
        return $this->renderTemplate($this->title_template, $data);
    }

    public function renderBody(array $data = []): string
    {
        return $this->renderTemplate($this->body_template, $data);
    }

    protected function renderTemplate(string $template, array $data): string
    {
        $rendered = $template;
        foreach ($data as $key => $value) {
            $rendered = str_replace("{{$key}}", $value, $rendered);
        }
        return $rendered;
    }

    public function supportsChannel(string $channel): bool
    {
        return in_array($channel, $this->channels);
    }

    public function getMetadataValue(string $key, $default = null)
    {
        return $this->metadata[$key] ?? $default;
    }
}
