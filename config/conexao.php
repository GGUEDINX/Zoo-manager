<?php
// Arquivo: config/conexao.php (VERSÃO FINAL PARA TESTES)
$host = 'localhost';
$db   = 'zoodb'; 
$user = 'root';
$pass = ''; // Verifique sua senha aqui! (pode ser 'root' ou vazia)
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Tenta criar a conexão PDO
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Se falhar, defina $pdo como NULL e continue.
    // Isso evita o Fatal Error, permitindo que a API retorne um 500 ou 400 com JSON.
    $pdo = null;
    // O erro será capturado pela API (catch \Exception) e retornará 500 com detalhes.
}
?>