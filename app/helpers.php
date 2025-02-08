<?php

if (!function_exists('format_bytes')) {
    function format_bytes($bytes, $precision = 2)
    {
        if ($bytes === 0) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        return number_format($bytes / (1024 ** $pow), $precision) . ' ' . $units[$pow];
    }
}
