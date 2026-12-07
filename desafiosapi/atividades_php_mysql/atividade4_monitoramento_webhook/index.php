<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Monitoramento de Eventos</title>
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
<h1>Monitoramento de Eventos</h1>
<p>Cadastre as informações abaixo. Os dados serão armazenados no MySQL.</p>
<form action="dados.php" method="POST">
<label>Tipo de evento</label>
<select name="tipo_evento" required>
  <option value="">Selecione</option>
  <option value="Novo pedido">Novo pedido</option><option value="Produto alterado">Produto alterado</option><option value="Status alterado">Status alterado</option><option value="Outro">Outro</option>
</select><label>Descrição do evento</label><textarea name="descricao" required></textarea>
<button type="submit">Cadastrar</button>
</form>
<a class="link" href="dados.php">Consultar registros</a>
</main>
</body>
</html>
