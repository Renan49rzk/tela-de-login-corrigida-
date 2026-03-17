<?php
declare(strict_types=1);

require_once __DIR__ . DIRECTORY_SEPARATOR . 'auth.php';

$admin = require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: users.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);

// Bloqueia exclusão de id inválido ou do próprio admin
if ($id <= 0 || $id === (int) $admin['id']) {
    header('Location: users.php');
    exit;
}

db_delete_user($id);

header('Location: users.php');
exit;
