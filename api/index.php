<?php

/**
 * Vercel serverless entry point for Laravel.
 * Forwards all incoming HTTP requests to public/index.php.
 */

// Ensure writable /tmp cache & compiled view directories exist on cold start
foreach ([
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
] as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
}

require __DIR__ . '/../public/index.php';
