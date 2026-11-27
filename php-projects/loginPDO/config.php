<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "bank";

try{
    $conn = new pdo("mysql:host=$host;dbname=$database", $user, $password);
    echo "Conexão bem sucedida!";
}
catch(PDOException $e){
    echo "Erro na conexão: " . $e->getMessage();
}
?>