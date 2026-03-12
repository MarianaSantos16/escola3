<?php
require_once 'includes/auth_check.php';
if ($_SESSION['tipo'] !== 'admin') { header('Location: dashboard.php'); exit; }
require_once 'includes/conexao.php';

$erro     = '';
$av       = ['id' => '', 'titulo' => '', 'descricao' => ''];
$editando = false;

if (!empty($_GET['id'])) {
    $s = $conn->prepare('SELECT * FROM avisos WHERE id = ?');
    $s->bind_param('i', $_GET['id']);
    $s->execute();
    $r = $s->get_result();
    if ($r->num_rows === 1) { $av = $r->fetch_assoc(); $editando = true; }
    $s->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo    = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $id_edit   = intval($_POST['id_edit'] ?? 0);

    if (empty($titulo) || empty($descricao)) {
        $erro = 'Preencha todos os campos.';
    } else {
        if ($id_edit > 0) {
            $s = $conn->prepare('UPDATE avisos SET titulo = ?, descricao = ? WHERE id = ?');
            $s->bind_param('ssi', $titulo, $descricao, $id_edit);
            $redir = 'avisos.php?edit=1';
        } else {
            $s = $conn->prepare('INSERT INTO avisos (titulo, descricao, autor_id) VALUES (?, ?, ?)');
            $s->bind_param('ssi', $titulo, $descricao, $_SESSION['id']);
            $redir = 'avisos.php?ok=1';
        }
        if ($s->execute()) { header('Location: ' . $redir); exit; }
        $erro = 'Erro ao salvar. Tente novamente.';
        $s->close();
    }
}

$titulo_pg = $editando ? 'Editar Aviso' : 'Novo Aviso';
$subtitulo = 'Mural de Avisos';
?>
<?php include 'includes/header.php'; ?>

<div class="card fu" style="max-width:620px">
  <div class="card-head">
    <div class="card-title"><?= $editando ? '✏️ Editar Aviso' : '➕ Publicar Aviso' ?></div>
    <a href="avisos.php" class="btn btn-ghost btn-sm">← Voltar</a>
  </div>

  <?php if ($erro): ?><div class="alert alert-err">⚠️ <?= htmlspecialchars($erro) ?></div><?php endif; ?>

  <form method="POST">
    <input type="hidden" name="id_edit" value="<?= (int)$av['id'] ?>">

    <div class="form-group">
      <label class="label">Título do aviso</label>
      <input class="input" type="text" name="titulo" required
             placeholder="Ex: Reunião de pais — 15 de junho"
             value="<?= htmlspecialchars($av['titulo']) ?>">
    </div>
    <div class="form-group">
      <label class="label">Conteúdo</label>
      <textarea class="input" name="descricao" required rows="8"
                placeholder="Escreva o conteúdo completo do aviso..."><?= htmlspecialchars($av['descricao']) ?></textarea>
    </div>
    <div style="display:flex;gap:10px">
      <button type="submit" class="btn btn-primary">
        💾 <?= $editando ? 'Salvar alterações' : 'Publicar aviso' ?>
      </button>
      <a href="avisos.php" class="btn btn-ghost">Cancelar</a>
    </div>
  </form>
</div>

<?php include 'includes/footer.php'; ?>
