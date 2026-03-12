<?php
require_once 'includes/auth_check.php';
if ($_SESSION['tipo'] !== 'aluno') { header('Location: atividades.php'); exit; }
require_once 'includes/conexao.php';

$id     = intval($_GET['id'] ?? 0);
$acao   = $_GET['acao'] ?? 'marcar'; // marcar ou desmarcar

if ($id > 0) {
    if ($acao === 'marcar') {
        $s = $conn->prepare('INSERT IGNORE INTO atividades_feitas (atividade_id, aluno_id) VALUES (?, ?)');
        $s->bind_param('ii', $id, $_SESSION['id']);
        $s->execute();
        $s->close();
    } else {
        $s = $conn->prepare('DELETE FROM atividades_feitas WHERE atividade_id = ? AND aluno_id = ?');
        $s->bind_param('ii', $id, $_SESSION['id']);
        $s->execute();
        $s->close();
    }
}

header('Location: atividades.php');
exit;
