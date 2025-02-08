<?php

namespace App\Jobs;

use App\Models\Team;
use App\Models\User;
use App\Notifications\AnalyticsExportCompleted;
use App\Services\Analytics\LeadAnalyticsService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Str;

class ExportAnalyticsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected int $teamId,
        protected Carbon $startDate,
        protected Carbon $endDate,
        protected array $metrics,
        protected string $format,
        protected int $userId
    ) {}

    public function handle(LeadAnalyticsService $analyticsService): void
    {
        $team = Team::findOrFail($this->teamId);
        $user = User::findOrFail($this->userId);

        $data = $this->gatherData($team, $analyticsService);
        $filename = $this->generateFile($data);

        // Store file in team's storage
        $path = "teams/{$team->id}/analytics/exports/{$filename}";
        Storage::put($path, $data);

        // Notify user
        $user->notify(new AnalyticsExportCompleted($path, $filename));
    }

    protected function gatherData(Team $team, LeadAnalyticsService $analyticsService): array
    {
        $data = [];

        foreach ($this->metrics as $metric) {
            switch ($metric) {
                case 'quality_metrics':
                    $data['quality_metrics'] = $analyticsService->getLeadQualityMetrics(
                        $team,
                        $this->startDate,
                        $this->endDate
                    );
                    break;

                case 'trends':
                    $data['trends'] = $analyticsService->getQualityTrends(
                        $team,
                        $this->startDate->diffInDays($this->endDate)
                    );
                    break;

                case 'rules':
                    $data['rules'] = $analyticsService->getTopPerformingRules(
                        $team,
                        $this->startDate,
                        $this->endDate
                    );
                    break;

                case 'campaign_comparison':
                    $data['campaign_comparison'] = $analyticsService->getCampaignQualityComparison(
                        $team,
                        $this->startDate,
                        $this->endDate
                    );
                    break;
            }
        }

        return $data;
    }

    protected function generateFile(array $data): string
    {
        $filename = sprintf(
            'analytics_export_%s_%s_%s.%s',
            $this->startDate->format('Y-m-d'),
            $this->endDate->format('Y-m-d'),
            Str::random(8),
            $this->format
        );

        switch ($this->format) {
            case 'excel':
                return $this->generateExcel($data, $filename);
            case 'csv':
                return $this->generateCSV($data, $filename);
            case 'pdf':
                return $this->generatePDF($data, $filename);
            default:
                throw new \InvalidArgumentException("Unsupported format: {$this->format}");
        }
    }

    protected function generateExcel(array $data, string $filename): string
    {
        $spreadsheet = new Spreadsheet();
        
        foreach ($data as $metricName => $metricData) {
            $sheet = $spreadsheet->createSheet();
            $sheet->setTitle(Str::title(str_replace('_', ' ', $metricName)));
            
            // Add headers
            $headers = $this->getHeaders($metricName);
            $sheet->fromArray($headers, null, 'A1');
            
            // Add data
            $rowIndex = 2;
            foreach ($this->formatDataForExcel($metricName, $metricData) as $row) {
                $sheet->fromArray($row, null, "A{$rowIndex}");
                $rowIndex++;
            }
        }

        $writer = new Xlsx($spreadsheet);
        $writer->save($filename);

        return $filename;
    }

    protected function generateCSV(array $data, string $filename): string
    {
        $handle = fopen($filename, 'w');

        foreach ($data as $metricName => $metricData) {
            // Add metric title
            fputcsv($handle, [strtoupper(str_replace('_', ' ', $metricName))]);
            
            // Add headers
            fputcsv($handle, $this->getHeaders($metricName));
            
            // Add data
            foreach ($this->formatDataForExcel($metricName, $metricData) as $row) {
                fputcsv($handle, $row);
            }
            
            // Add blank line between metrics
            fputcsv($handle, []);
        }

        fclose($handle);
        return $filename;
    }

    protected function generatePDF(array $data, string $filename): string
    {
        // Implementation depends on your PDF library choice
        // Here's a placeholder using a basic HTML to PDF conversion
        $html = view('exports.analytics', [
            'data' => $data,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
        ])->render();

        $pdf = app()->make('dompdf.wrapper');
        $pdf->loadHTML($html);
        $pdf->save($filename);

        return $filename;
    }

    protected function getHeaders(string $metricName): array
    {
        return match($metricName) {
            'quality_metrics' => ['Quality Level', 'Count', 'Percentage', 'Average Score'],
            'trends' => ['Date', 'Quality Level', 'Count', 'Average Score'],
            'rules' => ['Rule Name', 'Matches', 'Total Score', 'Average Score'],
            'campaign_comparison' => ['Campaign', 'Total Leads', 'Average Score', 'Hot %', 'Warm %', 'Cold %'],
            default => [],
        };
    }

    protected function formatDataForExcel(string $metricName, array $data): array
    {
        return match($metricName) {
            'quality_metrics' => collect($data['distribution'])->map(fn($item, $level) => [
                $level,
                $item['count'],
                $item['percentage'],
                $item['average_score'],
            ])->values()->toArray(),
            
            'trends' => collect($data)->map(fn($dayData, $date) => [
                $date,
                $dayData['quality_level'] ?? '',
                $dayData['count'] ?? 0,
                $dayData['average_score'] ?? 0,
            ])->values()->toArray(),
            
            'rules' => collect($data)->map(fn($rule) => [
                $rule['rule_name'],
                $rule['matches'],
                $rule['total_score'],
                $rule['average_score'],
            ])->values()->toArray(),
            
            'campaign_comparison' => collect($data)->map(fn($campaign) => [
                $campaign['campaign_name'],
                $campaign['total_leads'],
                $campaign['average_score'],
                $campaign['quality_distribution']['hot'] ?? 0,
                $campaign['quality_distribution']['warm'] ?? 0,
                $campaign['quality_distribution']['cold'] ?? 0,
            ])->values()->toArray(),
            
            default => [],
        };
    }
}
