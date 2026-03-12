<?php
$titulo    = 'Atividades Academicas';
$subtitulo = 'Tarefas e prazos por turma';
require_once 'includes/auth_check.php';
require_once 'includes/conexao.php';

$tipo   = $_SESSION['tipo'];
$filtro = trim($_GET['turma'] ?? '');

// Busca atividades
if ($filtro !== '') {
    $s = $conn->prepare(
        'SELECT a.*, u.nome prof FROM atividades a
         LEFT JOIN usuarios u ON a.professor_id = u.id
         WHERE a.turma = ? ORDER BY a.prazo ASC'
    );
    $s->bind_param('s', $filtro);
    $s->execute();
    $atividades = $s->get_result();
    $s->close();
} else {
    $atividades = $conn->query(
        'SELECT a.*, u.nome prof FROM atividades a
         LEFT JOIN usuarios u ON a.professor_id = u.id
         ORDER BY a.prazo ASC'
    );
}

// IDs de atividades feitas pelo aluno logado
$feitas = [];
if ($tipo === 'aluno') {
    $sf = $conn->prepare('SELECT atividade_id FROM atividades_feitas WHERE aluno_id = ?');
    $sf->bind_param('i', $_SESSION['id']);
    $sf->execute();
    $rf = $sf->get_result();
    while ($f = $rf->fetch_assoc()) $feitas[] = $f['atividade_id'];
    $sf->close();
}

$turmas = $conn->query('SELECT DISTINCT turma FROM atividades ORDER BY turma');
?>
<?php include 'includes/header.php'; ?>

<?php if (isset($_GET['ok'])):  ?><div class="alert alert-ok">&#10003; Atividade salva com sucesso!</div><?php endif; ?>
<?php if (isset($_GET['del'])): ?><div class="alert alert-info">&#128465; Atividade excluida.</div><?php endif; ?>

<div class="card fu">
  <div class="card-head">
    <div class="card-title">&#128203; Atividades <span class="badge b-info"><?= $atividades->num_rows ?></span></div>
    <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">

      <?php if ($turmas && $turmas->num_rows > 0): ?>
      <form method="GET" style="display:flex;align-items:center;gap:6px">
        <select name="turma" class="input" style="width:auto;padding:7px 11px;font-size:13px" onchange="this.form.submit()">
          <option value="">Todas as turmas</option>
          <?php $turmas->data_seek(0); while ($t = $turmas->fetch_assoc()): ?>
          <option value="<?= htmlspecialchars($t['turma']) ?>" <?= $filtro===$t['turma']?'selected':'' ?>>
            <?= htmlspecialchars($t['turma']) ?>
          </option>
          <?php endwhile; ?>
        </select>
        <?php if ($filtro): ?><a href="atividades.php" class="btn btn-ghost btn-sm">&#10005; Limpar</a><?php endif; ?>
      </form>
      <?php endif; ?>

      <?php if ($tipo === 'professor' || $tipo === 'admin'): ?>
        <a href="atividade_form.php" class="btn btn-success btn-sm">&#43; Nova Atividade</a>
      <?php endif; ?>
    </div>
  </div>

  <?php if ($atividades->num_rows === 0): ?>
    <div class="empty">
      <span class="empty-ico">&#128237;</span>
      <h3>Nenhuma atividade encontrada</h3>
      <p><?= $filtro ? 'Sem atividades para esta turma.' : 'As atividades aparecerão aqui.' ?></p>
    </div>
  <?php else: ?>
  <div class="tbl-wrap">
    <table>
      <thead>
        <tr>
          <th>Atividade</th>
          <th>Turma</th>
          <th>Prazo</th>
          <th>Status</th>
          <th>Professor</th>
          <th>Acoes</th>
        </tr>
      </thead>
      <tbody>
      <?php
      $atividades->data_seek(0);
      while ($at = $atividades->fetch_assoc()):
        $dias  = (strtotime($at['prazo']) - time()) / 86400;
        $feita = in_array($at['id'], $feitas);

        if ($feita)       { $cls='b-ok';        $lbl='Feito!'; }
        elseif ($dias < 0){ $cls='b-encerrado'; $lbl='Encerrado'; }
        elseif ($dias<=1) { $cls='b-urgente';   $lbl='Hoje!'; }
        elseif ($dias<=3) { $cls='b-urgente';   $lbl='Urgente'; }
        else              { $cls='b-ok';        $lbl='Em aberto'; }
      ?>
        <tr style="<?= $feita ? 'opacity:0.6' : '' ?>">
          <td>
            <div style="font-weight:600;<?= $feita ? 'text-decoration:line-through;color:var(--text2)' : '' ?>">
              <?= htmlspecialchars($at['titulo']) ?>
            </div>
            <div style="font-size:12px;color:var(--text3);margin-top:2px;max-width:280px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
              <?= htmlspecialchars($at['descricao']) ?>
            </div>
          </td>
          <td><span class="badge b-turma"><?= htmlspecialchars($at['turma']) ?></span></td>
          <td>
            <div style="font-size:13px;font-weight:600"><?= date('d/m/Y', strtotime($at['prazo'])) ?></div>
            <div style="font-size:11px;color:var(--text3)"><?= date('H:i', strtotime($at['prazo'])) ?></div>
          </td>
          <td><span class="badge <?= $cls ?>"><?= $lbl ?></span></td>
          <td style="font-size:13px;color:var(--text2)"><?= htmlspecialchars($at['prof'] ?? 'Sistema') ?></td>
          <td>
            <div style="display:flex;gap:6px;flex-wrap:wrap">

              <?php if ($tipo === 'aluno'): ?>
                <?php if ($feita): ?>
                  <a href="atividade_feita.php?id=<?= $at['id'] ?>&acao=desmarcar"
                     class="btn btn-ghost btn-sm" title="Desmarcar como feita">
                     &#8635; Desfazer
                  </a>
                <?php else: ?>
                  <a href="atividade_feita.php?id=<?= $at['id'] ?>&acao=marcar"
                     class="btn btn-success btn-sm" title="Marcar como feita">
                     &#10003; Feito
                  </a>
                <?php endif; ?>
              <?php endif; ?>

              <?php if ($tipo === 'professor' || $tipo === 'admin'): ?>
                <a href="atividade_form.php?id=<?= $at['id'] ?>" class="btn btn-ghost btn-sm">&#9998;</a>
                <a href="atividade_delete.php?id=<?= $at['id'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Excluir esta atividade?')">&#128465;</a>
              <?php endif; ?>

            </div>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
