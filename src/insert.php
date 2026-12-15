<?php
// Create (operation=Add) or update (operation=Edit) a user.
require_once __DIR__ . '/function.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['message' => 'method not allowed'], 405);
}

[$data, $errors] = validate_user($_POST);
if ($errors) {
    json_response(['message' => implode('; ', $errors)], 422);
}

try {
    $image = upload_image();
    if (($_POST['operation'] ?? '') === 'Edit') {
        $id = (int) ($_POST['user_id'] ?? 0);
        $user = find_user($id) ?? json_response(['message' => 'user not found'], 404);
        if ($image !== '') {
            delete_image($user['image']);
        } else {
            $image = $user['image'];
        }
        $stmt = db()->prepare('UPDATE users SET firstname = :firstname, lastname = :lastname,
                               email = :email, age = :age, image = :image WHERE id = :id');
        $stmt->execute($data + ['image' => $image, 'id' => $id]);
        json_response(['message' => 'User updated.']);
    }
    $stmt = db()->prepare('INSERT INTO users (firstname, lastname, email, age, image)
                           VALUES (:firstname, :lastname, :email, :age, :image)');
    $stmt->execute($data + ['image' => $image]);
    json_response(['message' => 'User added.'], 201);
} catch (InvalidArgumentException $ex) {
    json_response(['message' => $ex->getMessage()], 422);
} catch (PDOException $ex) {
    $duplicate = $ex->errorInfo[1] ?? null;
    json_response(['message' => $duplicate === 1062 ? 'this email is already registered' : 'database error'],
        $duplicate === 1062 ? 409 : 500);
}
