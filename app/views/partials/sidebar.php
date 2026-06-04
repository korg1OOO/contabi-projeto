<nav class="sidebar">
    <div class="brand"><i class="bi bi-c-circle-fill me-2"></i>Contabi</div>

    <div class="nav-section">Principal</div>
    <a href="<?= URL_BASE ?>/propriedades" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], '/propriedades') ? 'active' : '' ?>">
        <i class="bi bi-file-earmark-text"></i> Propriedades
    </a>
    <a href="<?= URL_BASE ?>/clientes" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], '/clientes') ? 'active' : '' ?>">
        <i class="bi bi-people"></i> Clientes
    </a>

    <div class="nav-section">Administração</div>
    <a href="<?= URL_BASE ?>/usuarios" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], '/usuarios') ? 'active' : '' ?>">
        <i class="bi bi-person-gear"></i> Usuários
    </a>

    <div class="mt-auto">
        <a href="<?= URL_BASE ?>/logout" class="nav-link">
            <i class="bi bi-box-arrow-left"></i> Sair
        </a>
    </div>
</nav>
