<?php
require "config.php";

$sql = $conn->prepare("SELECT * FROM colaboradores");
$sql->execute();
$result = $sql->get_result();

while ($row = $result->fetch_assoc()) {
    echo "Nome: " . $row["nome"] . "<br>";
    echo "Matrícula: " . $row["matricula"] . "<br>";
    echo "CPF: " . $row["cpf"] . "<br>";
    echo "Nascimento: " . $row["nascimento"] . "<br>";
    echo "Cargo: " . $row["cargo"] . "<br>";
    echo "Função: " . $row["funcao"] . "<br>";
    echo "Admissão: " . $row["admissao"] . "<br><br>";
}
?>