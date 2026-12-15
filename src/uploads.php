<?php

declare(strict_types=1);

/**
 * File extension for an image, decided from the file's content, not its name.
 * "photo.jpg" that is really a PHP script returns null.
 */
function image_extension(string $path): ?string
{
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($path);

    return ALLOWED_IMAGES[$mime] ?? null;
}

/**
 * Store the uploaded "image" field under a random name.
 *
 * @return string|null stored file name, or null if no file was sent
 * @throws InvalidArgumentException when the file is not acceptable
 */
function store_uploaded_image(?array $file): ?string
{
    if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > MAX_UPLOAD_BYTES) {
        throw new InvalidArgumentException('The image could not be uploaded or is larger than 2 MB.');
    }

    $extension = image_extension($file['tmp_name']);
    if ($extension === null) {
        throw new InvalidArgumentException('Only JPEG, PNG and WebP images are allowed.');
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    $name = bin2hex(random_bytes(16)) . '.' . $extension;
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . '/' . $name)) {
        throw new RuntimeException('Could not save the image.');
    }

    return $name;
}

function delete_image(?string $name): void
{
    if ($name === null || $name === '') {
        return;
    }

    $path = UPLOAD_DIR . '/' . basename($name);   // basename() so "../" can't escape the folder
    if (is_file($path)) {
        unlink($path);
    }
}
