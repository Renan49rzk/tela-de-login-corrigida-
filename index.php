<?php
declare(strict_types=1);

require_once __DIR__ . DIRECTORY_SEPARATOR . 'auth.php';

// Redireciona se já estiver logado
if (current_user()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Preencha email e senha.';
    } else {
        $user = db_find_by_email($email);

        if ($user && password_verify($password, $user['password_hash'])) {
            login_user($user);
            header('Location: dashboard.php');
            exit;
        }
        $error = 'Credenciais inválidas.';
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= APP_NAME ?> - Login</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="container">
    <div class="card">
      <h1>Login</h1>
      <p>Entre com sua conta. Admin padrão: admin@example.com / admin123.</p>
      <?php if ($error): ?>
        <div class="flash err"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <form method="post">
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Senha</label>
        <input type="password" name="password" required>
        <div class="actions">
          <button class="btn" type="submit">Entrar</button>
          <a class="btn secondary" href="register.php">Criar conta</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
