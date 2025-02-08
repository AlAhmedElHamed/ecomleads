<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

trait Auditable
{
    protected static function bootAuditable()
    {
        static::created(function (Model $model) {
            static::audit('created', $model);
        });

        static::updated(function (Model $model) {
            static::audit('updated', $model);
        });

        static::deleted(function (Model $model) {
            static::audit('deleted', $model);
        });
    }

    protected static function audit(string $event, Model $model, array $tags = []): void
    {
        $request = request();

        AuditLog::create([
            'user_id' => Auth::id(),
            'event' => $event,
            'auditable_type' => get_class($model),
            'auditable_id' => $model->getKey(),
            'old_values' => $event === 'created' ? [] : $model->getOriginal(),
            'new_values' => $event === 'deleted' ? [] : $model->getAttributes(),
            'url' => $request->fullUrl(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'tags' => $tags,
        ]);
    }

    /**
     * Create a custom audit log entry.
     */
    public function auditLog(string $event, array $oldValues = [], array $newValues = [], array $tags = []): void
    {
        $request = request();

        AuditLog::create([
            'user_id' => Auth::id(),
            'event' => $event,
            'auditable_type' => get_class($this),
            'auditable_id' => $this->getKey(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'url' => $request->fullUrl(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'tags' => $tags,
        ]);
    }

    /**
     * Get all audit logs for this model.
     */
    public function auditLogs()
    {
        return $this->morphMany(AuditLog::class, 'auditable');
    }
}
