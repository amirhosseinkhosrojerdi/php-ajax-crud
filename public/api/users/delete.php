<?php

declare(strict_types=1);

require __DIR__ . '/../../../src/bootstrap.php';

require_method('POST');
require_csrf();

$user = find_user((int) (read_json()['id'] ?? 0)) ?? json_response(['message' => 'User not found.'], 404);

delete_user((int) $user['id']);
delete_image($user['image']);

json_response(['message' => 'User deleted.']);
