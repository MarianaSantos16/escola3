<?php
require_once 'includes/auth_check.php';
require_once 'includes/conexao.php';

// Perfil de outro usuario (admin vendo aluno/professor)
$ver_id = isset($_GET['id']) ? intval($_GET['id']) : $_SESSION['id'];
$proprio = ($ver_id === (int)$_SESSION['id']);

// Busca dados do usuario
$s = $conn->prepare('SELECT * FROM usuarios WHERE id = ?');
$s->bind_param('i', $ver_id);
$s->execute();
$u = $s->get_result()->fetch_assoc();
$s->close();

if (!$u) { header('Location: dashboard.php'); exit; }

$tipo_u = $u['tipo'];
$erro   = '';
$ok     = '';

// ── SALVAR PERFIL ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $proprio) {
    $nome = trim($_POST['nome'] ?? '');
    $bio  = trim($_POST['bio'] ?? '');
    $nova_senha    = $_POST['nova_senha'] ?? '';
    $conf_senha    = $_POST['conf_senha'] ?? '';
    $senha_atual   = $_POST['senha_atual'] ?? '';

    if (empty($nome)) {
        $erro = 'O nome nao pode estar vazio.';
    } else {
        // Upload de foto
        $foto_path = $u['foto_perfil'];
        if (!empty($_FILES['foto']['name'])) {
            $ext_permitidas = ['jpg','jpeg','png','gif','webp'];
            $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $ext_permitidas)) {
                $erro = 'Formato de imagem invalido. Use JPG, PNG, GIF ou WEBP.';
            } elseif ($_FILES['foto']['size'] > 3 * 1024 * 1024) {
                $erro = 'Imagem muito grande. Maximo 3MB.';
            } else {
                $dir = __DIR__ . '/uploads/avatars/';
                if (!is_dir($dir)) mkdir($dir, 0755, true);
                $filename  = 'avatar_' . $ver_id . '_' . time() . '.' . $ext;
                $full_path = $dir . $filename;
                if (move_uploaded_file($_FILES['foto']['tmp_name'], $full_path)) {
                    // Remove foto antiga
                    if ($u['foto_perfil'] && file_exists(__DIR__ . '/' . $u['foto_perfil'])) {
                        @unlink(__DIR__ . '/' . $u['foto_perfil']);
                    }
                    $foto_path = 'uploads/avatars/' . $filename;
                } else {
                    $erro = 'Erro ao fazer upload da foto.';
                }
            }
        }

        if (empty($erro)) {
            // Troca de senha
            if (!empty($nova_senha)) {
                if (strlen($nova_senha) < 6) {
                    $erro = 'Nova senha deve ter pelo menos 6 caracteres.';
                } elseif ($nova_senha !== $conf_senha) {
                    $erro = 'As senhas nao coincidem.';
                } elseif (!password_verify($senha_atual, $u['senha'])) {
                    $erro = 'Senha atual incorreta.';
                } else {
                    $novo_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
                    $upd = $conn->prepare('UPDATE usuarios SET nome=?, bio=?, foto_perfil=?, senha=? WHERE id=?');
                    $upd->bind_param('ssssi', $nome, $bio, $foto_path, $novo_hash, $ver_id);
                    $upd->execute();
                    $upd->close();
                    $_SESSION['nome'] = $nome;
                    $ok = 'Perfil e senha atualizados!';
                }
            } else {
                $upd = $conn->prepare('UPDATE usuarios SET nome=?, bio=?, foto_perfil=? WHERE id=?');
                $upd->bind_param('sssi', $nome, $bio, $foto_path, $ver_id);
                $upd->execute();
                $upd->close();
                $_SESSION['nome'] = $nome;
                $ok = 'Perfil atualizado com sucesso!';
            }

            // Recarrega dados
            if (empty($erro)) {
                $s2 = $conn->prepare('SELECT * FROM usuarios WHERE id = ?');
                $s2->bind_param('i', $ver_id);
                $s2->execute();
                $u = $s2->get_result()->fetch_assoc();
                $s2->close();
            }
        }
    }
}

// ── ESTATÍSTICAS ──
$stats = [];
if ($tipo_u === 'professor' || $tipo_u === 'admin') {
    $stats['atividades'] = $conn->prepare('SELECT COUNT(*) c FROM atividades WHERE professor_id = ?');
    $stats['atividades']->bind_param('i', $ver_id);
    $stats['atividades']->execute();
    $stats['atividades'] = $stats['atividades']->get_result()->fetch_assoc()['c'];
}
if ($tipo_u === 'admin') {
    $stats['avisos'] = $conn->query("SELECT COUNT(*) c FROM avisos WHERE autor_id = $ver_id")->fetch_assoc()['c'];
}
if ($tipo_u === 'aluno') {
    $stats['feitas']  = $conn->prepare('SELECT COUNT(*) c FROM atividades_feitas WHERE aluno_id = ?');
    $stats['feitas']->bind_param('i', $ver_id);
    $stats['feitas']->execute();
    $stats['feitas']  = $stats['feitas']->get_result()->fetch_assoc()['c'];
    $stats['total']   = $conn->query('SELECT COUNT(*) c FROM atividades')->fetch_assoc()['c'];
}

