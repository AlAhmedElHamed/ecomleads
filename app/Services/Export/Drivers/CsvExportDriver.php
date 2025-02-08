<?php

namespace App\Services\Export\Drivers;

use App\Services\Export\Contracts\ExportDriverInterface;
use Illuminate\Database\Eloquent\Collection;
use League\Csv\Writer;

class CsvExportDriver implements ExportDriverInterface
{
    public function export(Collection $data, array $fields): string
    {
        $csv = Writer::createFromString('');
        
        // Add headers
        $headers = array_map(function ($field) {
            return $field['label'] ?? $field['name'];
        }, $fields);
        $csv->insertOne($headers);

        // Add records
        foreach ($data as $record) {
            $csv->insertOne($this->transformRecord($record->toArray(), $fields));
        }

        return $csv->toString();
    }

    public function getContentType(): string
    {
        return 'text/csv';
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }

    public function transformRecord(array $record, array $fields): array
    {
        $transformed = [];
        foreach ($fields as $field) {
            $value = data_get($record, $field['name']);
            
            // Handle special field types
            if (isset($field['type'])) {
                $value = match($field['type']) {
                    'date' => $value ? date('Y-m-d', strtotime($value)) : '',
                    'datetime' => $value ? date('Y-m-d H:i:s', strtotime($value)) : '',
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
