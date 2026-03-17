<?php
declare(strict_types=1);

require_once __DIR__ . DIRECTORY_SEPARATOR . 'auth.php';

$admin = require_admin();
$error = '';
$ok    = '';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: users.php');
    exit;
}

$user = db_find_by_id($id);
if (!$user) {
    header('Location: users.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $role     = $_POST['role'] ?? 'user';
    $password = $_POST['password'] ?? '';

    if ($name === '' || $email === '') {
        $error = 'Nome e email são obrigatórios.';
    } elseif (!in_array($role, ['admin', 'user'], true)) {
        $error = 'Tipo inválido.';
    } elseif (db_email_taken($email, $id)) {
        $error = 'Email já cadastrado.';
    } else {
        $fields = ['name' => $name, 'email' => $email, 'role' => $role];
        if ($password !== '') {
            $fields['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }
        db_update_user($id, $fields);
        $ok   = 'Usuário atualizado.';
        $user = db_find_by_id($id); // recarrega dados
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= APP_NAME ?> - Editar usuário</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="container">
    <div class="topbar">
      <div>
        <h1>Editar usuário</h1>
        <div class="small">Admin: <?= htmlspecialchars($admin['name']) ?>.</div>
      </div>
      <div class="actions">
        <a class="btn muted" href="users.php">Voltar</a>
        <a class="btn muted" href="logout.php">Sair</a>
      </div>
    </div>

    <div class="card">
      <?php if ($error): ?>
        <div class="flash err"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <?php if ($ok): ?>
        <div class="flash ok"><?= htmlspecialchars($ok) ?></div>
      <?php endif; ?>
      <form method="post">
        <label>Nome</label>
        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
        <label>Tipo</label>
        <select name="role">
          <option value="user"  <?= $user['role'] === 'user'  ? 'selected' : '' ?>>Usuário</option>
          <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
        </select>
        <label>Nova senha (opcional)</label>
        <input type="password" name="password" placeholder="Deixe em branco para manter">
        <div class="actions">
          <button class="btn" type="submit">Salvar</button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
