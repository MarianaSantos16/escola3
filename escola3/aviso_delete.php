<?php
require_once 'includes/auth_check.php';
if ($_SESSION['tipo'] !== 'admin') { header('Location: dashboard.php'); exit; }
require_once 'includes/conexao.php';

$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    $s = $conn->prepare('DELETE FROM avisos WHERE id = ?');
    $s->bind_param('i', $id);
    $s->execute();
    $s->close();
}
header('Location: avisos.php?del=1');
exit;
