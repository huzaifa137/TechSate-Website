<?php

return [
    'dir' => 'uploads', // inside public/
    'max_mb' => (int) env('MEDIA_MAX_MB', 500),
    // Anything a server or browser could run (php, html, svg, js, exe) stays off this list.
    'types' => [
        'Images' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'avif', 'heic'],
        'Videos' => ['mp4', 'webm', 'mov', 'mkv', 'avi'],
        'Audio' => ['mp3', 'wav', 'm4a', 'ogg', 'aac'],
        'Documents' => ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'odt', 'ods', 'csv', 'txt'],
        'Archives' => ['zip', 'rar', '7z'],
        'Design' => ['psd', 'ai', 'fig'],
    ],
];
