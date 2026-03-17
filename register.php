<?php
declare(strict_types=1);

require_once __DIR__ . DIRECTORY_SEPARATOR . 'auth.php';

$error = '';
$ok    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        $error = 'Preencha todos os campos.';
    } elseif (strlen($password) < 6) {
        $error = 'Senha deve ter pelo menos 6 caracteres.';
    } elseif (db_find_by_email($email)) {
        $error = 'Email já cadastrado.';
    } else {
        db_insert_user($name, $email, $password, 'user');
        $ok = 'Conta criada. Você já pode entrar.';
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= APP_NAME ?> - Cadastro</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="container">
    <div class="card">
      <h1>Cadastro</h1>
      <p>Crie sua conta de usuário.</p>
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
        <div class="actions">
          <button class="btn" type="submit">Cadastrar</button>
          <a class="btn muted" href="index.php">Voltar</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
