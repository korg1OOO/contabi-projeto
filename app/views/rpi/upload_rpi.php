<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" sizes="192x192" href="<?= URL_BASE ?>/assets/images/icon-192.png">
    <link rel="icon" type="image/png" sizes="512x512" href="<?= URL_BASE ?>/assets/images/icon-512.png">
    <link rel="shortcut icon" href="<?= URL_BASE ?>/favicon.ico">
    <link rel="apple-touch-icon" href="<?= URL_BASE ?>/assets/images/apple-touch-icon.png">
    <title>Importar RPI • Contabi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= URL_BASE_CSS ?>/style.css">
</head>
<body>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <span class="page-title">Importar Revista da Propriedade Industrial</span>
        <a href="<?= URL_BASE ?>/rpi/listar" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-list-ul"></i> Ver despachos
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-10">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-upload me-2"></i>Importação manual da RPI</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($sucesso)): ?>
                        <div class="alert alert-success"><?= htmlspecialchars($sucesso) ?></div>
                    <?php endif; ?>
                    <?php if (!empty($erro)): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
                    <?php endif; ?>

                    <div class="alert alert-info">
                        Para marcas, envie o ZIP ou XML RM disponibilizado pelo INPI. Os registros oficiais serão indexados para a busca de colidências e os despachos da sua carteira serão associados. Para patentes, envie o ZIP, XML ou TXT da revista.
                    </div>

                    <form method="POST" action="<?= URL_BASE ?>/rpi/importar" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= $this->csrfToken() ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tipo da revista</label>
                                <select name="tipo_revista" class="form-select" required>
                                    <option value="">Selecione</option>
                                    <option value="marcas">Marcas</option>
                                    <option value="patentes">Patentes</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Arquivo oficial</label>
                                <input type="file" name="arquivo_rpi" class="form-control" accept=".zip,.xml,.txt" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Número da revista</label>
                                <input type="text" name="numero_revista" class="form-control" placeholder="Ex.: 2899">
                                <div class="form-text">Opcional quando o arquivo já informa o número.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Data de publicação</label>
                                <input type="date" name="data_publicacao" class="form-control">
                                <div class="form-text">Opcional quando o arquivo já informa a data.</div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-cloud-arrow-up me-1"></i> Importar e processar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
