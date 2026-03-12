<?php
require_once 'includes/auth_check.php';
if (!in_array($_SESSION['tipo'], ['professor','admin'])) { header('Location: dashboard.php'); exit; }
require_once 'includes/conexao.php';

$erro     = '';
$at       = ['id'=>'','titulo'=>'','descricao'=>'','prazo'=>'','turma'=>''];
$editando = false;

if (!empty($_GET['id'])) {
    if ($_SESSION['tipo'] === 'admin') {
        $s = $conn->prepare('SELECT * FROM atividades WHERE id = ?');
        $s->bind_param('i', $_GET['id']);
    } else {
        $s = $conn->prepare('SELECT * FROM atividades WHERE id = ? AND professor_id = ?');
        $s->bind_param('ii', $_GET['id'], $_SESSION['id']);
    }
    $s->execute();
    $r = $s->get_result();
    if ($r->num_rows === 1) { $at = $r->fetch_assoc(); $editando = true; }
    $s->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo    = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $prazo     = $_POST['prazo'] ?? '';
    $turma     = trim($_POST['turma'] ?? '');
    $id_edit   = intval($_POST['id_edit'] ?? 0);

    if (empty($titulo) || empty($descricao) || empty($prazo) || empty($turma)) {
        $erro = 'Preencha todos os campos.';
    } else {
        if ($id_edit > 0) {
            $s = $conn->prepare('UPDATE atividades SET titulo=?,descricao=?,prazo=?,turma=? WHERE id=?');
            $s->bind_param('ssssi', $titulo, $descricao, $prazo, $turma, $id_edit);
        } else {
            $s = $conn->prepare('INSERT INTO atividades (titulo,descricao,prazo,turma,professor_id) VALUES (?,?,?,?,?)');
            $s->bind_param('ssssi', $titulo, $descricao, $prazo, $turma, $_SESSION['id']);
        }
        if ($s->execute()) { header('Location: atividades.php?ok=1'); exit; }
        $erro = 'Erro ao salvar. Tente novamente.';
        $s->close();
    }
}

$prazo_fmt = !empty($at['prazo']) ? date('Y-m-d\TH:i', strtotime($at['prazo'])) : '';
$titulo    = $editando ? 'Editar Atividade' : 'Nova Atividade';
$subtitulo = 'Gestao de Atividades';
?>
<?php include 'includes/header.php'; ?>

<div class="card fu" style="max-width:620px">
  <div class="card-head">
    <div class="card-title"><?= $editando ? '&#9998; Editar Atividade' : '&#43; Nova Atividade' ?></div>
    <a href="atividades.php" class="btn btn-ghost btn-sm">&larr; Voltar</a>
  </div>

  <?php if ($erro): ?><div class="alert alert-err">&#9888; <?= htmlspecialchars($erro) ?></div><?php endif; ?>

  <form method="POST">
    <input type="hidden" name="id_edit" value="<?= (int)$at['id'] ?>">
    <div class="form-group">
      <label class="label">Titulo da atividade</label>
      <input class="input" type="text" name="titulo" required
             placeholder="Ex: Trabalho de Biologia - Celulas"
             value="<?= htmlspecialchars($at['titulo']) ?>">
    </div>
    <div class="form-group">
      <label class="label">Descricao</label>
      <textarea class="input" name="descricao" required rows="6"
                placeholder="Descreva o que os alunos devem fazer..."><?= htmlspecialchars($at['descricao']) ?></textarea>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="label">Prazo de entrega</label>
        <input class="input" type="datetime-local" name="prazo" required value="<?= $prazo_fmt ?>">
      </div>
      <div class="form-group">
        <label class="label">Turma</label>
        <input class="input" type="text" name="turma" required
               placeholder="Ex: 9A, 3B, Turma 2"
               value="<?= htmlspecialchars($at['turma']) ?>">
      </div>
    </div>
    <div style="display:flex;gap:10px">
      <button type="submit" class="btn btn-success">
        &#128190; <?= $editando ? 'Salvar alteracoes' : 'Cadastrar atividade' ?>
      </button>
      <a href="atividades.php" class="btn btn-ghost">Cancelar</a>
    </div>
  </form>
</div>

<?php include 'includes/footer.php'; ?>
