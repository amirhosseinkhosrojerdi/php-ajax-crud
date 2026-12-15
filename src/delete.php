<?php
require_once __DIR__ . '/function.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['message' => 'method not allowed'], 405);
}
$user = find_user((int) ($_POST['user_id'] ?? 0));
if (!$user) {
    json_response(['message' => 'user not found'], 404);
}
db()->prepare('DELETE FROM users WHERE id = :id')->execute(['id' => $user['id']]);
delete_image($user['image']);
json_response(['message' => 'User deleted.']);
