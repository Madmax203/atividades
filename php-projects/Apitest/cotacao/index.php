<?php
// index.php — Página inicial: o usuário escolhe quais moedas quer consultar.

// Moedas disponíveis (código na API => nome exibido)
$moedas = [
    'USD' => 'Dólar americano',
    'EUR' => 'Euro',
    'GBP' => 'Libra esterlina',
    'JPY' => 'Iene japonês',
    'BTC' => 'Bitcoin',
];
$padrao = ['USD', 'EUR'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cotação de moedas</title>
    <style>
        :root {
            --fundo: #edf5f1;
            --texto: #1b2e27;
            --suave: #587066;
            --borda: #c2d6cc;
            --verde: #1d6b4f;
            --verde-escuro: #155039;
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
        h1 { margin: 0 0 .5rem; font-size: 1.5rem; }
        p  { margin: 0 0 1.5rem; color: var(--suave); line-height: 1.5; }
        fieldset { border: 0; padding: 0; margin: 0 0 .5rem; }
        legend { font-weight: 600; margin-bottom: .6rem; padding: 0; }
        .opcao {
            display: flex;
            align-items: center;
            gap: .7rem;
            padding: .7rem .9rem;
            margin-bottom: .5rem;
            border: 1px solid var(--borda);
            border-radius: 8px;
            cursor: pointer;
        }
        .opcao:hover { background: #f4faf7; }
        .opcao:has(input:checked) { border-color: var(--verde); background: #eaf6f0; }
        .opcao input { width: 1.1rem; height: 1.1rem; accent-color: var(--verde); }
        .opcao small { margin-left: auto; color: var(--suave); }
        .mensagem { min-height: 1.4rem; margin: .5rem 0 1rem; font-size: .9rem; color: var(--erro); }
        button {
            width: 100%;
            padding: .8rem;
            font-size: 1rem;
            font-weight: 600;
            color: #fff;
            background: var(--verde);
            border: 0;
            border-radius: 8px;
            cursor: pointer;
        }
        button:hover { background: var(--verde-escuro); }
        button:focus-visible, .opcao:focus-within { outline: 3px solid #9fd3bd; outline-offset: 2px; }
    </style>
</head>
<body>
<main>
    <h1>Cotação de moedas</h1>
    <p>Escolha as moedas que você quer ver em comparação ao real (BRL).</p>

    <form id="form-moedas" method="post" action="resultado.php" novalidate>
        <fieldset>
            <legend>Moedas</legend>
            <?php foreach ($moedas as $codigo => $nome): ?>
                <label class="opcao">
                    <input type="checkbox" name="moedas[]" value="<?= $codigo ?>"
                        <?= in_array($codigo, $padrao, true) ? 'checked' : '' ?>>
                    <span><?= htmlspecialchars($nome) ?></span>
                    <small><?= $codigo ?>/BRL</small>
                </label>
            <?php endforeach; ?>
        </fieldset>

        <div id="msg" class="mensagem" role="alert"></div>
        <button type="submit">Ver cotação</button>
    </form>
</main>

<script>
(function () {
    var form = document.getElementById('form-moedas');
    var msg  = document.getElementById('msg');

    // Exige pelo menos uma moeda marcada
    form.addEventListener('submit', function (e) {
        var marcadas = form.querySelectorAll('input[name="moedas[]"]:checked');
        if (marcadas.length === 0) {
            e.preventDefault();
            msg.textContent = 'Escolha pelo menos uma moeda.';
        }
    });

    form.addEventListener('change', function () {
        msg.textContent = '';
    });
})();
</script>
</body>
</html>
