<?php

declare(strict_types=1);

// DataTables server-side processing: paging, sorting and search happen in SQL,
// the browser only ever receives one page.

require __DIR__ . '/../../../src/bootstrap.php';

require_method('POST');
$request = read_json();

$start = max(0, (int) ($request['start'] ?? 0));
$length = min(100, max(1, (int) ($request['length'] ?? 10)));
$search = trim((string) ($request['search']['value'] ?? ''));
$orderBy = SORTABLE_COLUMNS[(int) ($request['order'][0]['column'] ?? -1)] ?? 'id';
$direction = ($request['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';

$page = list_users($start, $length, $search, $orderBy, $direction);

json_response([
    'draw' => (int) ($request['draw'] ?? 0),   // DataTables uses it to drop out-of-order responses
    'recordsTotal' => $page['total'],
    'recordsFiltered' => $page['filtered'],
    'data' => array_map(fn (array $user) => [
        'id' => (int) $user['id'],
        'firstname' => $user['firstname'],
        'lastname' => $user['lastname'],
        'email' => $user['email'],
        'age' => (int) $user['age'],
        'image_url' => $user['image'] ? UPLOAD_URL . '/' . $user['image'] : null,
    ], $page['rows']),
]);
