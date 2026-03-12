<?php
$host = 'localhost';
$user = 'root';
$pass = '';

$erros  = [];
$etapas = [];

$conn = @new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    $erros[] = 'Nao conectou ao MySQL: ' . $conn->connect_error;
} else {
    $etapas[] = 'Conexao MySQL: OK';

    $conn->query('CREATE DATABASE IF NOT EXISTS escola_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $etapas[] = 'Banco escola_db: OK';
    $conn->select_db('escola_db');

    // Drop e recriar tabelas
    $conn->query('SET FOREIGN_KEY_CHECKS=0');
    $conn->query('DROP TABLE IF EXISTS atividades_feitas');
    $conn->query('DROP TABLE IF EXISTS atividades');
    $conn->query('DROP TABLE IF EXISTS avisos');
    $conn->query('DROP TABLE IF EXISTS usuarios');
    $conn->query('SET FOREIGN_KEY_CHECKS=1');

    $sqls = [
        'usuarios' => "CREATE TABLE usuarios (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL UNIQUE,
            senha VARCHAR(255) NOT NULL,
            tipo ENUM('aluno','professor','admin') NOT NULL DEFAULT 'aluno',
            criado_em DATETIME DEFAULT NOW(),
            foto_perfil VARCHAR(255) DEFAULT NULL,
            bio TEXT DEFAULT NULL
        )",
        'avisos' => "CREATE TABLE avisos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            titulo VARCHAR(200) NOT NULL,
            descricao TEXT NOT NULL,
            data_publicacao DATETIME DEFAULT NOW(),
            autor_id INT,
            FOREIGN KEY (autor_id) REFERENCES usuarios(id) ON DELETE SET NULL
        )",
        'atividades' => "CREATE TABLE atividades (
            id INT AUTO_INCREMENT PRIMARY KEY,
            titulo VARCHAR(200) NOT NULL,
            descricao TEXT NOT NULL,
            prazo DATETIME NOT NULL,
            turma VARCHAR(50) NOT NULL,
            professor_id INT,
            criado_em DATETIME DEFAULT NOW(),
            FOREIGN KEY (professor_id) REFERENCES usuarios(id) ON DELETE SET NULL
        )",
        'atividades_feitas' => "CREATE TABLE atividades_feitas (
            id INT AUTO_INCREMENT PRIMARY KEY,
            atividade_id INT NOT NULL,
            aluno_id INT NOT NULL,
            feito_em DATETIME DEFAULT NOW(),
            UNIQUE KEY unico (atividade_id, aluno_id),
            FOREIGN KEY (atividade_id) REFERENCES atividades(id) ON DELETE CASCADE,
            FOREIGN KEY (aluno_id) REFERENCES usuarios(id) ON DELETE CASCADE
        )",
    ];

    foreach ($sqls as $nome => $sql) {
        if ($conn->query($sql)) $etapas[] = "Tabela $nome: OK";
        else $erros[] = "Erro tabela $nome: " . $conn->error;
    }

    // Usuarios
    $hash = password_hash('123456', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO usuarios (nome, email, senha, tipo) VALUES
        ('Administrador',   'admin@escola.com',     '$hash', 'admin'),
        ('Prof. Carlos',    'professor@escola.com',  '$hash', 'professor'),
        ('Aluno Teste',     'aluno@escola.com',      '$hash', 'aluno')
    ");
    $etapas[] = 'Usuarios criados: OK';

    // Pega IDs
    $admin_id = $conn->query("SELECT id FROM usuarios WHERE email='admin@escola.com'")->fetch_assoc()['id'];
    $prof_id  = $conn->query("SELECT id FROM usuarios WHERE email='professor@escola.com'")->fetch_assoc()['id'];

    // Avisos de exemplo
    $conn->query("INSERT INTO avisos (titulo, descricao, data_publicacao, autor_id) VALUES
        ('Bem-vindos ao novo semestre!',
         'Prezados alunos e professores, sejam bem-vindos ao segundo semestre letivo. As aulas iniciam nesta segunda-feira. Qualquer duvida entre em contato com a coordenacao.',
         NOW(), $admin_id),
        ('Reuniao de pais e mestres - 20/07',
         'Informamos que a reuniao de pais e mestres sera realizada no dia 20 de julho as 19h no auditorio principal. A presenca e muito importante para acompanhar o desempenho dos alunos.',
         DATE_SUB(NOW(), INTERVAL 2 DAY), $admin_id),
        ('Recesso escolar - Julho',
         'A escola estara em recesso nos dias 08 a 12 de julho. As aulas retornam normalmente na segunda-feira dia 15. Boas ferias a todos!',
         DATE_SUB(NOW(), INTERVAL 5 DAY), $admin_id)
    ");
    $etapas[] = 'Avisos de exemplo: OK';

    // Atividades de exemplo
    $conn->query("INSERT INTO atividades (titulo, descricao, prazo, turma, professor_id) VALUES
        ('Trabalho de Historia - Segunda Guerra Mundial',
         'Escrever uma redacao de no minimo 3 paginas sobre as causas e consequencias da Segunda Guerra Mundial. Citar pelo menos 3 fontes bibliograficas.',
         DATE_ADD(NOW(), INTERVAL 7 DAY), '9A', $prof_id),
        ('Lista de Exercicios - Matematica Capitulo 5',
         'Resolver os exercicios 1 ao 20 do capitulo 5 do livro didatico. Mostrar todos os calculos. Exercicios sem resolucao nao serao aceitos.',
         DATE_ADD(NOW(), INTERVAL 3 DAY), '9A', $prof_id),
        ('Projeto de Ciencias - Meio Ambiente',
         'Criar um cartaz ou apresentacao sobre um tema ambiental a escolha do aluno. O trabalho pode ser feito em dupla. Apresentacao em sala no dia da entrega.',
         DATE_ADD(NOW(), INTERVAL 14 DAY), '8B', $prof_id),
        ('Prova de Portugues - Interpretacao de Texto',
         'Revisao dos capitulos 3, 4 e 5. A prova tera questoes de multipla escolha e dissertativas. Permitido dicionario.',
         DATE_ADD(NOW(), INTERVAL 1 DAY), '9A', $prof_id),
        ('Atividade de Ingles - Reading Comprehension',
         'Ler o texto fornecido em sala e responder as 10 questoes de interpretacao em ingles. Minimo de 5 linhas por resposta dissertativa.',
         DATE_ADD(NOW(), INTERVAL 10 DAY), '8B', $prof_id)
    ");
    $etapas[] = 'Atividades de exemplo: OK';

    $conn->close();
}

$ok = empty($erros);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Instalador - EduSystem</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="auth-wrap">
  <div class="auth-grid"></div>
  <div class="auth-card" style="max-width:500px">
    <div class="auth-logo">
      <div class="auth-logo-icon"><?= $ok ? '✅' : '❌' ?></div>
      <h1><?= $ok ? 'Instalacao concluida!' : 'Erro na instalacao' ?></h1>
      <p><?= $ok ? 'Sistema pronto para usar' : 'Veja os erros abaixo' ?></p>
    </div>

    <?php foreach ($etapas as $e): ?>
      <div class="alert alert-ok" style="padding:8px 13px;margin-bottom:6px;font-size:13px">✅ <?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>
    <?php foreach ($erros as $e): ?>
      <div class="alert alert-err" style="margin-bottom:6px;font-size:13px">❌ <?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>

    <?php if ($ok): ?>
      <div class="alert alert-warn" style="margin-top:14px;font-size:13px">
        <strong>Login de teste:</strong><br>
        Admin: admin@escola.com / 123456<br>
        Professor: professor@escola.com / 123456<br>
        Aluno: aluno@escola.com / 123456
      </div>
      <a href="login.php" class="btn btn-primary" style="width:100%;justify-content:center;padding:13px;margin-top:14px;font-size:15px">
        Ir para o Login &rarr;
      </a>
    <?php else: ?>
      <div class="alert alert-info" style="margin-top:14px;font-size:13px">
        Verifique se o MySQL esta ativo no XAMPP e tente novamente.
      </div>
      <a href="instalar.php" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;margin-top:10px">Tentar novamente</a>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
