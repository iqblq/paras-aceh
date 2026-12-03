<?php

// 1. Copy SQLite database into writable /tmp on Vercel serverless container
$sourceDb = __DIR__ . '/../database/database.sqlite';
$targetDb = '/tmp/database.sqlite';

if (file_exists($sourceDb) && !file_exists($targetDb)) {
    @copy($sourceDb, $targetDb);
}

if (file_exists($targetDb)) {
    putenv('DB_CONNECTION=sqlite');
    putenv("DB_DATABASE={$targetDb}");
    $_ENV['DB_CONNECTION'] = 'sqlite';
    $_ENV['DB_DATABASE'] = $targetDb;
    $_SERVER['DB_CONNECTION'] = 'sqlite';
    $_SERVER['DB_DATABASE'] = $targetDb;
}

// 2. Ensure writable storage & cache directories exist in /tmp
$dirs = [
    '/tmp/storage/app/public',
    '/tmp/storage/app/private',
    '/tmp/storage/app/sintesa',
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
    '/tmp/framework/views',
];
foreach ($dirs as $d) {
    if (!is_dir($d)) {
        @mkdir($d, 0777, true);
    }
}

// 3. Ensure Vercel mode & compiled view path are set
putenv('VERCEL=1');
putenv('VIEW_COMPILED_PATH=/tmp/framework/views');
$_ENV['VERCEL'] = '1';
$_ENV['VIEW_COMPILED_PATH'] = '/tmp/framework/views';
$_SERVER['VERCEL'] = '1';
$_SERVER['VIEW_COMPILED_PATH'] = '/tmp/framework/views';

// 4. Forward to Laravel public entrypoint
require __DIR__ . '/../public/index.php';
