<?php

return [
    /*
    |--------------------------------------------------------------------------
    | FFmpeg Configuration
    |--------------------------------------------------------------------------
    |
    | Here you can specify the paths to your FFmpeg and FFprobe binaries.
    | These are required for video processing.
    |
    */

    'ffmpeg_path' => env('FFMPEG_PATH', '/usr/bin/ffmpeg'),
    'ffprobe_path' => env('FFPROBE_PATH', '/usr/bin/ffprobe'),

    /*
    |--------------------------------------------------------------------------
    | Video Processing Configuration
    |--------------------------------------------------------------------------
    |
    | Configure default settings for video processing.
    |
    */

    'default_resolution' => [
        'width' => 1920,
        'height' => 1080,
    ],

    'default_framerate' => 30,

    'max_duration' => 300, // Maximum video duration in seconds

    'supported_formats' => [
        'mp4',
        'mov',
        'avi',
        'webm',
    ],

    'supported_codecs' => [
        'video' => [
            'libx264', // H.264
            'libx265', // H.265/HEVC
            'libvpx-vp9', // VP9
        ],
        'audio' => [
            'aac',
            'libmp3lame',
            'libvorbis',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Storage Configuration
    |--------------------------------------------------------------------------
    |
    | Configure storage settings for video files.
    |
    */

    'storage' => [
        'disk' => env('VIDEO_STORAGE_DISK', 'local'),
        'path' => env('VIDEO_STORAGE_PATH', 'videos'),
        'temp_path' => env('VIDEO_TEMP_PATH', 'temp/videos'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Queue Configuration
    |--------------------------------------------------------------------------
    |
    | Configure queue settings for video processing jobs.
    |
    */

    'queue' => [
        'connection' => env('VIDEO_QUEUE_CONNECTION', 'redis'),
        'queue' => env('VIDEO_QUEUE_NAME', 'video-processing'),
        'timeout' => env('VIDEO_QUEUE_TIMEOUT', 3600),
        'tries' => env('VIDEO_QUEUE_TRIES', 3),
    ],
];
