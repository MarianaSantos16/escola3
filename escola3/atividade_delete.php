<?php
require_once 'includes/auth_check.php';
require_once 'includes/conexao.php';

$tipo = $_SESSION['tipo'];
$id   = intval($_GET['id'] ?? 0);

if ($id > 0) {
    if ($tipo === 'admin') {
        // Admin pode excluir qualquer atividade
        $s = $conn->prepare('DELETE FROM atividades WHERE id = ?');
        $s->bind_param('i', $id);
        $s->execute();
        $s->close();
    } elseif ($tipo === 'professor') {
        // Professor só exclui as suas
        $s = $conn->prepare('DELETE FROM atividades WHERE id = ? AND professor_id = ?');
        $s->bind_param('ii', $id, $_SESSION['id']);
        $s->execute();
        $s->close();
    }
}

header('Location: atividades.php?del=1');
exit;
