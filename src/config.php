<?php
// Inicia a sessão em todas as páginas
session_start();

// Configurações do Banco de Dados
define('DB_HOST', 'localhost');
define('DB_NAME', 'alphaforms_db');
define('DB_USER', 'root'); // Usuário padrão do XAMPP/WAMPP
define('DB_PASS', '');     // Senha padrão do XAMPP/WAMPP

// Configuração da URL Base
// Altere para a URL raiz do seu projeto
define('BASE_URL', 'http://localhost/alphaforms');

// Conexão com o banco de dados
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Em produção, nunca exiba o erro diretamente. Grave em um log.
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}