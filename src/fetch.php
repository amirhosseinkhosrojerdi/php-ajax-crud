<?php
// Server-side processing endpoint for DataTables: paging, ordering and search run in SQL.
require_once __DIR__ . '/function.php';

$columns = [1 => 'firstname', 2 => 'lastname', 3 => 'email', 4 => 'age'];   // whitelist for ORDER BY
$start = max(0, (int) ($_POST['start'] ?? 0));
$length = min(100, max(1, (int) ($_POST['length'] ?? 10)));
$search = trim($_POST['search']['value'] ?? '');
$orderColumn = $columns[(int) ($_POST['order'][0]['column'] ?? 0)] ?? 'id';
$orderDir = strtolower($_POST['order'][0]['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';

$where = '';
$params = [];
if ($search !== '') {
    $where = 'WHERE firstname LIKE :q1 OR lastname LIKE :q2 OR email LIKE :q3';
    $params = ['q1' => "%$search%", 'q2' => "%$search%", 'q3' => "%$search%"];
}

$total = (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn();
$stmt = db()->prepare("SELECT COUNT(*) FROM users $where");
$stmt->execute($params);
$filtered = (int) $stmt->fetchColumn();

$stmt = db()->prepare("SELECT * FROM users $where ORDER BY $orderColumn $orderDir LIMIT :start, :length");
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v);
}
$stmt->bindValue('start', $start, PDO::PARAM_INT);
$stmt->bindValue('length', $length, PDO::PARAM_INT);
$stmt->execute();

$rows = [];
foreach ($stmt->fetchAll() as $i => $u) {
    $img = $u['image'] !== ''
        ? sprintf('<a href="upload/%1$s" target="_blank"><img src="upload/%1$s" class="img-thumbnail" width="50" alt=""></a>', e($u['image']))
        : '';
    $rows[] = [
        $start + $i + 1, e($u['firstname']), e($u['lastname']), e($u['email']), (int) $u['age'], $img,
        sprintf('<button type="button" data-id="%d" class="btn btn-primary btn-xs update">Update</button>', $u['id']),
        sprintf('<button type="button" data-id="%d" class="btn btn-danger btn-xs delete">Delete</button>', $u['id']),
    ];
}

json_response([
    'draw' => (int) ($_POST['draw'] ?? 0),
    'recordsTotal' => $total,
    'recordsFiltered' => $filtered,
    'data' => $rows,
]);
