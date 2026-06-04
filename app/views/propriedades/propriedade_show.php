<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detalhes • Contabi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= URL_BASE_CSS ?>/style.css">
</head>
<body>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>
<div class="main-content">

<?php if (!$propriedade): ?>
    <div class="alert alert-warning">Propriedade não encontrada. <a href="<?= URL_BASE ?>/propriedades">Voltar</a></div>
<?php else: ?>

    <div class="topbar">
        <span class="page-title">
            <i class="bi bi-file-earmark-text me-2"></i><?= htmlspecialchars($propriedade['numeroProcessoInpiPropriedadeIntelectual']) ?>
        </span>
        <div class="d-flex gap-2">
            <a href="<?= URL_BASE ?>/propriedades/editar?id=<?= $propriedade['idPropriedadeIntelectual'] ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-pencil"></i> Editar</a>
            <a href="<?= URL_BASE ?>/propriedades" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Voltar</a>
        </div>
    </div>

    <!-- INFO GERAL -->
    <div class="card mb-4">
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <small class="text-muted d-block">Nº Processo INPI</small>
                    <span class="fw-bold fs-5"><?= htmlspecialchars($propriedade['numeroProcessoInpiPropriedadeIntelectual']) ?></span>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block">Data de Concessão</small>
                    <span class="fw-semibold"><?= $propriedade['dataConcessaoPropriedadeIntelectual'] ? date('d/m/Y', strtotime($propriedade['dataConcessaoPropriedadeIntelectual'])) : '—' ?></span>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block">Status</small>
                    <?php
                        $sc = match(strtolower($propriedade['statusPropriedadeIntelectual'])) {
                            'deferido' => 'badge-deferido', 'indeferido' => 'badge-indeferido',
                            'arquivado' => 'badge-arquivado', default => 'badge-pendente',
                        };
                    ?>
                    <span class="badge-status <?= $sc ?>"><?= htmlspecialchars($propriedade['statusPropriedadeIntelectual']) ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- DESPACHOS -->
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center bg-white py-3">
                    <span class="fw-semibold">Despachos</span>
                    <a href="<?= URL_BASE ?>/despachos/cadastrar?piId=<?= $propriedade['idPropriedadeIntelectual'] ?>" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus"></i> Novo Despacho
                    </a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="px-4 py-3">Evento</th>
                                <th class="px-4 py-3">Início</th>
                                <th class="px-4 py-3">Vencimento</th>
                                <th class="px-4 py-3">Situação</th>
                                <th class="px-4 py-3 text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($propriedade['despachos'])): ?>
                            <tr><td colspan="5" class="text-center text-muted py-3">Nenhum despacho cadastrado.</td></tr>
                        <?php else: ?>
                        <?php foreach ($propriedade['despachos'] as $d):
                            $hoje       = new DateTime();
                            $venc       = new DateTime($d['dataVencimentoPrazo']);
                            $diff       = (int) $hoje->diff($venc)->format('%r%a');
                            if ($d['foiNotificadoPrazo'])         { $prazoClass = 'prazo-notif'; $prazoLabel = 'Notificado'; }
                            elseif ($diff < 0)                    { $prazoClass = 'prazo-vencido'; $prazoLabel = 'Vencido'; }
                            elseif ($diff <= 30)                  { $prazoClass = 'prazo-urgente'; $prazoLabel = "Vence em {$diff}d"; }
                            else                                   { $prazoClass = 'prazo-ok'; $prazoLabel = "Em dia ({$diff}d)"; }
                        ?>
                            <tr>
                                <td class="px-4 py-3 align-middle"><?= htmlspecialchars($d['tipoEventoDespacho'] ?? '—') ?></td>
                                <td class="px-4 py-3 align-middle"><?= date('d/m/Y', strtotime($d['dataInicioPrazo'])) ?></td>
                                <td class="px-4 py-3 align-middle"><?= date('d/m/Y', strtotime($d['dataVencimentoPrazo'])) ?></td>
                                <td class="px-4 py-3 align-middle"><span class="prazo-badge <?= $prazoClass ?>"><?= $prazoLabel ?></span></td>
                                <td class="px-4 py-3 align-middle text-end">
                                    <a href="<?= URL_BASE ?>/despachos/excluir?id=<?= $d['idDespacho'] ?>&piId=<?= $propriedade['idPropriedadeIntelectual'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Excluir despacho?')"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- PATENTES E MARCAS -->
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header bg-white py-3 fw-semibold">Patentes</div>
                <div class="card-body">
                    <?php if (empty($propriedade['patentes'])): ?>
                        <p class="text-muted small mb-0">Nenhuma patente vinculada.</p>
                    <?php else: ?>
                        <?php foreach($propriedade['patentes'] as $p): ?>
                            <span class="badge bg-secondary me-1 mb-1"><?= htmlspecialchars($p['tipoPatente'] ?? 'Sem tipo') ?></span>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card">
                <div class="card-header bg-white py-3 fw-semibold">Marcas</div>
                <div class="card-body">
                    <?php if (empty($propriedade['marcas'])): ?>
                        <p class="text-muted small mb-0">Nenhuma marca vinculada.</p>
                    <?php else: ?>
                        <?php foreach($propriedade['marcas'] as $m): ?>
                            <div class="mb-2">
                                <span class="fw-semibold small"><?= htmlspecialchars($m['classeNiceMarca']) ?></span>
                                <span class="text-muted small"> — <?= htmlspecialchars($m['apresentacaoMarca']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

<?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
