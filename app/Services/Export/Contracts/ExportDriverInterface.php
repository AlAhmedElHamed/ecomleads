<?php

namespace App\Services\Export\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface ExportDriverInterface
{
    /**
     * Export data to the specified format
     */
    public function export(Collection $data, array $fields): string;

    /**
     * Get the content type for the export format
     */
    public function getContentType(): string;

    /**
     * Get the file extension for the export format
     */
    public function getFileExtension(): string;

    /**
     * Transform a single record according to the export format
     */
    public function transformRecord(array $record, array $fields): array;
}
