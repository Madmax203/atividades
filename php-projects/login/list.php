<?php
require "config.php";

$sql = $conn->prepare("SELECT * FROM colaboradores");
$sql->execute();
$result = $sql->get_result();
$total = $result->num_rows;

$escape = static function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
};

$formatDate = static function ($value) {
    if (empty($value)) {
        return "-";
    }

    $date = DateTime::createFromFormat("!Y-m-d", $value);
    return $date ? $date->format("d/m/Y") : $value;
};
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Colaboradores cadastrados</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 48px 24px;
            background: #f3f6fb;
            color: #172033;
            font-family: Arial, Helvetica, sans-serif;
        }

        .page {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 24px;
        }

        .eyebrow {
            margin: 0 0 8px;
            color: #526581;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            font-size: clamp(1.7rem, 4vw, 2.25rem);
        }

        .count {
            display: inline-block;
            margin-top: 10px;
            color: #526581;
            font-size: 0.95rem;
        }

        .add-link {
            flex-shrink: 0;
            padding: 12px 16px;
            border-radius: 8px;
            background: #2457d6;
            color: #fff;
            font-size: 0.95rem;
            font-weight: 700;
            text-decoration: none;
            transition: background 150ms ease, transform 150ms ease;
        }

        .add-link:hover {
            transform: translateY(-1px);
            background: #1948bd;
        }

        .table-card {
            overflow: hidden;
            border: 1px solid #e1e7f0;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 8px 24px rgba(27, 44, 75, 0.07);
        }

        .table-scroll {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
            text-align: left;
        }

        th,
        td {
            padding: 16px 18px;
            border-bottom: 1px solid #edf0f5;
            white-space: nowrap;
        }

        th {
            background: #f8faff;
            color: #526581;
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        td {
            color: #26354d;
            font-size: 0.92rem;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        tbody tr:hover {
            background: #f8faff;
        }

        .name {
            color: #172033;
            font-weight: 700;
        }

        .empty-state {
            padding: 56px 24px;
            color: #526581;
            text-align: center;
        }

        .empty-state h2 {
            margin: 0 0 8px;
            color: #172033;
            font-size: 1.2rem;
        }

        .empty-state p {
            margin: 0;
            line-height: 1.5;
        }

        @media (max-width: 640px) {
            body {
                padding: 32px 16px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
                gap: 16px;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <header class="page-header">
            <div>
                <p class="eyebrow">Equipe</p>
                <h1>Colaboradores</h1>
                <span class="count">
                    <?= $total ?> <?= $total === 1 ? "colaborador cadastrado" : "colaboradores cadastrados" ?>
                </span>
            </div>
            <a class="add-link" href="index.html">+ Cadastrar colaborador</a>
        </header>

        <section class="table-card" aria-label="Lista de colaboradores">
            <?php if ($total === 0): ?>
                <div class="empty-state">
                    <h2>Nenhum colaborador por aqui</h2>
                    <p>Cadastre o primeiro colaborador para ver os dados nesta lista.</p>
                </div>
            <?php else: ?>
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Nome</th>
                                <th scope="col">Matrícula</th>
                                <th scope="col">CPF</th>
                                <th scope="col">Nascimento</th>
                                <th scope="col">Cargo</th>
                                <th scope="col">Função</th>
                                <th scope="col">Admissão</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td class="name"><?= $escape($row["nome"]) ?></td>
                                    <td><?= $escape($row["matricula"]) ?></td>
                                    <td><?= $escape($row["cpf"]) ?></td>
                                    <td><?= $escape($formatDate($row["nascimento"])) ?></td>
                                    <td><?= $escape($row["cargo"]) ?></td>
                                    <td><?= $escape($row["funcao"]) ?></td>
                                    <td><?= $escape($formatDate($row["admissao"])) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
