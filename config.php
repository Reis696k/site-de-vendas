<?php
// Configurações do banco de dados
// IMPORTANTE: Ajuste estas credenciais conforme seu ambiente MySQL

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'sistema_auth');

// Estabelece conexão com o banco de dados
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Verifica a conexão
if (!$link) {
    die("Erro de conexão: " . mysqli_connect_error());
}

// Define o charset para UTF-8
mysqli_set_charset($link, "utf8mb4");

// Inicia a sessão se ainda não foi iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Configurações de segurança
define('MAX_TENTATIVAS_LOGIN', 3);
define('TEMPO_BLOQUEIO_MINUTOS', 5);
define('MIN_LENGTH_SENHA', 6);

