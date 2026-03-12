<?php
session_start();
header('Location: ' . (isset($_SESSION['id']) ? 'dashboard.php' : 'login.php'));
exit;
