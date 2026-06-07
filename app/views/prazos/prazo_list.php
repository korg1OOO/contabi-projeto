<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prazos • Contabi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= URL_BASE_CSS ?>/style.css">
</head>
<body>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>

<div class="main-content">
    <div class="topbar">
        <span class="page-title">Prazos e Alertas</span>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">Processo</th>
                            <th class="px-4 py-3">Tipo</th>
                            <th class="px-4 py-3">Vencimento</th>
                            <th class="px-4 py-3">Situação</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($prazos)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Nenhum prazo cadastrado.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($prazos as $p): 
                                $hoje = new DateTime();
                                $venc = new DateTime($p['data_vencimento']);
                                $diff = (int) $hoje->diff($venc)->format('%r%a');

                                if ($p['status'] === 'cumprido') {
                                    $classe = 'prazo-ok';
                                    $label = 'Cumprido';
                                } elseif ($diff < 0) {
                                    $classe = 'prazo-vencido';
                                    $label = 'Vencido';
                                } elseif ($diff <= 7) {
                                    $classe = 'prazo-urgente';
                                    $label = "Vence em {$diff} dias";
                                } elseif ($diff <= 30) {
                                    $classe = 'prazo-notif';
                                    $label = "Vence em {$diff} dias";
                                } else {
                                    $classe = 'prazo-ok';
                                    $label = "Em dia";
                                }
                            ?>
                                <tr>
                                    <td class="px-4 py-3 fw-semibold"><?= htmlspecialchars($p['numero_processo'] ?? '—') ?></td>
                                    <td class="px-4 py-3"><?= ucfirst(str_replace('_', ' ', $p['tipo'])) ?></td>
                                    <td class="px-4 py-3"><?= date('d/m/Y', strtotime($p['data_vencimento'])) ?></td>
                                    <td class="px-4 py-3">
                                        <span class="prazo-badge <?= $classe ?>"><?= $label ?></span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="badge bg-secondary"><?= ucfirst($p['status']) ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>