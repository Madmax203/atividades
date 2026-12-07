<?php
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "atividade4_webhooks";

// Primeiro conecta ao MySQL sem selecionar um banco.
$conn = new mysqli($host, $usuario, $senha);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Cria o banco e a tabela automaticamente, caso ainda não existam.
$conn->query("CREATE DATABASE IF NOT EXISTS atividade4_webhooks");
$conn->select_db($banco);

$conn->query("CREATE TABLE IF NOT EXISTS eventos (     id INT AUTO_INCREMENT PRIMARY KEY,     tipo_evento VARCHAR(80) NOT NULL,     descricao TEXT NOT NULL,     data_evento TIMESTAMP DEFAULT CURRENT_TIMESTAMP )");
?>
