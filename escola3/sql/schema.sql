CREATE DATABASE IF NOT EXISTS escola_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE escola_db;

DROP TABLE IF EXISTS atividades_feitas;
DROP TABLE IF EXISTS atividades;
DROP TABLE IF EXISTS avisos;
DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('aluno','professor','admin') NOT NULL DEFAULT 'aluno',
    criado_em DATETIME DEFAULT NOW(),
    foto_perfil VARCHAR(255) DEFAULT NULL,
    bio TEXT DEFAULT NULL
);

CREATE TABLE avisos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    descricao TEXT NOT NULL,
    data_publicacao DATETIME DEFAULT NOW(),
    autor_id INT,
    FOREIGN KEY (autor_id) REFERENCES usuarios(id) ON DELETE SET NULL
);

CREATE TABLE atividades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    descricao TEXT NOT NULL,
    prazo DATETIME NOT NULL,
    turma VARCHAR(50) NOT NULL,
    professor_id INT,
    criado_em DATETIME DEFAULT NOW(),
    FOREIGN KEY (professor_id) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Tabela para marcar atividades como feitas (por aluno)
CREATE TABLE atividades_feitas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    atividade_id INT NOT NULL,
    aluno_id INT NOT NULL,
    feito_em DATETIME DEFAULT NOW(),
    UNIQUE KEY unico (atividade_id, aluno_id),
    FOREIGN KEY (atividade_id) REFERENCES atividades(id) ON DELETE CASCADE,
    FOREIGN KEY (aluno_id) REFERENCES usuarios(id) ON DELETE CASCADE
);
