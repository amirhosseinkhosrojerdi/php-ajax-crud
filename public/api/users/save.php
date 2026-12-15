<?php

declare(strict_types=1);

// Create a user, or update one when the form contains an id.
// The form is sent as multipart/form-data because it may contain an image.

require __DIR__ . '/../../../src/bootstrap.php';

require_method('POST');
require_csrf();

$id = (int) ($_POST['id'] ?? 0);
$existing = null;

if ($id > 0) {
    $existing = find_user($id) ?? json_response(['message' => 'User not found.'], 404);
}

[$data, $errors] = validate_user($_POST);

if (!isset($errors['email']) && email_taken($data['email'], $id ?: null)) {
    $errors['email'] = 'This e-mail is already registered.';
}

if ($errors) {
    json_response(['message' => 'Please correct the highlighted fields.', 'errors' => $errors], 422);
}

try {
    $newImage = store_uploaded_image($_FILES['image'] ?? null);
} catch (InvalidArgumentException $ex) {
    json_response(['message' => $ex->getMessage(), 'errors' => ['image' => $ex->getMessage()]], 422);
}

if ($existing) {
    update_user($id, $data, $newImage ?? $existing['image']);
    if ($newImage !== null) {
        delete_image($existing['image']);
    }
    json_response(['message' => 'User updated.', 'id' => $id]);
}

$id = create_user($data, $newImage);
json_response(['message' => 'User added.', 'id' => $id], 201);
