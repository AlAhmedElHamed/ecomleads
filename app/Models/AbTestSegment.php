<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AbTestSegment extends Model
{
    use HasFactory;

    protected $fillable = [
        'ab_test_id',
        'name',
        'rules'
    ];

    protected $casts = [
        'rules' => 'array'
    ];

    public function abTest(): BelongsTo
    {
        return $this->belongsTo(AbTest::class);
    }

    public function evaluateUser(User $user): bool
    {
        foreach ($this->rules as $rule) {
            if (!$this->evaluateRule($user, $rule)) {
                return false;
            }
        }
        return true;
    }

    private function evaluateRule(User $user, array $rule): bool
    {
        if (!isset($rule['field']) || !isset($rule['operator']) || !isset($rule['value'])) {
            return false;
        }

        $field = $rule['field'];
        $operator = $rule['operator'];
        $value = $rule['value'];

        $userValue = data_get($user, $field);

        if ($userValue === null) {
            return false;
        }

        return match ($operator) {
            'equals' => $userValue === $value,
            'contains' => is_string($userValue) && str_contains($userValue, $value),
            'in' => in_array($userValue, (array)$value),
            'greater_than' => is_numeric($userValue) && is_numeric($value) && floatval($userValue) > floatval($value),
            'less_than' => is_numeric($userValue) && is_numeric($value) && floatval($userValue) < floatval($value),
            'between' => is_numeric($userValue) && is_array($value) && 
                        count($value) === 2 && 
                        is_numeric($value[0]) && 
                        is_numeric($value[1]) && 
                        floatval($userValue) >= floatval($value[0]) && 
                        floatval($userValue) <= floatval($value[1]),
            default => false,
        };
    }

    public function matchesUser(User $user): bool
    {
        return $this->evaluateUser($user);
    }
}
