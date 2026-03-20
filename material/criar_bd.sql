CREATE DATABASE bvf;

USE bvf;

CREATE TABLE utilizadores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    password VARCHAR(100),
    tipo ENUM('admin','operacional')
);

INSERT INTO utilizadores (nome, password, tipo) VALUES
('admin', '123', 'admin'),
('bombeiro1', '123', 'operacional');

CREATE TABLE alertas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo VARCHAR(100),
    localizacao VARCHAR(255),
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE respostas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    alerta_id INT,
    utilizador_id INT,
    resposta VARCHAR(20)
);