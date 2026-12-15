<?php

declare(strict_types=1);

// Every page and endpoint starts by including this file.

require __DIR__ . '/config.php';
require __DIR__ . '/db.php';
require __DIR__ . '/http.php';
require __DIR__ . '/validation.php';
require __DIR__ . '/uploads.php';
require __DIR__ . '/users.php';

// Anything unexpected: log it, and give the browser a short JSON error instead of a stack trace.
set_exception_handler(function (Throwable $ex): void {
    error_log((string) $ex);
    json_response(['message' => 'Something went wrong on the server.'], 500);
});

if (session_status() === PHP_SESSION_NONE && PHP_SAPI !== 'cli') {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Strict',
    ]);
}
