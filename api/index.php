<?php

/*
 * Pintu masuk Laravel di Vercel (runtime vercel-php).
 * Filesystem Vercel read-only kecuali /tmp, jadi semua file sementara diarahkan ke sana.
 */

$storage = '/tmp/storage';

foreach (['/framework/views', '/framework/cache/data', '/framework/sessions', '/logs'] as $directory) {
    if (! is_dir($storage.$directory)) {
        mkdir($storage.$directory, 0755, true);
    }
}

$paths = [
    'LARAVEL_STORAGE_PATH' => $storage,
    'APP_SERVICES_CACHE' => '/tmp/services.php',
    'APP_PACKAGES_CACHE' => '/tmp/packages.php',
    'APP_CONFIG_CACHE' => '/tmp/config.php',
    'APP_ROUTES_CACHE' => '/tmp/routes.php',
    'APP_EVENTS_CACHE' => '/tmp/events.php',
];

foreach ($paths as $key => $value) {
    $_ENV[$key] = $_SERVER[$key] = $value;
}

// Supaya Laravel tidak menganggap aplikasi berada di bawah folder /api
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = __DIR__.'/../public/index.php';

require __DIR__.'/../public/index.php';
