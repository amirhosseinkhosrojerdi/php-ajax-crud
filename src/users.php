<?php

declare(strict_types=1);

// All SQL for the users table.

function find_user(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM users WHERE id = :id');
    $stmt->execute(['id' => $id]);

    return $stmt->fetch() ?: null;
}

function email_taken(string $email, ?int $exceptId = null): bool
{
    $stmt = db()->prepare('SELECT 1 FROM users WHERE email = :email AND id <> :id');
    $stmt->execute(['email' => $email, 'id' => $exceptId ?? 0]);

    return (bool) $stmt->fetchColumn();
}

function create_user(array $data, ?string $image): int
{
    $stmt = db()->prepare(
        'INSERT INTO users (firstname, lastname, email, age, image)
         VALUES (:firstname, :lastname, :email, :age, :image)'
    );
    $stmt->execute($data + ['image' => $image]);

    return (int) db()->lastInsertId();
}

function update_user(int $id, array $data, ?string $image): void
{
    $stmt = db()->prepare(
        'UPDATE users
         SET firstname = :firstname, lastname = :lastname, email = :email, age = :age, image = :image
         WHERE id = :id'
    );
    $stmt->execute($data + ['image' => $image, 'id' => $id]);
}

function delete_user(int $id): void
{
    db()->prepare('DELETE FROM users WHERE id = :id')->execute(['id' => $id]);
}

/**
 * One page of users for DataTables' server-side mode.
 *
 * @return array{total: int, filtered: int, rows: list<array>}
 */
function list_users(int $start, int $length, string $search, string $orderBy, string $direction): array
{
    $where = '';
    $params = [];

    if ($search !== '') {
        // one placeholder per use: with real prepared statements a name can't be repeated
        $where = 'WHERE firstname LIKE :q1 OR lastname LIKE :q2 OR email LIKE :q3';
        $like = '%' . addcslashes($search, '%_\\') . '%';
        $params = ['q1' => $like, 'q2' => $like, 'q3' => $like];
    }

    $total = (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn();

    $stmt = db()->prepare("SELECT COUNT(*) FROM users $where");
    $stmt->execute($params);
    $filtered = (int) $stmt->fetchColumn();

    // $orderBy and $direction come from a whitelist, so they can go into the SQL directly
    $stmt = db()->prepare("SELECT * FROM users $where ORDER BY $orderBy $direction, id LIMIT :start, :length");
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->bindValue('start', $start, PDO::PARAM_INT);
    $stmt->bindValue('length', $length, PDO::PARAM_INT);
    $stmt->execute();

    return ['total' => $total, 'filtered' => $filtered, 'rows' => $stmt->fetchAll()];
}