$ini   = mb_strtoupper(mb_substr($u['nome'], 0, 1));
$titulo    = $proprio ? 'Meu Perfil' : 'Perfil de ' . htmlspecialchars($u['nome']);
$subtitulo = 'Informacoes da conta';
?>
<?php include 'includes/header.php'; ?>

<div style="display:grid;grid-template-columns:320px 1fr;gap:20px;align-items:start">

  <!-- ── CARD ESQUERDO ── -->
  <div>
    <div class="card fu" style="text-align:center">

      <!-- Foto -->
      <div style="position:relative;display:inline-block;margin-bottom:16px">
        <?php if (!empty($u['foto_perfil']) && file_exists(__DIR__ . '/' . $u['foto_perfil'])): ?>
          <img src="<?= htmlspecialchars($u['foto_perfil']) ?>?v=<?= time() ?>"
               style="width:100px;height:100px;border-radius:50%;object-fit:cover;border:3px solid var(--border2);display:block"
               alt="Foto de perfil">
        <?php else: ?>
          <div style="width:100px;height:100px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:38px;font-weight:800;color:#fff;margin:0 auto;
            background:<?= $tipo_u==='admin' ? 'linear-gradient(135deg,#ef4444,#dc2626)' : ($tipo_u==='professor' ? 'linear-gradient(135deg,#8b5cf6,#6d28d9)' : 'linear-gradient(135deg,#10b981,#059669)') ?>">
            <?= $ini ?>
          </div>
        <?php endif; ?>

        <?php if ($proprio): ?>
        <label for="foto_upload" style="
          position:absolute;bottom:2px;right:2px;
          width:28px;height:28px;border-radius:50%;
          background:var(--blue);color:#fff;
          display:flex;align-items:center;justify-content:center;
          cursor:pointer;font-size:13px;
          box-shadow:0 2px 8px rgba(0,0,0,0.4);
          border:2px solid var(--surface)" title="Trocar foto">
          &#128247;
        </label>
        <?php endif; ?>
      </div>

      <div style="font-size:18px;font-weight:800;margin-bottom:4px"><?= htmlspecialchars($u['nome']) ?></div>
      <div style="margin-bottom:10px">
        <span class="badge b-<?= $tipo_u ?>"><?= ucfirst($tipo_u) ?></span>
      </div>
      <div style="font-size:12px;color:var(--text3)">
        Membro desde <?= date('d/m/Y', strtotime($u['criado_em'])) ?>
      </div>

      <?php if (!empty($u['bio'])): ?>
      <div style="margin-top:14px;padding:12px;background:var(--surface2);border-radius:9px;font-size:13px;color:var(--text2);text-align:left;line-height:1.6">
        <?= nl2br(htmlspecialchars($u['bio'])) ?>
      </div>
      <?php endif; ?>

      <!-- Stats -->
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:16px">
        <?php if ($tipo_u === 'aluno'): ?>
          <div style="background:var(--surface2);border-radius:9px;padding:12px;text-align:center">
            <div style="font-size:22px;font-weight:800;color:var(--green)"><?= $stats['feitas'] ?></div>
            <div style="font-size:11px;color:var(--text3)">Feitas</div>
          </div>
          <div style="background:var(--surface2);border-radius:9px;padding:12px;text-align:center">
            <div style="font-size:22px;font-weight:800;color:var(--blue)"><?= $stats['total'] ?></div>
            <div style="font-size:11px;color:var(--text3)">Total</div>
          </div>
        <?php elseif ($tipo_u === 'professor'): ?>
          <div style="background:var(--surface2);border-radius:9px;padding:12px;text-align:center;grid-column:span 2">
            <div style="font-size:22px;font-weight:800;color:var(--purple)"><?= $stats['atividades'] ?></div>
            <div style="font-size:11px;color:var(--text3)">Atividades criadas</div>
          </div>
        <?php elseif ($tipo_u === 'admin'): ?>
          <div style="background:var(--surface2);border-radius:9px;padding:12px;text-align:center">
            <div style="font-size:22px;font-weight:800;color:var(--red)"><?= $stats['atividades'] ?></div>
            <div style="font-size:11px;color:var(--text3)">Atividades</div>
          </div>
          <div style="background:var(--surface2);border-radius:9px;padding:12px;text-align:center">
            <div style="font-size:22px;font-weight:800;color:var(--yellow)"><?= $stats['avisos'] ?></div>
            <div style="font-size:11px;color:var(--text3)">Avisos</div>
          </div>
        <?php endif; ?>
      </div>

    </div><!-- /card -->
  </div>

  <!-- ── CARD DIREITO ── -->
  <div>
    <?php if ($proprio): ?>
    <div class="card fu">
      <div class="card-head">
        <div class="card-title">&#9998; Editar Perfil</div>
      </div>

      <?php if ($erro): ?><div class="alert alert-err">&#9888; <?= htmlspecialchars($erro) ?></div><?php endif; ?>
      <?php if ($ok):   ?><div class="alert alert-ok">&#10003; <?= htmlspecialchars($ok) ?></div><?php endif; ?>

      <form method="POST" enctype="multipart/form-data">
        <!-- Input de foto (oculto, ativado pelo botão de câmera) -->
        <input type="file" id="foto_upload" name="foto" accept="image/*" style="display:none"
               onchange="previewFoto(this)">

        <!-- Preview da foto -->
        <div id="foto_preview" style="display:none;margin-bottom:18px;text-align:center">
          <img id="preview_img" style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:2px solid var(--blue)">
          <div style="font-size:12px;color:var(--text2);margin-top:6px">Nova foto selecionada</div>
        </div>

        <div class="form-group">
          <label class="label">Nome completo</label>
          <input class="input" type="text" name="nome" required value="<?= htmlspecialchars($u['nome']) ?>">
        </div>

        <div class="form-group">
          <label class="label">E-mail</label>
          <input class="input" type="email" value="<?= htmlspecialchars($u['email']) ?>" disabled
                 style="opacity:0.5;cursor:not-allowed">
          <div style="font-size:11px;color:var(--text3);margin-top:5px">O e-mail nao pode ser alterado.</div>
        </div>

        <div class="form-group">
          <label class="label">Bio / Apresentacao</label>
          <textarea class="input" name="bio" rows="3"
                    placeholder="Escreva um pouco sobre voce..."><?= htmlspecialchars($u['bio'] ?? '') ?></textarea>
        </div>

        <div style="border-top:1px solid var(--border);margin:20px 0;padding-top:20px">
          <div style="font-size:13px;font-weight:700;color:var(--text2);margin-bottom:14px">&#128274; Alterar Senha <span style="font-weight:400;color:var(--text3)">(opcional)</span></div>
          <div class="form-row">
            <div class="form-group">
              <label class="label">Senha atual</label>
              <input class="input" type="password" name="senha_atual" placeholder="Digite sua senha atual">
            </div>
            <div class="form-group" style="display:none" id="novas_senhas_col"></div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="label">Nova senha</label>
              <input class="input" type="password" name="nova_senha" placeholder="Minimo 6 caracteres">
            </div>
            <div class="form-group">
              <label class="label">Confirmar nova senha</label>
              <input class="input" type="password" name="conf_senha" placeholder="Repita a nova senha">
            </div>
          </div>
        </div>

        <button type="submit" class="btn btn-primary">&#128190; Salvar alteracoes</button>
      </form>
    </div>

    <?php else: ?>
    <!-- Visualizando perfil de outro usuario (apenas leitura) -->
    <div class="card fu">
      <div class="card-head">
        <div class="card-title">&#128100; Informacoes</div>
        <a href="usuarios.php" class="btn btn-ghost btn-sm">&larr; Voltar</a>
      </div>
      <div style="display:flex;flex-direction:column;gap:14px">
        <div>
          <div style="font-size:11px;text-transform:uppercase;letter-spacing:.8px;color:var(--text3);margin-bottom:4px">Nome</div>
          <div style="font-size:15px;font-weight:600"><?= htmlspecialchars($u['nome']) ?></div>
        </div>
        <div>
          <div style="font-size:11px;text-transform:uppercase;letter-spacing:.8px;color:var(--text3);margin-bottom:4px">E-mail</div>
          <div style="font-size:14px"><?= htmlspecialchars($u['email']) ?></div>
        </div>
        <div>
          <div style="font-size:11px;text-transform:uppercase;letter-spacing:.8px;color:var(--text3);margin-bottom:4px">Tipo</div>
          <span class="badge b-<?= $tipo_u ?>"><?= ucfirst($tipo_u) ?></span>
        </div>
        <div>
          <div style="font-size:11px;text-transform:uppercase;letter-spacing:.8px;color:var(--text3);margin-bottom:4px">Cadastrado em</div>
          <div style="font-size:14px"><?= date('d/m/Y \a\s H:i', strtotime($u['criado_em'])) ?></div>
        </div>
        <?php if (!empty($u['bio'])): ?>
        <div>
          <div style="font-size:11px;text-transform:uppercase;letter-spacing:.8px;color:var(--text3);margin-bottom:4px">Bio</div>
          <div style="font-size:14px;color:var(--text2);line-height:1.6"><?= nl2br(htmlspecialchars($u['bio'])) ?></div>
        </div>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>

  </div>
</div>

<script>
function previewFoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview_img').src = e.target.result;
            document.getElementById('foto_preview').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include 'includes/footer.php'; ?>
