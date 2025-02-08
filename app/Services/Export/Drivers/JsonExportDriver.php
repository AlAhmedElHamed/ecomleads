<?php

namespace App\Services\Export\Drivers;

use App\Services\Export\Contracts\ExportDriverInterface;
use Illuminate\Database\Eloquent\Collection;

class JsonExportDriver implements ExportDriverInterface
{
    public function export(Collection $data, array $fields): string
    {
        $exportData = [];
        foreach ($data as $record) {
            $exportData[] = $this->transformRecord($record->toArray(), $fields);
        }

        return json_encode($exportData, JSON_PRETTY_PRINT);
    }

    public function getContentType(): string
    {
        return 'application/json';
    }

    public function getFileExtension(): string
    {
        return 'json';
    }

    public function transformRecord(array $record, array $fields): array
    {
        $transformed = [];
        foreach ($fields as $field) {
            $key = $field['label'] ?? $field['name'];
            $value = data_get($record, $field['name']);
            
            // Handle special field types
            if (isset($field['type'])) {
                $value = match($field['type']) {
                    'date' => $value ? date('Y-m-d', strtotime($value)) : null,
                    'datetime' => $value ? date('Y-m-d\TH:i:s\Z', strtotime($value)) : null,
                    'boolean' => (bool) $value,
                    'array' => is_array($value) ? $value : json_decode($value, true),
                    default => $value,
                };
            }

            $transformed[$key] = $value ?? null;
        }
        return $transformed;
    }
}
