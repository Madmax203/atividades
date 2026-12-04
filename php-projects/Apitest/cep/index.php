<?php
// index.php — Página inicial: o usuário informa o CEP da rua onde mora.

$erro = '';
$cep  = '';
$enviado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Remove tudo que não for dígito e valida: exatamente 8 números
    $cep = preg_replace('/\D/', '', $_POST['cep'] ?? '');

    if (!preg_match('/^\d{8}$/', $cep)) {
        $erro = 'Digite um CEP com 8 números.';
    } else {
        $enviado = true;
        // Aqui você pode salvar no banco ou consultar uma API (ex.: ViaCEP)
        $cepFormatado = substr($cep, 0, 5) . '-' . substr($cep, 5);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Informe seu CEP</title>
    <style>
        :root {
            --fundo: #eef3f7;
            --texto: #1c2a39;
            --suave: #5b6b7b;
            --borda: #c3cfda;
            --azul: #1f5f8b;
            --azul-escuro: #174a6d;
            --erro: #b3261e;
            --ok: #1e7a46;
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
        label { display: block; margin-bottom: .4rem; font-weight: 600; }
        input[type="text"] {
            width: 100%;
            padding: .75rem .9rem;
            font-size: 1.1rem;
            letter-spacing: .05em;
            border: 1px solid var(--borda);
            border-radius: 8px;
        }
        input[type="text"]:focus { outline: 3px solid #9cc7e4; border-color: var(--azul); }
        input.invalido { border-color: var(--erro); }
        .mensagem { min-height: 1.4rem; margin: .5rem 0 1rem; font-size: .9rem; color: var(--erro); }
        button {
            width: 100%;
            padding: .8rem;
            font-size: 1rem;
            font-weight: 600;
            color: #fff;
            background: var(--azul);
            border: 0;
            border-radius: 8px;
            cursor: pointer;
        }
        button:hover { background: var(--azul-escuro); }
        button:focus-visible { outline: 3px solid #9cc7e4; outline-offset: 2px; }
        .sucesso {
            margin-top: 1.25rem;
            padding: .9rem 1rem;
            border-left: 4px solid var(--ok);
            background: #eaf6ef;
            color: var(--ok);
            border-radius: 6px;
        }
    </style>
</head>
<body>
<main>
    <h1>Qual é o CEP da sua rua?</h1>
    <p>Digite o CEP de onde você mora. Usamos apenas os 8 números.</p>

    <form id="form-cep" method="POST" action="resultado.php" novalidate>
        <label for="cep">CEP</label>
        <input
            type="text"
            id="cep"
            name="cep"
            inputmode="numeric"
            autocomplete="postal-code"
            placeholder="00000-000"
            maxlength="9"
            value="<?= htmlspecialchars($cep ? substr($cep, 0, 5) . (strlen($cep) > 5 ? '-' . substr($cep, 5) : '') : '') ?>"
            class="<?= $erro ? 'invalido' : '' ?>"
            aria-describedby="msg-cep"
            required
        >
        <div id="msg-cep" class="mensagem" role="alert"><?= htmlspecialchars($erro) ?></div>

        <button type="submit">Continuar</button>
    </form>

    <?php if ($enviado): ?>
        <div class="sucesso">CEP <?= htmlspecialchars($cepFormatado) ?> recebido.</div>
    <?php endif; ?>
</main>

<script>
(function () {
    var campo = document.getElementById('cep');
    var form  = document.getElementById('form-cep');
    var msg   = document.getElementById('msg-cep');

    // Mantém só dígitos (máx. 8) e aplica a máscara 00000-000 enquanto digita
    function formatar(valor) {
        var digitos = valor.replace(/\D/g, '').slice(0, 8);
        if (digitos.length > 5) {
            return digitos.slice(0, 5) + '-' + digitos.slice(5);
        }
        return digitos;
    }

    function mostrarErro(texto) {
        msg.textContent = texto;
        campo.classList.toggle('invalido', texto !== '');
    }

    campo.addEventListener('input', function () {
        campo.value = formatar(campo.value);
        mostrarErro('');
    });

    // Cobre colar um CEP já com pontos, espaços etc.
    campo.addEventListener('paste', function (e) {
        e.preventDefault();
        var texto = (e.clipboardData || window.clipboardData).getData('text');
        campo.value = formatar(texto);
        mostrarErro('');
    });

    form.addEventListener('submit', function (e) {
        var digitos = campo.value.replace(/\D/g, '');
        if (!/^\d{8}$/.test(digitos)) {
            e.preventDefault();
            mostrarErro('Digite um CEP com 8 números.');
            campo.focus();
        }
    });
})();
</script>
</body>
</html>
