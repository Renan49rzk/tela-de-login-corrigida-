<?php
declare(strict_types=1);

require_once __DIR__ . DIRECTORY_SEPARATOR . 'config.php';

// ──────────────────────────────────────────
// Leitura / escrita do banco JSON
// ──────────────────────────────────────────

function db_read(): array {
    if (!file_exists(DB_PATH)) {
        return ['users' => []];
    }
    $json = file_get_contents(DB_PATH);
    return json_decode($json, true) ?? ['users' => []];
}

function db_write(array $data): void {
    $dir = dirname(DB_PATH);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    file_put_contents(DB_PATH, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// ──────────────────────────────────────────
// Bootstrap — cria admin padrão se não existir
// ──────────────────────────────────────────

function bootstrap_db(): void {
    $data = db_read();

    $hasAdmin = false;
    foreach ($data['users'] as $user) {
        if ($user['role'] === 'admin') {
            $hasAdmin = true;
            break;
        }
    }

    if (!$hasAdmin) {
        $data['users'][] = [
            'id'            => 1,
            'name'          => 'Administrador',
            'email'         => 'admin@example.com',
            'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
            'role'          => 'admin',
            'created_at'    => date('Y-m-d H:i:s'),
        ];
        db_write($data);
    }
}

// ──────────────────────────────────────────
// CRUD de usuários
// ──────────────────────────────────────────

function db_all_users(): array {
    $data = db_read();
    // Retorna em ordem decrescente de id (igual ao ORDER BY id DESC)
    $users = $data['users'];
    usort($users, fn($a, $b) => $b['id'] - $a['id']);
    return $users;
}

function db_find_by_email(string $email): ?array {
    foreach (db_read()['users'] as $user) {
        if ($user['email'] === $email) return $user;
    }
    return null;
}

function db_find_by_id(int $id): ?array {
    foreach (db_read()['users'] as $user) {
        if ((int)$user['id'] === $id) return $user;
    }
    return null;
}

function db_insert_user(string $name, string $email, string $password, string $role = 'user'): bool {
    if (db_find_by_email($email)) return false;

    $data  = db_read();
    $maxId = 0;
    foreach ($data['users'] as $u) {
        if ($u['id'] > $maxId) $maxId = $u['id'];
    }

    $data['users'][] = [
        'id'            => $maxId + 1,
        'name'          => $name,
        'email'         => $email,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'role'          => $role,
        'created_at'    => date('Y-m-d H:i:s'),
    ];

    db_write($data);
    return true;
}

function db_update_user(int $id, array $fields): bool {
    $data  = db_read();
    $found = false;

    foreach ($data['users'] as &$user) {
        if ((int)$user['id'] === $id) {
            foreach ($fields as $key => $value) {
                $user[$key] = $value;
            }
            $found = true;
            break;
        }
    }
    unset($user);

    if ($found) db_write($data);
    return $found;
}

function db_delete_user(int $id): bool {
    $data          = db_read();
    $before        = count($data['users']);
    $data['users'] = array_values(
        array_filter($data['users'], fn($u) => (int)$u['id'] !== $id)
    );

    if (count($data['users']) < $before) {
        db_write($data);
        return true;
    }
    return false;
}

function db_email_taken(string $email, int $excludeId = 0): bool {
    foreach (db_read()['users'] as $user) {
        if ($user['email'] === $email && (int)$user['id'] !== $excludeId) {
            return true;
        }
    }
    return false;
}

// Inicializa ao carregar o arquivo
bootstrap_db();
