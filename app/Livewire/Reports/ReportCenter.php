<?php

namespace App\Livewire\Reports;

use App\Models\ReportTemplate;
use App\Models\ReportExport;
use App\Models\ReportFavorite;
use App\Services\ReportingService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

class ReportCenter extends Component
{
    use WithPagination;

    public $selectedType = 'leads';
    public $selectedCategory = null;
    public $showFilters = false;
    public $filterValues = [];
    public $exportFormat = 'csv';
    public $showScheduleModal = false;
    public $showSnapshotModal = false;
    public $scheduleConfig = [
        'name' => '',
        'frequency' => 'daily',
        'schedule' => [],
        'delivery' => [
            'format' => 'csv',
            'email' => true,
            'storage' => true,
        ],
    ];
    public $snapshotConfig = [
        'name' => '',
    ];

    protected $queryString = [
        'selectedType' => ['except' => 'leads'],
        'selectedCategory' => ['except' => ''],
    ];

    public function mount()
    {
        $this->selectedCategory = $this->getDefaultCategory();
    }

    public function getTemplatesProperty()
    {
        return ReportTemplate::query()
            ->where('type', $this->selectedType)
            ->when($this->selectedCategory, function ($query) {
                $query->where('category', $this->selectedCategory);
            })
            ->where(function ($query) {
                $query->where('is_system', true)
                    ->orWhere('team_id', auth()->user()->currentTeam->id);
            })
            ->orderBy('name')
            ->get();
    }

    public function getFavoritesProperty()
    {
        return ReportFavorite::query()
            ->with('template')
            ->where('team_id', auth()->user()->currentTeam->id)
            ->orderBy('sort_order')
            ->get();
    }

    public function getRecentExportsProperty()
    {
        return ReportExport::query()
            ->with('template')
            ->where('team_id', auth()->user()->currentTeam->id)
            ->where('user_id', auth()->id())
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();
    }

    public function getSelectedTemplateProperty()
    {
        return $this->templates->first();
    }

    public function updatedSelectedType()
    {
        $this->selectedCategory = $this->getDefaultCategory();
        $this->filterValues = [];
    }

    public function updatedSelectedCategory()
    {
        $this->filterValues = [];
    }

    protected function getDefaultCategory()
    {
        return match($this->selectedType) {
            'leads' => 'conversion',
            'activities' => 'engagement',
            'performance' => 'team_metrics',
            'financial' => 'revenue',
            default => null,
        };
    }

    public function generateReport()
    {
        $this->validate([
            'exportFormat' => 'required|in:csv,xlsx,pdf,json',
        ]);

        $export = app(ReportingService::class)->generateReport(
            $this->selectedTemplate,
            $this->filterValues,
            $this->exportFormat
        );

        $this->dispatch('report-generated', exportId: $export->id);
    }

    public function scheduleReport()
    {
        $this->validate([
            'scheduleConfig.name' => 'required|string|max:255',
            'scheduleConfig.frequency' => 'required|in:hourly,daily,weekly,monthly,custom',
            'scheduleConfig.delivery.format' => 'required|in:csv,xlsx,pdf,json',
        ]);

        app(ReportingService::class)->scheduleReport(
            $this->selectedTemplate,
            $this->scheduleConfig['name'],
            $this->scheduleConfig['frequency'],
            $this->scheduleConfig['schedule'],
            $this->scheduleConfig['delivery'],
            $this->filterValues
        );

        $this->showScheduleModal = false;
        $this->dispatch('report-scheduled');
    }

    public function createSnapshot()
    {
        $this->validate([
            'snapshotConfig.name' => 'required|string|max:255',
        ]);

        app(ReportingService::class)->createSnapshot(
            $this->selectedTemplate,
            $this->snapshotConfig['name'],
            $this->filterValues
        );

        $this->showSnapshotModal = false;
        $this->dispatch('snapshot-created');
    }

    public function toggleFavorite()
    {
        $favorite = ReportFavorite::query()
            ->where('report_template_id', $this->selectedTemplate->id)
            ->where('team_id', auth()->user()->currentTeam->id)
            ->first();

        if ($favorite) {
            $favorite->delete();
        } else {
            ReportFavorite::create([
                'report_template_id' => $this->selectedTemplate->id,
                'user_id' => auth()->id(),
                'team_id' => auth()->user()->currentTeam->id,
                'filter_values' => $this->filterValues,
            ]);
        }
    }

    #[On('export-completed')]
    public function handleExportCompleted($exportId)
    {
        $export = ReportExport::find($exportId);
        
        if ($export && $export->isComplete()) {
            $this->dispatch('notify', [
                'type' => 'success',
                'message' => 'Report generated successfully',
                'action' => [
                    'label' => 'Download',
                    'url' => $export->getDownloadUrl(),
                ],
            ]);
        }
    }

    #[On('export-failed')]
    public function handleExportFailed($exportId)
    {
        $export = ReportExport::find($exportId);
        
        if ($export && $export->isFailed()) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Failed to generate report: ' . $export->error,
            ]);
        }
    }

    public function render()
    {
        return view('livewire.reports.report-center', [
            'templates' => $this->templates,
            'favorites' => $this->favorites,
            'recentExports' => $this->recentExports,
            'selectedTemplate' => $this->selectedTemplate,
        ]);
    }
}
