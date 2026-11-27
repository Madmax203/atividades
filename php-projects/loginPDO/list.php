<?php

require_once 'config.php';

$sql = $conn->prepare("SELECT * FROM cronograma");
$sql->execute();
$disciplinas = $sql->fetchAll(PDO::FETCH_ASSOC);

while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
    echo "Disciplina: " . $row['disciplina'] . "<br>";
    echo "Duração: " . $row['duracao'] . "<br>";
    echo "Professor: " . $row['professor'] . "<br>";
    echo "Horário: " . $row['horario'] . "<br><br>";
}


exit;