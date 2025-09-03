<?php
// config.php

// Chave da API do Google Cloud
define('API_KEY', 'AIzaSyAGPD-K940RWQVWn0CGCJ7pKuq4AD94RMw');

// Configurações do Banco de Dados
define('DB_HOST', 'localhost');
define('DB_NAME', 'youtube_videos');
define('DB_USER', 'root');
define('DB_PASS', '');

// Conexão PDO (mais segura)
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}
?>