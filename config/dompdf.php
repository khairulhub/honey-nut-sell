<?php

return [

    'options' => [
        'enable_php' => false,
        'enable_remote' => false,
        'allowed_protocols' => ['file://', 'http://', 'https://'],
        'allowed_hosts' => [],
        'log_output_file' => null,
        'font_dir' => storage_path('fonts'),
        'font_cache' => storage_path('fonts'),
        'temp_dir' => sys_get_temp_dir(),
        'chroot' => realpath(base_path()),
        'version' => '3.0',
        'log_level' => 'debug',
    ],

    'paper' => [
        'default_paper_size' => 'a4',
    ],

    'pdf' => [
        'default_options' => [
            'defaultFont' => 'sans-serif',
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'isFontSubsettingEnabled' => false,
            'isPhpEnabled' => false,
        ],
    ],

];
