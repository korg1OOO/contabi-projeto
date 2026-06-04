<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login • Contabi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= URL_BASE_CSS ?>/style.css">
    <style>
        body { background: #1a1f36; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { width: 100%; max-width: 400px; border-radius: 16px; border: none; }
        .btn-login { background: #7c6ff7; border: none; font-weight: 600; padding: .8rem; }
        .btn-login:hover { background: #6558e0; }
    </style>
</head>
<body>
    <div class="card login-card shadow-lg">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <i class="bi bi-c-circle-fill text-primary" style="font-size: 3rem;"></i>
                <h3 class="mt-2 fw-bold">Contabi</h3>
                <p class="text-muted small">Gestão de Propriedade Intelectual</p>
            </div>

            <?php if (isset($erros)): ?>
                <div class="alert alert-danger d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <div><?= is_array($erros) ? implode('<br>', $erros) : $erros ?></div>
                </div>
            <?php endif; ?>

            <form action="<?= URL_BASE ?>/logar" method="post">
                <div class="mb-3">
                    <label class="form-label small fw-bold">E-mail</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" name="email" placeholder="nome@exemplo.com" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Senha</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" name="senha" placeholder="Sua senha" required>
                    </div>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-login text-white">Entrar <i class="bi bi-arrow-right ms-2"></i></button>
                </div>
            </form>

            <hr class="my-3">
            <p class="text-center text-muted small mb-0">
                Não tem conta? <a href="<?= URL_BASE ?>/usuarios/cadastrar" class="text-primary fw-semibold">Criar conta</a>
            </p>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
