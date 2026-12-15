<?php

declare(strict_types=1);

// One user, to fill in the edit form.

require __DIR__ . '/../../../src/bootstrap.php';

require_method('GET');

$user = find_user((int) ($_GET['id'] ?? 0)) ?? json_response(['message' => 'User not found.'], 404);

json_response([
    'id' => (int) $user['id'],
    'firstname' => $user['firstname'],
    'lastname' => $user['lastname'],
    'email' => $user['email'],
    'age' => (int) $user['age'],
    'image_url' => $user['image'] ? UPLOAD_URL . '/' . $user['image'] : null,
]);
