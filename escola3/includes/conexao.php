<?php
$host   = 'localhost';
$dbname = 'escola3';
$user   = 'root';
$pass   = '';

$conn = new mysqli($host, $user, $pass, $dbname);
$conn->set_charset('utf8mb4');

if ($conn->connect_error) {
    die('
    <div style="font-family:sans-serif;max-width:500px;margin:60px auto;padding:28px;background:#fee2e2;border:1px solid #fca5a5;border-radius:12px;color:#991b1b">
        <strong style="font-size:16px">❌ Erro de conexão com o banco</strong><br><br>
        ' . htmlspecialchars($conn->connect_error) . '<br><br>
        <small>Verifique se o MySQL está ativo no XAMPP e se o banco <b>escola_db</b> foi criado via schema.sql</small>
    </div>');
}
