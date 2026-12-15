<?php

declare(strict_types=1);

const UPLOAD_DIR = __DIR__ . '/../public/uploads';
const UPLOAD_URL = 'uploads';
const MAX_UPLOAD_BYTES = 2 * 1024 * 1024;
const ALLOWED_IMAGES = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
];

// columns DataTables may sort by, column index => SQL column (never taken from the request)
const SORTABLE_COLUMNS = [1 => 'firstname', 2 => 'lastname', 3 => 'email', 4 => 'age'];
