<?php
$titulo    = 'Dashboard';
$subtitulo = 'Visão geral do sistema';
require_once 'includes/auth_check.php';
require_once 'includes/conexao.php';

$t_avisos     = $conn->query('SELECT COUNT(*) c FROM avisos')->fetch_assoc()['c'];
$t_atividades = $conn->query('SELECT COUNT(*) c FROM atividades')->fetch_assoc()['c'];
$t_usuarios   = $conn->query('SELECT COUNT(*) c FROM usuarios')->fetch_assoc()['c'];
$t_abertas    = $conn->query("SELECT COUNT(*) c FROM atividades WHERE prazo >= NOW()")->fetch_assoc()['c'];

$proximas = $conn->query(
    "SELECT a.titulo, a.prazo, a.turma, u.nome prof
     FROM atividades a LEFT JOIN usuarios u ON a.professor_id = u.id
     WHERE a.prazo >= NOW() ORDER BY a.prazo ASC LIMIT 5"
);
$ult_avisos = $conn->query(
    "SELECT av.titulo, av.data_publicacao, u.nome autor
     FROM avisos av LEFT JOIN usuarios u ON av.autor_id = u.id
     ORDER BY av.data_publicacao DESC LIMIT 4"
);
?>
<?php include 'includes/header.php'; ?>

<div class="welcome fu">
  <h1>
    <?= $tipo==='admin' ? '🛡' : ($tipo==='professor' ? '👨‍🏫' : '🎓') ?>
    Olá, <?= htmlspecialchars(explode(' ', $nome)[0]) ?>!
  </h1>
  <p>Bem-vindo de volta. Aqui está o que está acontecendo hoje.</p>
  <div class="role-pill rp-<?= $tipo ?>">
    <?= $tipo==='admin' ? '🛡 Administrador' : ($tipo==='professor' ? '👨‍🏫 Professor' : '🎓 Aluno') ?>
  </div>
</div>

<div class="stats">
  <a href="avisos.php" class="stat fu fu1">
    <div class="stat-stripe stripe-blue"></div>
    <span class="stat-icon">📢</span>
    <div class="stat-val"><?= $t_avisos ?></div>
    <div class="stat-lbl">Avisos publicados</div>
  </a>
  <a href="atividades.php" class="stat fu fu2">
    <div class="stat-stripe stripe-green"></div>
    <span class="stat-icon">📋</span>
    <div class="stat-val"><?= $t_atividades ?></div>
    <div class="stat-lbl">Atividades no total</div>
  </a>
  <a href="atividades.php" class="stat fu fu3">
    <div class="stat-stripe stripe-yellow"></div>
    <span class="stat-icon">⏰</span>
    <div class="stat-val"><?= $t_abertas ?></div>
    <div class="stat-lbl">Em aberto</div>
  </a>
  <?php if ($tipo === 'admin'): ?>
  <a href="usuarios.php" class="stat fu fu4">
    <div class="stat-stripe stripe-purple"></div>
    <span class="stat-icon">👥</span>
    <div class="stat-val"><?= $t_usuarios ?></div>
    <div class="stat-lbl">Usuários</div>
  </a>
  <?php else: ?>
  <div class="stat fu fu4">
    <div class="stat-stripe stripe-pink"></div>
    <span class="stat-icon">📅</span>
    <div class="stat-val"><?= date('d') ?></div>
    <div class="stat-lbl"><?= date('M/Y') ?></div>
  </div>
  <?php endif; ?>
</div>

<div class="grid2">

  <div class="card fu">
    <div class="card-head">
      <div class="card-title">⏰ Próximas Atividades</div>
      <a href="atividades.php" class="btn btn-ghost btn-sm">Ver todas</a>
    </div>
    <?php if ($proximas->num_rows === 0): ?>
      <div class="empty">
        <span class="empty-ico">📭</span>
        <h3>Nenhuma atividade em aberto</h3>
      </div>
    <?php else: ?>
    <div class="tbl-wrap">
      <table>
        <thead><tr><th>Atividade</th><th>Turma</th><th>Prazo</th></tr></thead>
        <tbody>
        <?php while ($a = $proximas->fetch_assoc()):
          $dias = (strtotime($a['prazo']) - time()) / 86400;
          $cls  = $dias <= 1 ? 'b-urgente' : ($dias <= 3 ? 'b-urgente' : 'b-ok');
          $lbl  = $dias <= 0 ? 'Hoje!' : ($dias <= 3 ? 'Urgente' : 'OK');
        ?>
          <tr>
            <td><strong><?= htmlspecialchars($a['titulo']) ?></strong></td>
            <td><span class="badge b-turma"><?= htmlspecialchars($a['turma']) ?></span></td>
            <td>
              <span class="badge <?= $cls ?>"><?= $lbl ?></span>
              <div style="font-size:11px;color:var(--text3);margin-top:2px"><?= date('d/m H:i', strtotime($a['prazo'])) ?></div>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

  <div class="card fu">
    <div class="card-head">
      <div class="card-title">📢 Últimos Avisos</div>
      <a href="avisos.php" class="btn btn-ghost btn-sm">Ver todos</a>
    </div>
    <?php if ($ult_avisos->num_rows === 0): ?>
      <div class="empty">
        <span class="empty-ico">📭</span>
        <h3>Nenhum aviso publicado</h3>
      </div>
    <?php else: ?>
      <?php while ($av = $ult_avisos->fetch_assoc()): ?>
      <div style="padding:11px 0;border-bottom:1px solid var(--border)">
        <div style="font-size:14px;font-weight:600;margin-bottom:3px"><?= htmlspecialchars($av['titulo']) ?></div>
        <div style="font-size:11.5px;color:var(--text3)">
          <?= htmlspecialchars($av['autor'] ?? 'Sistema') ?> &middot; <?= date('d/m/Y', strtotime($av['data_publicacao'])) ?>
        </div>
      </div>
      <?php endwhile; ?>
      <div style="margin-top:14px">
        <?php if ($tipo === 'admin'): ?>
          <a href="aviso_form.php" class="btn btn-primary btn-sm">➕ Publicar aviso</a>
        <?php elseif ($tipo === 'professor'): ?>
          <a href="atividade_form.php" class="btn btn-success btn-sm">➕ Nova atividade</a>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>

</div>

<?php include 'includes/footer.php'; ?>
