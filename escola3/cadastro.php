<?php
session_start();
if (isset($_SESSION['id'])) { header('Location: dashboard.php'); exit; }
require_once 'includes/conexao.php';

$erro = $ok = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome  = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $conf  = $_POST['confirmar'] ?? '';
    $tipo  = $_POST['tipo'] ?? 'aluno';

    if (empty($nome) || empty($email) || empty($senha) || empty($conf)) {
        $erro = 'Preencha todos os campos.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'E-mail inválido.';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha precisa ter pelo menos 6 caracteres.';
    } elseif ($senha !== $conf) {
        $erro = 'As senhas não coincidem.';
    } elseif (!in_array($tipo, ['aluno','professor','admin'])) {
        $erro = 'Tipo de usuário inválido.';
    } else {
        $chk = $conn->prepare('SELECT id FROM usuarios WHERE email = ?');
        $chk->bind_param('s', $email);
        $chk->execute();
        $chk->store_result();
        if ($chk->num_rows > 0) {
            $erro = 'Este e-mail já está cadastrado.';
        } else {
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $ins  = $conn->prepare('INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?,?,?,?)');
            $ins->bind_param('ssss', $nome, $email, $hash, $tipo);
            if ($ins->execute()) {
                $ok = 'Conta criada com sucesso!';
            } else {
                $erro = 'Erro ao cadastrar. Tente novamente.';
            }
            $ins->close();
        }
        $chk->close();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Cadastro — EduSystem</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="auth-wrap">
  <div class="auth-grid"></div>
  <div class="auth-card">
    <div class="auth-logo">
      <div class="auth-logo-icon">✏️</div>
      <h1>Criar conta</h1>
      <p>Preencha os dados para se cadastrar</p>
    </div>

    <?php if ($erro): ?>
      <div class="alert alert-err">⚠️ <?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>
    <?php if ($ok): ?>
      <div class="alert alert-ok">✅ <?= htmlspecialchars($ok) ?> <a href="login.php" style="color:inherit;font-weight:700;margin-left:4px">Fazer login →</a></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label class="label">Nome completo</label>
        <input class="input" type="text" name="nome" placeholder="Seu nome completo" required
               value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="label">E-mail</label>
        <input class="input" type="email" name="email" placeholder="seu@email.com" required
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="label">Tipo de usuário</label>
        <select class="input" name="tipo">
          <option value="aluno"     <?= (($_POST['tipo']??'')==='aluno')    ?'selected':'' ?>>🎓 Aluno</option>
          <option value="professor" <?= (($_POST['tipo']??'')==='professor')?'selected':'' ?>>👨‍🏫 Professor</option>
          <option value="admin"     <?= (($_POST['tipo']??'')==='admin')    ?'selected':'' ?>>🛡 Administrador</option>
        </select>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="label">Senha</label>
          <input class="input" type="password" name="senha" placeholder="Mín. 6 caracteres" required>
        </div>
        <div class="form-group">
          <label class="label">Confirmar senha</label>
          <input class="input" type="password" name="confirmar" placeholder="Repita a senha" required>
        </div>
      </div>
      <button type="submit" class="btn btn-success" style="width:100%;justify-content:center;padding:12px;font-size:14px">
        ✅ Criar conta
      </button>
    </form>

    <div class="auth-foot">
      Já tem conta? <a href="login.php">Fazer login</a>
    </div>
  </div>
</div>
</body>
</html>
