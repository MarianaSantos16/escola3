<?php if (session_status() === PHP_SESSION_NONE) session_start();
$pg = basename($_SERVER['PHP_SELF']);
?><!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= isset($titulo) ? htmlspecialchars($titulo).' — ' : '' ?>EduSystem</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php if (isset($_SESSION['id'])):
  $tipo = $_SESSION['tipo'];
  $nome = $_SESSION['nome'];
  $ini  = mb_strtoupper(mb_substr($nome, 0, 1));
?>
<div class="shell">
<aside class="sidebar">
  <div class="sb-top">
    <div class="sb-brand">
      <div class="sb-icon">📚</div>
      <div>
        <div class="sb-name">EduSystem</div>
        <div class="sb-sub">Plataforma Escolar</div>
      </div>
    </div>
  </div>

  <nav class="sb-nav">
    <div class="sb-section">Principal</div>

    <a href="dashboard.php" class="sb-link <?= $pg==='dashboard.php'?'active':'' ?>">
      <div class="sb-dot"></div>
      <span class="sb-licon">🏠</span> Dashboard
    </a>
    <a href="perfil.php" class="sb-link <?= $pg==='perfil.php'?'active':'' ?>">
      <div class="sb-dot"></div>
      <span class="sb-licon">👤</span> Meu Perfil
    </a>
    <a href="avisos.php" class="sb-link <?= $pg==='avisos.php'?'active':'' ?>">
      <div class="sb-dot"></div>
      <span class="sb-licon">📢</span> Avisos
    </a>
    <a href="atividades.php" class="sb-link <?= $pg==='atividades.php'?'active':'' ?>">
      <div class="sb-dot"></div>
      <span class="sb-licon">📋</span> Atividades
    </a>

    <?php if ($tipo === 'admin'): ?>
    <div class="sb-section">Administração</div>
    <a href="aviso_form.php" class="sb-link <?= $pg==='aviso_form.php'?'active':'' ?>">
      <div class="sb-dot"></div>
      <span class="sb-licon">➕</span> Novo Aviso
    </a>
    <a href="usuarios.php" class="sb-link <?= $pg==='usuarios.php'?'active':'' ?>">
      <div class="sb-dot"></div>
      <span class="sb-licon">👥</span> Usuários
    </a>
    <?php endif; ?>

    <?php if ($tipo === 'professor' || $tipo === 'admin'): ?>
    <?php if ($tipo === 'professor'): ?>
    <div class="sb-section">Professor</div>
    <?php endif; ?>
    <a href="atividade_form.php" class="sb-link <?= $pg==='atividade_form.php'?'active':'' ?>">
      <div class="sb-dot"></div>
      <span class="sb-licon">➕</span> Nova Atividade
    </a>
    <?php endif; ?>
  </nav>

  <div class="sb-foot">
    <a href="perfil.php" style="text-decoration:none">
    <div class="sb-user">
      <?php
        // Busca foto do usuario
        $foto_sql = $conn->prepare('SELECT foto_perfil FROM usuarios WHERE id = ?');
        $foto_sql->bind_param('i', $_SESSION['id']);
        $foto_sql->execute();
        $foto_row = $foto_sql->get_result()->fetch_assoc();
        $foto_sql->close();
        $foto_path = $foto_row['foto_perfil'] ?? null;
      ?>
      <?php if ($foto_path && file_exists(__DIR__ . '/../' . $foto_path)): ?>
        <img src="<?= htmlspecialchars($foto_path) ?>" style="width:34px;height:34px;border-radius:50%;object-fit:cover;flex-shrink:0" alt="Foto">
      <?php else: ?>
        <div class="sb-avatar av-<?= $tipo ?>"><?= $ini ?></div>
      <?php endif; ?>
      <div style="min-width:0">
        <div class="sb-uname"><?= htmlspecialchars($nome) ?></div>
        <div class="sb-urole"><?= ucfirst($tipo) ?></div>
      </div>
    </div>
    </a>
    <a href="logout.php" class="sb-logout">
      <span>🚪</span> Sair da conta
    </a>
  </div>
</aside>

<div class="main">
  <div class="topbar">
    <div class="topbar-l">
      <div class="topbar-title"><?= isset($titulo) ? htmlspecialchars($titulo) : 'Dashboard' ?></div>
      <div class="topbar-sub"><?= isset($subtitulo) ? htmlspecialchars($subtitulo) : date('d/m/Y') ?></div>
    </div>
    <div class="topbar-r">
      <span class="badge b-<?= $tipo ?>"><?= ucfirst($tipo) ?></span>
    </div>
  </div>
  <div class="content">
<?php else: ?>
<div>
<?php endif; ?>
