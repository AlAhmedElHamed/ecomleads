<?php

namespace App\Livewire\User;

use App\Models\User;
use App\Models\Lead;
use App\Models\Task;
use App\Models\Message;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use League\Csv\Writer;

class ActivityReports extends Component
{
    use WithPagination;

    public $startDate;
    public $endDate;
    public $reportType = 'leads';
    public $groupBy = 'day';
    public $exportFormat = 'csv';
    public $isGenerating = false;

    protected $queryString = [
        'startDate' => ['except' => ''],
        'endDate' => ['except' => ''],
        'reportType' => ['except' => 'leads'],
        'groupBy' => ['except' => 'day']
    ];

    protected $rules = [
        'startDate' => 'required|date',
        'endDate' => 'required|date|after_or_equal:startDate',
        'reportType' => 'required|in:leads,tasks,messages,all',
        'groupBy' => 'required|in:day,week,month',
        'exportFormat' => 'required|in:csv,xlsx,pdf'
    ];

    public function mount()
    {
        $this->startDate = now()->subMonth()->format('Y-m-d');
        $this->endDate = now()->format('Y-m-d');
    }

    public function getReportDataProperty()
    {
        $user = auth()->user();
        $query = $this->getBaseQuery();

        $data = match($this->reportType) {
            'leads' => $this->getLeadsReport($user, $query),
            'tasks' => $this->getTasksReport($user, $query),
            'messages' => $this->getMessagesReport($user, $query),
            'all' => $this->getAllActivityReport($user, $query)
        };

        return $this->groupData($data);
    }

    protected function getBaseQuery()
    {
        return [
            ['created_at', '>=', $this->startDate . ' 00:00:00'],
            ['created_at', '<=', $this->endDate . ' 23:59:59']
        ];
    }

    protected function getLeadsReport($user, $query)
    {
        return Lead::where('assigned_to', $user->id)
            ->where($query)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN status = "converted" THEN 1 ELSE 0 END) as converted'),
                DB::raw('SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending')
            )
            ->groupBy('date')
            ->get();
    }

    protected function getTasksReport($user, $query)
    {
        return Task::whereHas('members', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
        ->where($query)
        ->select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as total'),
            DB::raw('SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed'),
            DB::raw('SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending')
        )
        ->groupBy('date')
        ->get();
    }

    protected function getMessagesReport($user, $query)
    {
        return Message::where('user_id', $user->id)
            ->where($query)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total'),
                DB::raw('COUNT(DISTINCT channel_id) as channels')
            )
            ->groupBy('date')
            ->get();
    }

    protected function getAllActivityReport($user, $query)
    {
        $leads = $this->getLeadsReport($user, $query);
        $tasks = $this->getTasksReport($user, $query);
        $messages = $this->getMessagesReport($user, $query);

        return [
            'leads' => $leads,
            'tasks' => $tasks,
            'messages' => $messages
        ];
    }

    protected function groupData($data)
    {
        if ($this->groupBy === 'day') {
            return $data;
        }

        $grouped = collect();
        $format = $this->groupBy === 'week' ? 'W' : 'm';

        foreach ($data as $item) {
            $key = date($format, strtotime($item->date));
            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    'date' => $item->date,
                    'total' => 0,
                    'converted' => 0,
                    'pending' => 0,
                    'completed' => 0,
                    'channels' => 0
                ];
            }

            $grouped[$key]['total'] += $item->total;
            if (isset($item->converted)) $grouped[$key]['converted'] += $item->converted;
            if (isset($item->pending)) $grouped[$key]['pending'] += $item->pending;
            if (isset($item->completed)) $grouped[$key]['completed'] += $item->completed;
            if (isset($item->channels)) $grouped[$key]['channels'] += $item->channels;
        }

        return $grouped;
    }

    public function generateReport()
    {
        $this->validate();
        $this->isGenerating = true;

        try {
            $data = $this->reportData;
            $filename = "activity_report_{$this->reportType}_{$this->startDate}_{$this->endDate}.{$this->exportFormat}";

            match($this->exportFormat) {
                'csv' => $this->generateCsvReport($data, $filename),
                'xlsx' => $this->generateExcelReport($data, $filename),
                'pdf' => $this->generatePdfReport($data, $filename)
            };

            $this->isGenerating = false;
            session()->flash('message', __('Report generated successfully.'));
            
            return Storage::disk('public')->download("reports/{$filename}");
        } catch (\Exception $e) {
            $this->isGenerating = false;
            session()->flash('error', __('Failed to generate report. Please try again.'));
        }
    }

    protected function generateCsvReport($data, $filename)
    {
        $csv = Writer::createFromString('');
        
        // Add headers
        $headers = ['Date', 'Total'];
        if ($this->reportType === 'leads' || $this->reportType === 'all') {
            $headers = array_merge($headers, ['Converted', 'Pending']);
        }
        if ($this->reportType === 'tasks' || $this->reportType === 'all') {
            $headers = array_merge($headers, ['Completed', 'Pending']);
        }
        if ($this->reportType === 'messages' || $this->reportType === 'all') {
            $headers = array_merge($headers, ['Channels']);
        }
        
        $csv->insertOne($headers);

        // Add data
        foreach ($data as $row) {
            $csvRow = [$row->date, $row->total];
            if ($this->reportType === 'leads' || $this->reportType === 'all') {
                $csvRow = array_merge($csvRow, [$row->converted ?? 0, $row->pending ?? 0]);
            }
            if ($this->reportType === 'tasks' || $this->reportType === 'all') {
                $csvRow = array_merge($csvRow, [$row->completed ?? 0, $row->pending ?? 0]);
            }
            if ($this->reportType === 'messages' || $this->reportType === 'all') {
                $csvRow = array_merge($csvRow, [$row->channels ?? 0]);
            }
            
            $csv->insertOne($csvRow);
        }

        Storage::disk('public')->put("reports/{$filename}", $csv->toString());
    }

    protected function generateExcelReport($data, $filename)
    {
        // Implementation for Excel export
        // Using Laravel Excel or similar package
    }

    protected function generatePdfReport($data, $filename)
    {
        // Implementation for PDF export
        // Using DomPDF or similar package
    }

    public function getReportTypesProperty()
    {
        return [
            'leads' => __('Leads Activity'),
            'tasks' => __('Tasks Activity'),
            'messages' => __('Messages Activity'),
            'all' => __('All Activity')
        ];
    }

    public function getGroupByOptionsProperty()
    {
        return [
            'day' => __('Daily'),
            'week' => __('Weekly'),
            'month' => __('Monthly')
        ];
    }

    public function getExportFormatsProperty()
    {
        return [
            'csv' => 'CSV',
            'xlsx' => 'Excel',
            'pdf' => 'PDF'
        ];
    }

    public function render()
    {
        return view('livewire.user.activity-reports');
    }
}
