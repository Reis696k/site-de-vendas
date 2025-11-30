-- Script SQL para criar o banco de dados e tabela de usuários
-- Execute este script no MySQL antes de usar o sistema

CREATE DATABASE IF NOT EXISTS sistema_auth CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE sistema_auth;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP,
    tentativas_login INT DEFAULT 0,
    ultima_tentativa DATETIME NULL,
    bloqueado_ate DATETIME NULL,
    pergunta_seguranca VARCHAR(255) NULL,
    resposta_seguranca VARCHAR(255) NULL,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

