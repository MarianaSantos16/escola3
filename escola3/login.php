<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (isset($_SESSION['id'])) { header('Location: dashboard.php'); exit; }
require_once 'includes/conexao.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (empty($email) || empty($senha)) {
        $erro = 'Preencha e-mail e senha.';
    } else {
        $stmt = $conn->prepare('SELECT id, nome, senha, tipo FROM usuarios WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $usuario = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            $_SESSION['id']   = $usuario['id'];
            $_SESSION['nome'] = $usuario['nome'];
            $_SESSION['tipo'] = $usuario['tipo'];
            header('Location: dashboard.php');
            exit;
        }
        $erro = 'E-mail ou senha incorretos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login - EduSystem</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="auth-wrap">
  <div class="auth-grid"></div>
  <div class="auth-card">
    <div class="auth-logo">
      <div class="auth-logo-icon">&#x1F4DA;</div>
      <h1>Bem-vindo!</h1>
      <p>Acesse o EduSystem com sua conta</p>
    </div>

    <?php if ($erro): ?>
      <div class="alert alert-err">&#9888; <?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
      <div class="form-group">
        <label class="label">E-mail</label>
        <input class="input" type="email" name="email" placeholder="seu@email.com" required
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="label">Senha</label>
        <input class="input" type="password" name="senha" placeholder="........" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;font-size:14px">
        Entrar no sistema
      </button>
    </form>

    <div class="auth-foot">
      Nao tem conta? <a href="cadastro.php">Cadastre-se</a>
    </div>

    <div class="demo-box">
    </div>
  </div>
</div>
</body>
</html>
