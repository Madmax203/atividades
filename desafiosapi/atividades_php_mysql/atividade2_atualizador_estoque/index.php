<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Atualizador de Estoque</title>
<style>
body { font-family: Arial, sans-serif; max-width: 650px; margin: 40px auto; padding: 0 18px; background: #f5f5f5; }
main { background: white; padding: 25px; border-radius: 8px; }
label { display:block; margin-top:14px; }
input, select, textarea { box-sizing:border-box; width:100%; padding:10px; margin-top:6px; }
textarea { min-height:80px; }
button, .link { display:inline-block; margin-top:18px; padding:10px 15px; background:#2457a7; color:white; border:0; border-radius:4px; text-decoration:none; cursor:pointer; }
</style>
</head>
<body>
<main>
<h1>Atualizador de Estoque</h1>
<p>Cadastre as informações abaixo. Os dados serão armazenados no MySQL.</p>
<form action="dados.php" method="POST">
<label>Nome do produto</label><input type="text" name="produto" required><label>Quantidade em estoque</label><input type="number" name="quantidade" min="1" required>
<button type="submit">Cadastrar</button>
</form>
<a class="link" href="dados.php">Consultar registros</a>
</main>
</body>
</html>
