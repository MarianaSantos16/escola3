<?php
require_once 'includes/auth_check.php';
if ($_SESSION['tipo'] !== 'admin') { header('Location: dashboard.php'); exit; }
require_once 'includes/conexao.php';

$id = intval($_GET['id'] ?? 0);
if ($id > 0 && $id !== (int)$_SESSION['id']) {
    $s = $conn->prepare('DELETE FROM usuarios WHERE id = ?');
    $s->bind_param('i', $id);
    $s->execute();
    $s->close();
}
header('Location: usuarios.php?del=1');
exit;
