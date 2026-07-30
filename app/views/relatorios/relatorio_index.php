<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios • Contabi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= URL_BASE_CSS ?>/style.css">
</head>
<body>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>

<?php
$relatorios = [
    'marcas_cliente' => [
        'Marcas por cliente',
        'bi-award',
        'Relação de marcas e seus clientes'
    ],
    'patentes_cliente' => [
        'Patentes por cliente',
        'bi-lightbulb',
        'Relação de patentes e seus clientes'
    ],
    'vencimentos' => [
        'Vencimentos por período',
        'bi-calendar-event',
        'Prazos e vencimentos da agenda'
    ],
    'situacao_processos' => [
        'Situação dos processos',
        'bi-bar-chart',
        'Status atual de marcas e patentes'
    ]
];
?>

<div class="main-content">
    <div class="topbar">
        <div>
            <span class="page-title">Relatórios</span>
            <div class="text-muted small">Consulte e exporte informações da carteira</div>
        </div>
    </div>

    <div class="row g-4">
        <?php foreach ($relatorios as $tipo => $dados): ?>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <div class="report-icon">
                            <i class="bi <?= $dados[1] ?>"></i>
                        </div>

                        <h5><?= $dados[0] ?></h5>
                        <p class="text-muted"><?= $dados[2] ?></p>

                        <form method="get" action="<?= URL_BASE ?>/relatorios/visualizar" class="row g-2">
                            <input type="hidden" name="tipo" value="<?= $tipo ?>">

                            <div class="col-12">
                                <select name="cliente_id" class="form-select">
                                    <option value="0">Todos os clientes</option>

                                    <?php foreach ($clientes as $cliente): ?>
                                        <option value="<?= (int) $cliente['id'] ?>">
                                            <?= htmlspecialchars($cliente['nome']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-6">
                                <input
                                    type="date"
                                    name="data_inicial"
                                    class="form-control"
                                    title="Data inicial"
                                >
                            </div>

                            <div class="col-6">
                                <input
                                    type="date"
                                    name="data_final"
                                    class="form-control"
                                    title="Data final"
                                >
                            </div>

                            <div class="col-12 d-grid">
                                <button class="btn btn-primary">Gerar relatório</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
