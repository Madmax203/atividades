<?php
require "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $tipo_evento = trim($_POST["tipo_evento"] ?? "");
    $descricao = trim($_POST["descricao"] ?? "");
    if ($tipo_evento !== "" && $descricao !== "") {
        $sql = $conn->prepare("INSERT INTO eventos (tipo_evento, descricao) VALUES (?, ?)");
$sql->bind_param("ss", $tipo_evento, $descricao);
$sql->execute();
        echo "<p>Evento registrado com sucesso!</p>";
    } else {
        echo "<p>Preencha todos os campos.</p>";
    }
}

$resultado = $conn->query("SELECT * FROM eventos ORDER BY data_evento DESC");
function e($valor) { return htmlspecialchars((string)$valor, ENT_QUOTES, "UTF-8"); }
?>
<!DOCTYPE html><html lang="pt-br"><head><meta charset="UTF-8"><title>Eventos</title></head><body>
<h1>Eventos registrados</h1>
<table border="1" cellpadding="8"><tr><th>Tipo</th><th>Descrição</th><th>Data</th></tr>
<?php while ($linha = $resultado->fetch_assoc()): ?>
<tr><td><?= e($linha["tipo_evento"]) ?></td><td><?= e($linha["descricao"]) ?></td><td><?= e($linha["data_evento"]) ?></td></tr>
<?php endwhile; ?></table>
<p><a href="index.php">Voltar</a></p></body></html>
