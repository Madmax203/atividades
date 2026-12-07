<?php
require "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $cliente = trim($_POST["cliente"] ?? "");
    $pergunta = trim($_POST["pergunta"] ?? "");
    $resposta = trim($_POST["resposta"] ?? "");
    if ($cliente !== "" && $pergunta !== "" && $resposta !== "") {
        $sql = $conn->prepare("INSERT INTO atendimentos (cliente, pergunta, resposta) VALUES (?, ?, ?)");
$sql->bind_param("sss", $cliente, $pergunta, $resposta);
$sql->execute();
        echo "<p>Atendimento registrado!</p>";
    } else {
        echo "<p>Preencha todos os campos.</p>";
    }
}

$resultado = $conn->query("SELECT * FROM atendimentos ORDER BY data_atendimento DESC");
function e($valor) { return htmlspecialchars((string)$valor, ENT_QUOTES, "UTF-8"); }
?>
<!DOCTYPE html><html lang="pt-br"><head><meta charset="UTF-8"><title>Atendimentos</title></head><body>
<h1>Histórico de atendimentos</h1>
<?php while ($linha = $resultado->fetch_assoc()): ?>
<article style="border:1px solid #aaa; padding:12px; margin:10px 0">
<p><strong>Cliente:</strong> <?= e($linha["cliente"]) ?></p>
<p><strong>Pergunta:</strong> <?= nl2br(e($linha["pergunta"])) ?></p>
<p><strong>Resposta:</strong> <?= nl2br(e($linha["resposta"])) ?></p>
<p><small><?= e($linha["data_atendimento"]) ?></small></p>
</article>
<?php endwhile; ?>
<p><a href="index.php">Voltar</a></p></body></html>
