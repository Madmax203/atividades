<?php
// resultado.php — Recebe as moedas do index.php e consulta a AwesomeAPI.

// Lista de moedas permitidas (evita montar a URL com valores arbitrários)
$permitidas = [
    'USD' => 'Dólar americano',
    'EUR' => 'Euro',
    'GBP' => 'Libra esterlina',
    'JPY' => 'Iene japonês',
    'BTC' => 'Bitcoin',
];

$erro      = '';
$cotacoes  = [];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $erro = 'Nenhuma moeda foi escolhida.';
} else {
    $escolhidas = $_POST['moedas'] ?? [];
    if (!is_array($escolhidas)) {
        $escolhidas = [];
    }

    // Mantém só as moedas da lista permitida, sem repetir
    $escolhidas = array_values(array_unique(array_intersect($escolhidas, array_keys($permitidas))));

    if (count($escolhidas) === 0) {
        $erro = 'Escolha pelo menos uma moeda.';
    } else {
        // Ex.: USD-BRL,EUR-BRL
        $pares = implode(',', array_map(fn($m) => "$m-BRL", $escolhidas));
        $url   = "https://economia.awesomeapi.com.br/json/last/$pares";

        // Timeout de 5s para a página não travar se a API demorar
        $contexto = stream_context_create(['http' => ['timeout' => 5, 'ignore_errors' => true]]);
        $resposta = @file_get_contents($url, false, $contexto);

        if ($resposta === false) {
            $erro = 'Não foi possível consultar as cotações agora. Tente novamente em instantes.';
        } else {
            $dados = json_decode($resposta, true);

            if (!is_array($dados)) {
                $erro = 'A resposta da API veio em um formato inesperado.';
            } else {
                // A API devolve chaves como USDBRL, EURBRL...
                foreach ($escolhidas as $m) {
                    if (isset($dados[$m . 'BRL'])) {
                        $cotacoes[$m] = $dados[$m . 'BRL'];
                    }
                }
                if (count($cotacoes) === 0) {
                    $erro = 'A API não retornou cotações para as moedas escolhidas.';
                }
            }
        }
    }
}

function e($texto) {
    return htmlspecialchars((string) ($texto ?? ''), ENT_QUOTES, 'UTF-8');
}

// Valores abaixo de 1 (ex.: iene) precisam de mais casas decimais
function dinheiro($valor) {
    $n = (float) $valor;
    $casas = $n < 1 ? 4 : 2;
    return 'R$ ' . number_format($n, $casas, ',', '.');
}

function dataHora($texto) {
    $t = strtotime((string) $texto);
    return $t ? date('d/m/Y H:i', $t) : '—';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cotações</title>
    <style>
        :root {
            --fundo: #edf5f1;
            --texto: #1b2e27;
            --suave: #587066;
            --borda: #c2d6cc;
            --verde: #1d6b4f;
            --verde-escuro: #155039;
            --sobe: #1e7a46;
            --desce: #b3261e;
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
            max-width: 480px;
            background: #fff;
            border: 1px solid var(--borda);
            border-radius: 12px;
            padding: 2rem;
        }
        h1 { margin: 0 0 1.25rem; font-size: 1.5rem; }
        .moeda {
            padding: 1rem 1.1rem;
            margin-bottom: .9rem;
            border: 1px solid var(--borda);
            border-radius: 10px;
        }
        .topo { display: flex; justify-content: space-between; align-items: baseline; gap: .5rem; }
        .nome { font-weight: 600; }
        .par { font-size: .85rem; color: var(--suave); }
        .valor { margin: .4rem 0 .2rem; font-size: 1.7rem; font-weight: 700; }
        .variacao { font-size: .9rem; font-weight: 600; }
        .sobe  { color: var(--sobe); }
        .desce { color: var(--desce); }
        .detalhes {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: .5rem;
            margin-top: .8rem;
            padding-top: .8rem;
            border-top: 1px solid #e3ece7;
        }
        .detalhes dt { font-size: .78rem; color: var(--suave); }
        .detalhes dd { margin: .1rem 0 0; font-size: .95rem; font-weight: 600; }
        .atualizado { margin: .3rem 0 1.5rem; font-size: .8rem; color: var(--suave); }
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
            background: var(--verde);
            border-radius: 8px;
        }
        .botao:hover { background: var(--verde-escuro); }
        .botao:focus-visible { outline: 3px solid #9fd3bd; outline-offset: 2px; }
        @media (max-width: 400px) { .detalhes { grid-template-columns: 1fr 1fr; } }
    </style>
</head>
<body>
<main>
    <?php if ($erro): ?>
        <h1>Algo deu errado</h1>
        <p class="erro" role="alert"><?= e($erro) ?></p>
    <?php else: ?>
        <h1>Cotações</h1>

        <?php foreach ($cotacoes as $codigo => $c):
            $variacao = (float) ($c['pctChange'] ?? 0);
            $classe   = $variacao >= 0 ? 'sobe' : 'desce';
            $sinal    = $variacao > 0 ? '+' : '';
        ?>
            <section class="moeda">
                <div class="topo">
                    <span class="nome"><?= e($permitidas[$codigo]) ?></span>
                    <span class="par"><?= e($codigo) ?>/BRL</span>
                </div>
                <div class="valor"><?= e(dinheiro($c['bid'] ?? 0)) ?></div>
                <div class="variacao <?= $classe ?>">
                    <?= $sinal . number_format($variacao, 2, ',', '.') ?>% hoje
                </div>
                <dl class="detalhes">
                    <div><dt>Venda</dt><dd><?= e(dinheiro($c['ask'] ?? 0)) ?></dd></div>
                    <div><dt>Máxima</dt><dd><?= e(dinheiro($c['high'] ?? 0)) ?></dd></div>
                    <div><dt>Mínima</dt><dd><?= e(dinheiro($c['low'] ?? 0)) ?></dd></div>
                </dl>
            </section>
        <?php endforeach; ?>

        <?php $primeira = reset($cotacoes); ?>
        <p class="atualizado">Atualizado em <?= e(dataHora($primeira['create_date'] ?? '')) ?></p>
    <?php endif; ?>

    <a class="botao" href="index.php">Voltar</a>
</main>
</body>
</html>
