<?php
// resultado.php — Recebe o CEP do index.php e consulta o endereço na ViaCEP.

$erro  = '';
$dados = [];

// Só aceita o envio do formulário
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $erro = 'Nenhum CEP foi informado.';
} else {
    // Mantém só os dígitos e confere se são exatamente 8
    $cep = preg_replace('/\D/', '', $_POST['cep'] ?? '');

    if (!preg_match('/^\d{8}$/', $cep)) {
        $erro = 'O CEP precisa ter 8 números.';
    } else {
        $url = "https://viacep.com.br/ws/$cep/json/";

        // Timeout de 5s para a página não ficar travada se a API demorar
        $contexto = stream_context_create(['http' => ['timeout' => 5]]);
        $resposta = @file_get_contents($url, false, $contexto);

        if ($resposta === false) {
            $erro = 'Não foi possível consultar o CEP agora. Tente novamente em instantes.';
        } else {
            $dados = json_decode($resposta, true);

            // A ViaCEP devolve {"erro": true} quando o CEP não existe
            if (!is_array($dados) || isset($dados['erro'])) {
                $erro  = 'CEP não encontrado. Confira os números e tente de novo.';
                $dados = [];
            }
        }
    }
}

function e($texto) {
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Seu endereço</title>
    <style>
        :root {
            --fundo: #eef3f7;
            --texto: #1c2a39;
            --suave: #5b6b7b;
            --borda: #c3cfda;
            --azul: #1f5f8b;
            --azul-escuro: #174a6d;
            --erro: #b3261e;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 1.5rem;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: var(--fundo);
            color: var(--texto);
        }
        main {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border: 1px solid var(--borda);
            border-radius: 12px;
            padding: 2rem;
        }
        h1 { margin: 0 0 1.25rem; font-size: 1.5rem; }
        dl { margin: 0 0 1.75rem; }
        .item { padding: .75rem 0; border-bottom: 1px solid #e3eaf0; }
        .item:last-child { border-bottom: 0; }
        dt { font-size: .85rem; color: var(--suave); margin-bottom: .15rem; }
        dd { margin: 0; font-size: 1.1rem; font-weight: 600; }
        .erro {
            margin: 0 0 1.5rem;
            padding: .9rem 1rem;
            border-left: 4px solid var(--erro);
            background: #fdeceb;
            color: var(--erro);
            border-radius: 6px;
        }
        .botao {
            display: block;
            width: 100%;
            padding: .8rem;
            text-align: center;
            text-decoration: none;
            font-size: 1rem;
            font-weight: 600;
            color: #fff;
            background: var(--azul);
            border-radius: 8px;
        }
        .botao:hover { background: var(--azul-escuro); }
        .botao:focus-visible { outline: 3px solid #9cc7e4; outline-offset: 2px; }
    </style>
</head>
<body>
<main>
    <?php if ($erro): ?>
        <h1>Algo deu errado</h1>
        <p class="erro" role="alert"><?= e($erro) ?></p>
    <?php else: ?>
        <h1>Seu endereço</h1>
        <dl>
            <div class="item">
                <dt>CEP</dt>
                <dd><?= e($dados['cep'] ?? '') ?></dd>
            </div>
            <div class="item">
                <dt>Rua</dt>
                <dd><?= e($dados['logradouro'] ?? '') ?: '—' ?></dd>
            </div>
            <div class="item">
                <dt>Cidade</dt>
                <dd><?= e($dados['localidade'] ?? '') ?></dd>
            </div>
            <div class="item">
                <dt>Estado</dt>
                <dd><?= e($dados['uf'] ?? '') ?></dd>
            </div>
        </dl>
    <?php endif; ?>

    <a class="botao" href="index.php">Voltar</a>
</main>
</body>
</html>
