<?php
require "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $cliente = trim($_POST["cliente"] ?? "");
    $produto = trim($_POST["produto"] ?? "");
    $quantidade = (int)($_POST["quantidade"] ?? 0);
    $valor_unitario = (float)($_POST["valor_unitario"] ?? 0);
    $status = trim($_POST["status"] ?? "");

    if ($cliente !== "" && $produto !== "" && $quantidade > 0 && $valor_unitario >= 0 && $status !== "") {
        $sql = $conn->prepare("INSERT INTO pedidos (cliente, produto, quantidade, valor_unitario, status) VALUES (?, ?, ?, ?, ?)");
$sql->bind_param("ssids", $cliente, $produto, $quantidade, $valor_unitario, $status);
$sql->execute();
        echo "<p>Pedido cadastrado com sucesso!</p>";
    } else {
        echo "<p>Preencha todos os campos corretamente.</p>";
    }
}

$resultado = $conn->query("SELECT * FROM pedidos ORDER BY data_pedido DESC");
$totalPedidos = $conn->query("SELECT COUNT(*) AS total FROM pedidos")->fetch_assoc()["total"];
$totalVendido = $conn->query("SELECT SUM(quantidade * valor_unitario) AS total FROM pedidos")->fetch_assoc()["total"] ?? 0;
$produtos = $conn->query("SELECT produto, SUM(quantidade) AS quantidade_total FROM pedidos GROUP BY produto ORDER BY quantidade_total DESC");
function e($valor) { return htmlspecialchars((string)$valor, ENT_QUOTES, "UTF-8"); }
?>
<!DOCTYPE html><html lang="pt-br"><head><meta charset="UTF-8"><title>Pedidos cadastrados</title></head><body>
<h1>Dashboard de Vendas</h1>
<p>Quantidade de pedidos: <strong><?= e($totalPedidos) ?></strong></p>
<p>Valor total vendido: <strong>R$ <?= number_format((float)$totalVendido, 2, ",", ".") ?></strong></p>
<h2>Produtos mais vendidos</h2>
<ul><?php while ($p = $produtos->fetch_assoc()): ?><li><?= e($p["produto"]) ?> — <?= e($p["quantidade_total"]) ?> unidade(s)</li><?php endwhile; ?></ul>
<h2>Pedidos cadastrados</h2>
<table border="1" cellpadding="8"><tr><th>Cliente</th><th>Produto</th><th>Qtd.</th><th>Valor unit.</th><th>Status</th></tr>
<?php while ($linha = $resultado->fetch_assoc()): ?>
<tr><td><?= e($linha["cliente"]) ?></td><td><?= e($linha["produto"]) ?></td><td><?= e($linha["quantidade"]) ?></td><td>R$ <?= number_format((float)$linha["valor_unitario"],2,",",".") ?></td><td><?= e($linha["status"]) ?></td></tr>
<?php endwhile; ?></table>
<p><a href="index.php">Voltar</a></p></body></html>
