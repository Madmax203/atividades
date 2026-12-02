<?php
    session_start();
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro Seguro</title>
</head>
<body>
    
    <h2>Cadastro de Usuário</h2>

    <form action="insert.php" method="POST">
        
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

        <label>Nome:</label>
        <input type="text" name="nome" required>
        <br><br>

        <label>E-mail:</label>
        <input type="email" name="email" required>
        <br><br>

        <label>Senha:</label>
        <input type="password" name="senha" required>
        <br><br>

        <button type="submit">Cadastrar</button>

    </form>

</body>
</html>