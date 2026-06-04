<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Propriedades • Contabi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= URL_BASE_CSS ?>/style.css">
</head>
<body>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <span class="page-title">Propriedades Intelectuais</span>
        <a href="<?= URL_BASE ?>/propriedades/cadastrar" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Nova Propriedade
        </a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">Nº Processo INPI</th>
                            <th class="px-4 py-3">Data de Concessão</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($propriedades)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">Nenhuma propriedade cadastrada.</td></tr>
                        <?php else: ?>
                        <?php foreach ($propriedades as $pi): ?>
                            <?php
                                $statusClass = match(strtolower($pi['statusPropriedadeIntelectual'])) {
                                    'deferido'   => 'badge-deferido',
                                    'indeferido' => 'badge-indeferido',
                                    'arquivado'  => 'badge-arquivado',
                                    default      => 'badge-pendente',
                                };
                            ?>
                            <tr>
                                <td class="px-4 py-3 align-middle fw-semibold"><?= htmlspecialchars($pi['numeroProcessoInpiPropriedadeIntelectual']) ?></td>
                                <td class="px-4 py-3 align-middle"><?= $pi['dataConcessaoPropriedadeIntelectual'] ? date('d/m/Y', strtotime($pi['dataConcessaoPropriedadeIntelectual'])) : '—' ?></td>
                                <td class="px-4 py-3 align-middle">
                                    <span class="badge-status <?= $statusClass ?>"><?= htmlspecialchars($pi['statusPropriedadeIntelectual']) ?></span>
                                </td>
                                <td class="px-4 py-3 align-middle text-end">
                                    <a href="<?= URL_BASE ?>/propriedades/ver?id=<?= $pi['idPropriedadeIntelectual'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> Ver</a>
                                    <a href="<?= URL_BASE ?>/propriedades/editar?id=<?= $pi['idPropriedadeIntelectual'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                    <a href="<?= URL_BASE ?>/propriedades/excluir?id=<?= $pi['idPropriedadeIntelectual'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Excluir esta propriedade?')"><i class="bi bi-trash"></i></a>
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
</body></html>
