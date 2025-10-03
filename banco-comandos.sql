-- Criação do banco de dados
CREATE DATABASE IF NOT EXISTS tabela_comandos;

-- Seleção do banco de dados
USE tabela_comandos;

CREATE TABLE IF NOT EXISTS comandos (
    id_comando INT AUTO_INCREMENT PRIMARY KEY,
    nome_comando VARCHAR(255) NOT NULL,
    sistema_comando VARCHAR(255) NOT NULL,
    descricao_comando VARCHAR(2048) NOT NULL
);
