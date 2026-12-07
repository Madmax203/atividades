<?php
require "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $produto = trim($_POST["produto"] ?? "");
    $quantidade = (int)($_POST["quantidade"] ?? -1);
    if ($produto !== "" && $quantidade >= 0) {
        $sql = $conn->prepare("INSERT INTO estoque (produto, quantidade) VALUES (?, ?)");
$sql->bind_param("si", $produto, $quantidade);
$sql->execute();
        echo "<p>Registro de estoque cadastrado!</p>";
    } else {
        echo "<p>Informe o produto e uma quantidade válida.</p>";
    }
}

$resultado = $conn->query("SELECT * FROM estoque ORDER BY data_atualizacao DESC");
function e($valor) { return htmlspecialchars((string)$valor, ENT_QUOTES, "UTF-8"); }
?>
<!DOCTYPE html><html lang="pt-br"><head><meta charset="UTF-8"><title>Estoque</title></head><body>
<h1>Estoque cadastrado</h1>
<table border="1" cellpadding="8"><tr><th>Produto</th><th>Quantidade</th><th>Data</th></tr>
<?php while ($linha = $resultado->fetch_assoc()): ?>
<tr><td><?= e($linha["produto"]) ?></td><td><?= e($linha["quantidade"]) ?></td><td><?= e($linha["data_atualizacao"]) ?></td></tr>
<?php endwhile; ?></table>
<p><a href="index.php">Voltar</a></p></body></html>
