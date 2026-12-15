<?php
// Return one user as JSON so the edit form can be filled in.
require_once __DIR__ . '/function.php';

$user = find_user((int) ($_POST['user_id'] ?? 0));
if (!$user) {
    json_response(['message' => 'user not found'], 404);
}
json_response([
    'firstname' => $user['firstname'],
    'lastname' => $user['lastname'],
    'email' => $user['email'],
    'age' => (int) $user['age'],
    'image' => $user['image'],
]);
