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
        <span class="page-title">Importar Revista da Propriedade Industrial (RPI)</span>
        <a href="<?= URL_BASE ?>/rpi/listar" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-list-ul"></i> Ver Despachos
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-upload me-2"></i>Upload do Arquivo XML da RPI</h5>
                </div>
                <div class="card-body">

                    <?php if (!empty($sucesso)): ?>
                        <div class="alert alert-success d-flex align-items-center">
                            <i class="bi bi-check-circle-fill me-2 fs-4"></i>
                            <div><?= $sucesso ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($erro)): ?>
                        <div class="alert alert-danger d-flex align-items-center">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-4"></i>
                            <div><?= $erro ?></div>
                        </div>
                    <?php endif; ?>

                    <div class="alert alert-info">
                        <strong>Como obter o arquivo XML:</strong><br>
                        Acesse o site <a href="https://revistas.inpi.gov.br" target="_blank">revistas.inpi.gov.br</a>, 
                        baixe a <strong>Revista da Propriedade Industrial</strong> no formato XML e faça o upload abaixo.
                    </div>

                    <form action="<?= URL_BASE ?>/rpi/importar" method="post" enctype="multipart/form-data">
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Número da Revista</label>
                                <input type="text" name="numero_revista" class="form-control" 
                                       placeholder="Ex: 1234" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Data de Publicação</label>
                                <input type="date" name="data_publicacao" class="form-control" 
                                       value="<?= date('Y-m-d') ?>" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Arquivo XML da RPI</label>
                                <input type="file" name="xml_rpi" class="form-control" 
                                       accept=".xml" required>
                                <div class="form-text">
                                    Selecione o arquivo XML baixado do site do INPI.
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-upload me-2"></i> Importar Despachos
                            </button>
                        </div>
                    </form>

                </div>
            </div>

            <div class="mt-3 text-muted small">
                <i class="bi bi-info-circle"></i> 
                Apenas os despachos referentes aos processos (marcas e patentes) do seu usuário serão importados.
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>