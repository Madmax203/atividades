<?php
$host = "localhost";
$username = "root";
$password = "";
$banco = "apis";


$conn = new mysqli($host, $username, $password, $banco);
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Cria o banco e a tabela automaticamente, caso ainda não existam.
$conn->query("CREATE DATABASE IF NOT EXISTS atividade3_chatbot");
$conn->select_db($banco);

$conn->query("CREATE TABLE IF NOT EXISTS atendimentos (     id INT AUTO_INCREMENT PRIMARY KEY,     cliente VARCHAR(100) NOT NULL,     pergunta TEXT NOT NULL,     resposta TEXT NOT NULL,     data_atendimento TIMESTAMP DEFAULT CURRENT_TIMESTAMP )");
?>
