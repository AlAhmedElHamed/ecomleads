<?php

namespace App\Exports;

use App\Models\AbTest;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AbTestResultsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $abTest;
    protected $metrics;

    public function __construct(AbTest $abTest)
    {
        $this->abTest = $abTest->load(['variants.conversions', 'variants.results']);
        $this->metrics = array_merge(
            [$abTest->success_metric],
            $abTest->secondary_metrics ?? []
        );
    }

    public function collection()
    {
        return $this->abTest->variants;
    }

    public function headings(): array
    {
        $baseHeadings = [
            'Variant Name',
            'Type',
            'Traffic Allocation',
            'Total Visits',
            'Total Conversions'
        ];

        foreach ($this->metrics as $metric) {
            $baseHeadings[] = ucwords(str_replace('_', ' ', $metric));
            $baseHeadings[] = 'Improvement';
            $baseHeadings[] = 'Confidence';
        }

        $baseHeadings = array_merge($baseHeadings, [
            'Total Revenue',
            'Total Cost',
            'Start Date',
            'End Date'
        ]);

        return $baseHeadings;
    }

    public function map($variant): array
    {
        $row = [
            $variant->name,
            $variant->is_control ? 'Control' : 'Test',
            number_format($variant->traffic_allocation * 100, 1) . '%',
            $variant->visits_count,
            $variant->conversions_count
        ];

        foreach ($this->metrics as $metric) {
            $result = $variant->results->firstWhere('metric', $metric);
            $row[] = $result ? number_format($result->value, 2) : 'N/A';
            $row[] = $variant->is_control ? 'N/A' : ($result ? sprintf('%+.1f%%', $result->improvement * 100) : 'N/A');
            $row[] = $variant->is_control ? 'N/A' : ($result ? number_format($result->confidence * 100, 1) . '%' : 'N/A');
        }

        $row = array_merge($row, [
            '$' . number_format($variant->conversions->sum('revenue'), 2),
            '$' . number_format($variant->conversions->sum('cost'), 2),
            $this->abTest->start_date->format('Y-m-d'),
            $this->abTest->end_date->format('Y-m-d')
        ]);

        return $row;
    }

    public function styles(Worksheet $sheet)
    {
        $lastColumn = $sheet->getHighestColumn();
        
        // Style header row
        $sheet->getStyle('A1:' . $lastColumn . '1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4F46E5']
            ]
        ]);

        // Auto-size columns
        foreach (range('A', $lastColumn) as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        // Add borders
        $sheet->getStyle('A1:' . $lastColumn . ($sheet->getHighestRow()))->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                ]
            ]
        ]);

        return $sheet;
    }
}
