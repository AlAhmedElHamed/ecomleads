<?php

namespace App\Services\Export\Drivers;

use App\Services\Export\Contracts\ExportDriverInterface;
use Illuminate\Database\Eloquent\Collection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExcelExportDriver implements ExportDriverInterface
{
    public function export(Collection $data, array $fields): string
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Add headers
        $column = 1;
        foreach ($fields as $field) {
            $sheet->setCellValueByColumnAndRow($column, 1, $field['label'] ?? $field['name']);
            $column++;
        }

        // Add records
        $row = 2;
        foreach ($data as $record) {
            $transformedRecord = $this->transformRecord($record->toArray(), $fields);
            $column = 1;
            foreach ($transformedRecord as $value) {
                $sheet->setCellValueByColumnAndRow($column, $row, $value);
                $column++;
            }
            $row++;
        }

        // Auto-size columns
        foreach (range(1, count($fields)) as $col) {
            $sheet->getColumnDimensionByColumn($col)->setAutoSize(true);
        }

        // Create Excel file
        $writer = new Xlsx($spreadsheet);
        $tempFile = tempnam(sys_get_temp_dir(), 'export');
        $writer->save($tempFile);

        $content = file_get_contents($tempFile);
        unlink($tempFile);

        return $content;
    }

    public function getContentType(): string
    {
        return 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
    }

    public function getFileExtension(): string
    {
        return 'xlsx';
    }

    public function transformRecord(array $record, array $fields): array
    {
        $transformed = [];
        foreach ($fields as $field) {
            $value = data_get($record, $field['name']);
            
            // Handle special field types
            if (isset($field['type'])) {
                $value = match($field['type']) {
                    'date' => $value ? \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($value) : null,
                    'datetime' => $value ? \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($value) : null,
                    'boolean' => $value ? 'Yes' : 'No',
                    'array' => is_array($value) ? json_encode($value) : $value,
                    default => $value,
                };
            }

            $transformed[] = $value ?? '';
        }
        return $transformed;
    }
}
