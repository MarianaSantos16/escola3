<?php
$titulo    = 'Mural de Avisos';
$subtitulo = 'Comunicados e informações importantes';
require_once 'includes/auth_check.php';
require_once 'includes/conexao.php';

$avisos = $conn->query(
    'SELECT a.*, u.nome autor_nome FROM avisos a
     LEFT JOIN usuarios u ON a.autor_id = u.id
     ORDER BY a.data_publicacao DESC'
);
?>
<?php include 'includes/header.php'; ?>

<?php if (isset($_GET['ok'])):    ?><div class="alert alert-ok">✅ Aviso publicado com sucesso!</div><?php endif; ?>
<?php if (isset($_GET['edit'])):  ?><div class="alert alert-ok">✅ Aviso atualizado!</div><?php endif; ?>
<?php if (isset($_GET['del'])):   ?><div class="alert alert-info">🗑 Aviso excluído.</div><?php endif; ?>

<div class="card fu">
  <div class="card-head">
    <div class="card-title">📢 Todos os Avisos <span class="badge b-info" style="font-size:11px"><?= $avisos->num_rows ?></span></div>
    <?php if ($_SESSION['tipo'] === 'admin'): ?>
      <a href="aviso_form.php" class="btn btn-primary btn-sm">➕ Novo Aviso</a>
    <?php endif; ?>
  </div>

  <?php if ($avisos->num_rows === 0): ?>
    <div class="empty">
      <span class="empty-ico">📭</span>
      <h3>Nenhum aviso publicado ainda</h3>
      <p>Os avisos aparecerão aqui quando forem publicados.</p>
    </div>
  <?php else: ?>
    <?php while ($av = $avisos->fetch_assoc()): ?>
    <div class="aviso">
      <h3><?= htmlspecialchars($av['titulo']) ?></h3>
      <p><?= nl2br(htmlspecialchars($av['descricao'])) ?></p>
      <div class="aviso-meta">
        <span>📅 <?= date('d/m/Y \à\s H:i', strtotime($av['data_publicacao'])) ?></span>
        <span>✍️ <?= htmlspecialchars($av['autor_nome'] ?? 'Sistema') ?></span>
      </div>
      <?php if ($_SESSION['tipo'] === 'admin'): ?>
      <div class="aviso-actions">
        <a href="aviso_form.php?id=<?= $av['id'] ?>" class="btn btn-ghost btn-sm">✏️ Editar</a>
        <a href="aviso_delete.php?id=<?= $av['id'] ?>" class="btn btn-danger btn-sm"
           onclick="return confirm('Tem certeza que deseja excluir este aviso?')">🗑 Excluir</a>
      </div>
      <?php endif; ?>
    </div>
    <?php endwhile; ?>
  <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
