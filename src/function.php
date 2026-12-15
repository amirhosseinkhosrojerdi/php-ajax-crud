<?php
require_once __DIR__ . '/db.php';

const UPLOAD_DIR = __DIR__ . '/upload';
const MAX_UPLOAD_BYTES = 2 * 1024 * 1024;
const ALLOWED_IMAGES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

/**
 * Validate the user form. Returns [clean data, list of errors].
 */
function validate_user(array $input): array
{
    $data = [
        'firstname' => trim($input['firstname'] ?? ''),
        'lastname' => trim($input['lastname'] ?? ''),
        'email' => trim($input['email'] ?? ''),
        'age' => filter_var($input['age'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 120]]),
    ];
    $errors = [];
    foreach (['firstname', 'lastname'] as $field) {
        if ($data[$field] === '' || mb_strlen($data[$field]) > 50) {
            $errors[] = "$field is required (max 50 characters)";
        }
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'email is not valid';
    }
    if ($data['age'] === false) {
        $errors[] = 'age must be a whole number between 1 and 120';
    }
    return [$data, $errors];
}

/**
 * Store an uploaded image. The file type is detected from its content, never from
 * the client's file name, and the stored name is random. Returns '' if no file was sent.
 */
function upload_image(): string
{
    $file = $_FILES['userimage'] ?? null;
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return '';
    }
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > MAX_UPLOAD_BYTES) {
        throw new InvalidArgumentException('image upload failed or file is larger than 2 MB');
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset(ALLOWED_IMAGES[$mime])) {
        throw new InvalidArgumentException('only JPEG, PNG or WebP images are allowed');
    }
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
    $name = bin2hex(random_bytes(16)) . '.' . ALLOWED_IMAGES[$mime];
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . '/' . $name)) {
        throw new RuntimeException('could not store the image');
    }
    return $name;
}

function delete_image(string $name): void
{
    $path = UPLOAD_DIR . '/' . basename($name);   // basename(): no "../" tricks
    if ($name !== '' && is_file($path)) {
        unlink($path);
    }
}

function find_user(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM users WHERE id = :id');
    $stmt->execute(['id' => $id]);
    return $stmt->fetch() ?: null;
}
