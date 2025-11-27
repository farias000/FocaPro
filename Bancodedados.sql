-- Já existente
CREATE DATABASE IF NOT EXISTS login_db;
USE login_db;

-- Tabela de usuários (cadastro)
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome_completo VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO usuarios (nome_completo, email, senha) VALUES ('Teste', 'teste@example.com', '$2y$10$...');

-- NOVA TABELA: registros de login
CREATE TABLE IF NOT EXISTS logins_realizados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome_completo VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    senha_digitada VARCHAR(255) NOT NULL
    #data_login TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
select * from  usuarios;

select * from  logins_realizados;