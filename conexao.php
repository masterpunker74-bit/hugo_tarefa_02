<?php
$host = '127.0.0.1';
$db   = 'ordem_oculta';
$user = 'root'; // Seu usuário do banco
$pass = '';     // Sua senha do banco
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("<div class='erro'>A conexão com o abismo falhou: " . $e->getMessage() . "</div>");
}
?>