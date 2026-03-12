<?php
$titulo    = 'Gerenciar Usuários';
$subtitulo = 'Contas cadastradas no sistema';
require_once 'includes/auth_check.php';
if ($_SESSION['tipo'] !== 'admin') { header('Location: dashboard.php'); exit; }
require_once 'includes/conexao.php';

$filtro = $_GET['tipo'] ?? '';
if (in_array($filtro, ['aluno','professor','admin'])) {
    $s = $conn->prepare('SELECT * FROM usuarios WHERE tipo = ? ORDER BY criado_em DESC');
    $s->bind_param('s', $filtro);
    $s->execute();
    $usuarios = $s->get_result();
    $s->close();
} else {
    $usuarios = $conn->query('SELECT * FROM usuarios ORDER BY criado_em DESC');
}
?>
<?php include 'includes/header.php'; ?>

<?php if (isset($_GET['del'])): ?><div class="alert alert-info">🗑 Usuário excluído.</div><?php endif; ?>

<div class="card fu">
  <div class="card-head">
    <div class="card-title">👥 Usuários <span class="badge b-info"><?= $usuarios->num_rows ?></span></div>
    <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
      <form method="GET" style="display:flex;gap:6px;align-items:center">
        <select name="tipo" class="input" style="width:auto;padding:7px 11px;font-size:13px" onchange="this.form.submit()">
          <option value="">Todos os tipos</option>
          <option value="aluno"     <?= $filtro==='aluno'?'selected':'' ?>>🎓 Alunos</option>
          <option value="professor" <?= $filtro==='professor'?'selected':'' ?>>👨‍🏫 Professores</option>
          <option value="admin"     <?= $filtro==='admin'?'selected':'' ?>>🛡 Admins</option>
        </select>
        <?php if ($filtro): ?><a href="usuarios.php" class="btn btn-ghost btn-sm">✕</a><?php endif; ?>
      </form>
      <a href="cadastro.php" class="btn btn-primary btn-sm">➕ Novo Usuário</a>
    </div>
  </div>

  <?php if ($usuarios->num_rows === 0): ?>
    <div class="empty">
      <span class="empty-ico">👤</span>
      <h3>Nenhum usuário encontrado</h3>
    </div>
  <?php else: ?>
  <div class="tbl-wrap">
    <table>
      <thead>
        <tr><th>Usuário</th><th>E-mail</th><th>Tipo</th><th>Cadastrado em</th><th></th></tr>
      </thead>
      <tbody>
      <?php while ($u = $usuarios->fetch_assoc()):
        $ini = mb_strtoupper(mb_substr($u['nome'], 0, 1));
      ?>
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:10px">
              <div class="sb-avatar av-<?= $u['tipo'] ?>" style="width:32px;height:32px;font-size:13px;font-weight:700;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;flex-shrink:0">
                <?= $ini ?>
              </div>
              <span style="font-weight:600"><?= htmlspecialchars($u['nome']) ?></span>
            </div>
          </td>
          <td style="color:var(--text2);font-size:13px"><?= htmlspecialchars($u['email']) ?></td>
          <td><span class="badge b-<?= $u['tipo'] ?>"><?= ucfirst($u['tipo']) ?></span></td>
          <td style="font-size:12px;color:var(--text3)"><?= date('d/m/Y', strtotime($u['criado_em'])) ?></td>
          <td>
            <?php if ((int)$u['id'] !== (int)$_SESSION['id']): ?>
              <a href="perfil.php?id=<?= $u['id'] ?>" class="btn btn-ghost btn-sm">👤</a>
              <a href="usuario_delete.php?id=<?= $u['id'] ?>" class="btn btn-danger btn-sm"
                 onclick="return confirm('Excluir este usuário?')">🗑</a>
            <?php else: ?>
              <span style="font-size:12px;color:var(--text3)">Você</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
