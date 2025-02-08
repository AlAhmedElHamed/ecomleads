<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TwoFactorAuth extends Model
{
    protected $fillable = [
        'user_id',
        'secret',
        'recovery_codes',
        'enabled_at',
        'method', // 'app' or 'sms'
    ];

    protected $casts = [
        'recovery_codes' => 'array',
        'enabled_at' => 'datetime',
    ];

    protected $hidden = [
        'secret',
        'recovery_codes',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isEnabled(): bool
    {
        return !is_null($this->enabled_at);
    }

    public function verifyCode(string $code): bool
    {
        if (!$this->isEnabled()) {
            return false;
        }

        if (in_array($code, $this->recovery_codes)) {
            $this->recovery_codes = array_diff($this->recovery_codes, [$code]);
            $this->save();
            return true;
        }

        return google2fa()->verifyKey($this->secret, $code);
    }

    public function generateRecoveryCodes(): array
    {
        $this->recovery_codes = collect(range(1, 8))->map(function () {
            return bin2hex(random_bytes(10));
        })->all();

        $this->save();

        return $this->recovery_codes;
    }
}
