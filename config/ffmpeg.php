<?php

return [
    /*
    |--------------------------------------------------------------------------
    | FFmpeg Path
    |--------------------------------------------------------------------------
    |
    | The path to the FFmpeg binary on your system. This is typically
    | '/usr/bin/ffmpeg' on Linux systems. Use 'which ffmpeg' to find it.
    |
    */
    'ffmpeg_path' => env('FFMPEG_PATH', '/usr/bin/ffmpeg'),

    /*
    |--------------------------------------------------------------------------
    | FFprobe Path
    |--------------------------------------------------------------------------
    |
    | The path to the FFprobe binary on your system. This is typically
    | '/usr/bin/ffprobe' on Linux systems. Use 'which ffprobe' to find it.
    |
    */
    'ffprobe_path' => env('FFPROBE_PATH', '/usr/bin/ffprobe'),

    /*
    |--------------------------------------------------------------------------
    | Temporary Files Directory
    |--------------------------------------------------------------------------
    |
    | A directory where FFmpeg can store temporary files during processing.
    |
    */
    'temporary_files_dir' => storage_path('app/ffmpeg'),

    /*
    |--------------------------------------------------------------------------
    | Threads
    |--------------------------------------------------------------------------
    |
    | Number of threads to use for processing. Set to 0 for auto-detection.
    |
    */
    'threads' => env('FFMPEG_THREADS', 0),

    /*
    |--------------------------------------------------------------------------
    | Timeout
    |--------------------------------------------------------------------------
    |
    | The maximum number of seconds a FFmpeg operation should take before
    | timing out. Set to 0 for no timeout.
    |
    */
    'timeout' => env('FFMPEG_TIMEOUT', 3600),
];
