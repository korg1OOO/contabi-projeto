<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard • Contabi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= URL_BASE_CSS ?>/style.css">
</head>
<body>
<?php require_once __DIR__ . '/partials/sidebar.php'; ?>

<div class="main-content">
    <div class="topbar d-flex justify-content-between align-items-center">
        <span class="page-title">Dashboard</span>

        <div class="d-flex align-items-center gap-3">

<div class="dropdown">
    <button class="btn btn-light position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-bell fs-5"></i>
        <?php if (!empty($notificacoes)): ?>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                <?= count($notificacoes) > 9 ? '9+' : count($notificacoes) ?>
            </span>
        <?php endif; ?>
    </button>

    <ul class="dropdown-menu dropdown-menu-end shadow" style="min-width: 320px; max-height: 400px; overflow-y: auto;">
        <li><h6 class="dropdown-header">Notificações</h6></li>

        <?php if (!empty($notificacoes)): ?>
            <?php foreach ($notificacoes as $notif): ?>
                <li>
                    <a class="dropdown-item py-2" href="<?= $notif['link'] ?? '#' ?>">
                        <div class="d-flex">
                            <div class="me-3">
                                <?php if ($notif['tipo'] === 'prazo_critico'): ?>
                                    <i class="bi bi-alarm text-warning fs-5"></i>
                                <?php else: ?>
                                    <i class="bi bi-info-circle text-primary fs-5"></i>
                                <?php endif; ?>
                            </div>
                            <div>
                                <div class="fw-semibold"><?= htmlspecialchars($notif['titulo']) ?></div>
                                <small class="text-muted"><?= htmlspecialchars($notif['mensagem']) ?></small>
                            </div>
                        </div>
                    </a>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li>
                <span class="dropdown-item-text text-muted text-center d-block py-3">
                    Nenhuma notificação no momento.
                </span>
            </li>
        <?php endif; ?>

        <li><hr class="dropdown-divider"></li>
        <li>
            <a class="dropdown-item text-center fw-semibold" href="<?= URL_BASE ?>/prazos">
                Ver todos os prazos
            </a>
        </li>
    </ul>
</div>

            <span class="text-muted">Bem-vindo, <?= htmlspecialchars($usuario['nome']) ?>!</span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-3">
            <a href="<?= URL_BASE ?>/clientes" class="text-decoration-none">
                <div class="card text-center p-3 h-100">
                    <div class="text-primary mb-2"><i class="bi bi-people fs-1"></i></div>
                    <h3 class="mb-0">Clientes</h3>
                    <p class="text-muted small mb-0">Gerenciar carteira de clientes</p>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="<?= URL_BASE ?>/marcas" class="text-decoration-none">
                <div class="card text-center p-3 h-100">
                    <div class="text-success mb-2"><i class="bi bi-tag fs-1"></i></div>
                    <h3 class="mb-0">Marcas</h3>
                    <p class="text-muted small mb-0">Cadastro e controle de marcas</p>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="<?= URL_BASE ?>/patentes" class="text-decoration-none">
                <div class="card text-center p-3 h-100">
                    <div class="text-info mb-2"><i class="bi bi-lightbulb fs-1"></i></div>
                    <h3 class="mb-0">Patentes</h3>
                    <p class="text-muted small mb-0">Gestão de patentes e pedidos</p>
                </div>
            </a>
        </div>

        <?php if ($isAdmin): ?>
            <div class="col-md-3">
                <a href="<?= URL_BASE ?>/usuarios" class="text-decoration-none">
                    <div class="card text-center p-3 h-100 border-primary">
                        <div class="text-primary mb-2"><i class="bi bi-person-gear fs-1"></i></div>
                        <h3 class="mb-0">Usuários</h3>
                        <p class="text-muted small mb-0">Gerenciamento de usuários</p>
                    </div>
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong>Próximos Prazos Críticos</strong>
                    <a href="<?= URL_BASE ?>/prazos" class="btn btn-sm btn-outline-primary">Ver calendário</a>
                </div>
                <div class="card-body">
                    <div class="text-center py-4">
                        <i class="bi bi-calendar-event fs-1 text-muted"></i>
                        <p class="text-muted mt-3 mb-0">Aqui serão exibidos os prazos críticos dos próximos 30 dias.</p>
                        <small class="text-muted">(Funcionalidade em desenvolvimento)</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if ($isAdmin): ?>
        <div class="alert alert-info mt-4">
            <strong>Modo Administrador ativado.</strong> Você tem acesso completo ao sistema.
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>