<?php
declare(strict_types=1);

require_once __DIR__ . DIRECTORY_SEPARATOR . 'auth.php';

$user = require_login();
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= APP_NAME ?> - Painel</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="container">
    <div class="topbar">
      <div>
        <h1>Painel</h1>
        <div class="small">Bem-vindo, <?= htmlspecialchars($user['name']) ?>.</div>
      </div>
      <div class="actions">
        <?php if ($user['role'] === 'admin'): ?>
          <a class="btn" href="users.php">Gerenciar usuários</a>
        <?php endif; ?>
        <a class="btn muted" href="logout.php">Sair</a>
      </div>
    </div>

    <div class="card">
      <h2>Sua conta</h2>
      <p>Este é o acesso do usuário comum. Você só pode ver seus próprios dados.</p>
      <div class="grid">
        <div>
          <strong>Nome</strong>
          <div><?= htmlspecialchars($user['name']) ?></div>
        </div>
        <div>
          <strong>Email</strong>
          <div><?= htmlspecialchars($user['email']) ?></div>
        </div>
        <div>
          <strong>Tipo</strong>
          <div><?= htmlspecialchars($user['role']) ?> <span class="tag">acesso</span></div>
        </div>
        <div>
          <strong>Criado em</strong>
          <div><?= htmlspecialchars($user['created_at']) ?></div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
