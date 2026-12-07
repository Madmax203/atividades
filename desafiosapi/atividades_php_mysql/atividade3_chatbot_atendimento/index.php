<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registro de Atendimento</title>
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
<h1>Registro de Atendimento</h1>
<p>Cadastre as informações abaixo. Os dados serão armazenados no MySQL.</p>
<form action="dados.php" method="POST">
<label>Nome do cliente</label><input type="text" name="cliente" required><label>Pergunta do cliente</label><textarea name="pergunta" required></textarea><label>Resposta do atendimento</label><textarea name="resposta" required></textarea>
<button type="submit">Cadastrar</button>
</form>
<a class="link" href="dados.php">Consultar registros</a>
</main>
</body>
</html>
