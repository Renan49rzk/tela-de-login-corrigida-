<?php
declare(strict_types=1);

require_once __DIR__ . DIRECTORY_SEPARATOR . 'auth.php';

$admin = require_admin();
$error = '';
$ok    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? 'user';

    if ($name === '' || $email === '' || $password === '') {
        $error = 'Preencha todos os campos.';
    } elseif (!in_array($role, ['admin', 'user'], true)) {
        $error = 'Tipo inválido.';
    } elseif (db_find_by_email($email)) {
        $error = 'Email já cadastrado.';
    } else {
        db_insert_user($name, $email, $password, $role);
        $ok = 'Usuário criado.';
    }
}

$users = db_all_users();
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= APP_NAME ?> - Usuários</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="container">
    <div class="topbar">
      <div>
        <h1>Usuários</h1>
        <div class="small">Admin: <?= htmlspecialchars($admin['name']) ?>.</div>
      </div>
      <div class="actions">
        <a class="btn muted" href="dashboard.php">Voltar</a>
        <a class="btn muted" href="logout.php">Sair</a>
      </div>
    </div>

    <div class="grid">
      <div class="card">
        <h2>Criar usuário</h2>
        <?php if ($error): ?>
          <div class="flash err"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($ok): ?>
          <div class="flash ok"><?= htmlspecialchars($ok) ?></div>
        <?php endif; ?>
        <form method="post">
          <label>Nome</label>
          <input type="text" name="name" required>
          <label>Email</label>
          <input type="email" name="email" required>
          <label>Senha</label>
          <input type="password" name="password" required>
          <label>Tipo</label>
          <select name="role">
            <option value="user">Usuário</option>
            <option value="admin">Admin</option>
          </select>
          <div class="actions">
            <button class="btn" type="submit">Criar</button>
          </div>
        </form>
      </div>

      <div class="card">
        <h2>Lista</h2>
        <table class="table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nome</th>
              <th>Email</th>
              <th>Tipo</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($users as $u): ?>
              <tr>
                <td><?= (int) $u['id'] ?></td>
                <td><?= htmlspecialchars($u['name']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['role']) ?></td>
                <td>
                  <a class="btn secondary" href="user_edit.php?id=<?= (int) $u['id'] ?>">Editar</a>
                  <?php if ((int) $u['id'] !== (int) $admin['id']): ?>
                    <form method="post" action="user_delete.php" style="display:inline">
                      <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                      <button class="btn danger" type="submit">Excluir</button>
                    </form>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <p class="small">Admin não pode se excluir.</p>
      </div>
    </div>
  </div>
</body>
</html>
