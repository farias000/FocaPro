-- Tabelas necessárias para o sistema FocaPro
-- As tabelas são criadas automaticamente pelos arquivos PHP, mas este arquivo serve como referência

-- Tabela de dados do usuário (criada automaticamente por salvar_dados.php)
CREATE TABLE IF NOT EXISTS dados_usuario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    user_email VARCHAR(255) NOT NULL,
    dados_json TEXT NOT NULL,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user (user_id)
);

-- Tabela de agendamentos (criada automaticamente por salvar_agendamento.php)
CREATE TABLE IF NOT EXISTS agendamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    user_email VARCHAR(255) NOT NULL,
    data_agendamento DATE NOT NULL,
    hora_agendamento TIME,
    titulo VARCHAR(255) NOT NULL,
    descricao TEXT,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user_date (user_id, data_agendamento)
);

