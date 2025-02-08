<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'category',
        'description',
        'fields',
        'filters',
        'sorting',
        'grouping',
        'calculations',
        'visualization',
        'is_system',
        'is_active',
    ];

    protected $casts = [
        'fields' => 'array',
        'filters' => 'array',
        'sorting' => 'array',
        'grouping' => 'array',
        'calculations' => 'array',
        'visualization' => 'array',
        'is_system' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function schedules()
    {
        return $this->hasMany(ReportSchedule::class);
    }

    public function exports()
    {
        return $this->hasMany(ReportExport::class);
    }

    public function snapshots()
    {
        return $this->hasMany(ReportSnapshot::class);
    }

    public function favorites()
    {
        return $this->hasMany(ReportFavorite::class);
    }

    public function getAvailableFields(): array
    {
        return collect($this->fields)->mapWithKeys(function ($field) {
            return [$field['key'] => [
                'label' => $field['label'] ?? $field['key'],
                'type' => $field['type'] ?? 'string',
                'format' => $field['format'] ?? null,
                'sortable' => $field['sortable'] ?? true,
                'filterable' => $field['filterable'] ?? true,
                'groupable' => $field['groupable'] ?? false,
            ]];
        })->toArray();
    }

    public function getFilterConfig(string $key): ?array
    {
        return collect($this->filters)->firstWhere('key', $key);
    }

    public function validateFilterValues(array $values): array
    {
        $validatedValues = [];
        foreach ($values as $key => $value) {
            $filter = $this->getFilterConfig($key);
            if ($filter && $this->isValidFilterValue($value, $filter)) {
                $validatedValues[$key] = $value;
            }
        }
        return $validatedValues;
    }

    protected function isValidFilterValue($value, array $filter): bool
    {
        return match ($filter['type']) {
            'select' => in_array($value, $filter['options'] ?? []),
            'multi_select' => is_array($value) && empty(array_diff($value, $filter['options'] ?? [])),
            'date' => strtotime($value) !== false,
            'date_range' => is_array($value) && count($value) === 2 && 
                           strtotime($value[0]) !== false && strtotime($value[1]) !== false,
            'number' => is_numeric($value),
            'number_range' => is_array($value) && count($value) === 2 && 
                            is_numeric($value[0]) && is_numeric($value[1]),
            'boolean' => is_bool($value) || in_array($value, [0, 1, '0', '1']),
            default => true,
        };
    }

    public function getDefaultSorting(): array
    {
        return $this->sorting['default'] ?? [];
    }

    public function getAvailableCalculations(): array
    {
        return collect($this->calculations)->mapWithKeys(function ($calc) {
            return [$calc['key'] => [
                'label' => $calc['label'],
                'type' => $calc['type'],
                'field' => $calc['field'],
                'format' => $calc['format'] ?? null,
            ]];
        })->toArray();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeInCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeSystem($query)
    {
        return $query->where('is_system', true);
    }

    public function scopeCustom($query)
    {
        return $query->where('is_system', false);
    }
}
