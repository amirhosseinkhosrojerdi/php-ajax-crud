<?php

declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function require_method(string $method): void
{
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        header("Allow: $method");
        json_response(['message' => 'Method not allowed.'], 405);
    }
}

/**
 * Body of a request sent with fetch(..., {body: JSON.stringify(...)}).
 */
function read_json(): array
{
    $data = json_decode(file_get_contents('php://input') ?: '[]', true);

    if (!is_array($data)) {
        json_response(['message' => 'Request body must be JSON.'], 400);
    }

    return $data;
}

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

/**
 * The page puts the token in a <meta> tag and app.js sends it back in a header.
 * Another site can make the browser send our cookie, but it can't read the token.
 */
function require_csrf(): void
{
    $sent = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

    if (!isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) {
        json_response(['message' => 'Invalid or missing CSRF token. Reload the page.'], 403);
    }
}
