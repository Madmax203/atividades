<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "apis";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Cria o banco e a tabela automaticamente, caso ainda não existam.
$conn->query("CREATE DATABASE IF NOT EXISTS apis");
$conn->select_db($banco);

$conn->query("CREATE TABLE IF NOT EXISTS estoque (     id INT AUTO_INCREMENT PRIMARY KEY,     produto VARCHAR(100) NOT NULL,     quantidade INT NOT NULL,     data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP )");
?>
