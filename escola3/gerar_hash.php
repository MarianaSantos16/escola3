<?php
/**
 * EXECUTE ESTE ARQUIVO UMA VEZ PARA CRIAR OS USUÁRIOS DE TESTE
 * Acesse: localhost/escola/gerar_hash.php
 * APAGUE depois de usar!
 */
require_once 'includes/conexao.php';

$senha = '123456';
$hash  = password_hash($senha, PASSWORD_DEFAULT);

// Remove usuários antigos e insere com hash correto do SEU servidor
$conn->query('DELETE FROM usuarios');
$ok = $conn->query("
    INSERT INTO usuarios (nome, email, senha, tipo) VALUES
    ('Administrador',    'admin@escola.com',      '$hash', 'admin'),
    ('Professor Teste',  'professor@escola.com',   '$hash', 'professor'),
    ('Aluno Teste',      'aluno@escola.com',       '$hash', 'aluno')
");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Setup — EduSystem</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="auth-wrap">
  <div class="auth-grid"></div>
  <div class="auth-card">
    <div class="auth-logo">
      <div class="auth-logo-icon"><?= $ok ? '✅' : '❌' ?></div>
      <h1><?= $ok ? 'Pronto!' : 'Erro' ?></h1>
      <p><?= $ok ? 'Usuários criados com sucesso' : 'Erro ao criar usuários' ?></p>
    </div>

    <?php if ($ok): ?>
    <div class="alert alert-ok">
      ✅ 3 usuários criados. Senha de todos: <strong>123456</strong>
    </div>
    <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:20px;font-size:13px;color:var(--text2)">
      <div>🛡 <strong>admin@escola.com</strong> — Administrador</div>
      <div>👨‍🏫 <strong>professor@escola.com</strong> — Professor</div>
      <div>🎓 <strong>aluno@escola.com</strong> — Aluno</div>
    </div>
    <a href="login.php" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px">
      Ir para o Login →
    </a>
    <div class="alert alert-warn" style="margin-top:16px">
      ⚠️ <strong>Apague o arquivo gerar_hash.php</strong> após usar!
    </div>
    <?php else: ?>
    <div class="alert alert-err">
      ❌ Verifique se o banco <strong>escola_db</strong> foi criado e se o MySQL está ativo.
    </div>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
