<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'report_templates';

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
        'is_active'
    ];

    protected $casts = [
        'fields' => 'array',
        'filters' => 'array',
        'sorting' => 'array',
        'grouping' => 'array',
        'calculations' => 'array',
        'visualization' => 'array',
        'is_system' => 'boolean',
        'is_active' => 'boolean'
    ];

    public function schedules()
    {
        return $this->hasMany(ReportSchedule::class, 'report_template_id');
    }

    public function exports()
    {
        return $this->hasMany(ReportExport::class, 'report_template_id');
    }

    public function getTypeOptions(): array
    {
        return [
            'analytics' => 'Analytics Report',
            'leads' => 'Leads Report',
            'campaigns' => 'Campaign Performance',
            'performance' => 'Overall Performance'
        ];
    }

    public function getCategoryOptions(): array
    {
        return [
            'marketing' => 'Marketing',
            'sales' => 'Sales',
            'finance' => 'Finance',
            'operations' => 'Operations'
        ];
    }
}
