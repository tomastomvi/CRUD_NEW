CREATE DATABASE IF NOT EXISTS empresa;
USE empresa;

-- Tabela de funcionários
CREATE TABLE funcionarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    cargo VARCHAR(50),
    data_contratacao DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de projetos
CREATE TABLE projetos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    data_inicio DATE,
    data_fim DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de relacionamento (muitos-para-muitos)
CREATE TABLE funcionario_projeto (
    funcionario_id INT NOT NULL,
    projeto_id INT NOT NULL,
    data_alocacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (funcionario_id, projeto_id),
    FOREIGN KEY (funcionario_id) REFERENCES funcionarios(id) ON DELETE CASCADE,
    FOREIGN KEY (projeto_id) REFERENCES projetos(id) ON DELETE CASCADE
);

-- Inserindo dados de exemplo
INSERT INTO projetos (nome, descricao, data_inicio, data_fim) VALUES
('Sistema de Vendas', 'Desenvolvimento de sistema de vendas online', '2025-01-10', '2025-06-30'),
('App Mobile', 'Aplicativo para controle de estoque', '2025-02-15', NULL),
('Site Institucional', 'Criação do site da empresa', '2025-03-01', '2025-04-15');

INSERT INTO funcionarios (nome, email, cargo, data_contratacao) VALUES
('Ana Souza', 'ana@email.com', 'Desenvolvedora', '2024-01-10'),
('Carlos Lima', 'carlos@email.com', 'Analista de Sistemas', '2023-05-20'),
('Mariana Silva', 'mariana@email.com', 'Gerente de Projetos', '2022-11-01');