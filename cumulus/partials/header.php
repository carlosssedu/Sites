<?php
// partial header: apenas a navbar (sem <html>/<head>/<body>)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    // garante que $_SESSION['tema'] e $_SESSION['idioma'] existam
    require_once __DIR__ . '/../load_user_config.php';
}

if (isset($_SESSION['idioma'])) {
    $lang = require __DIR__ . "/../lang/" . $_SESSION['idioma'] . ".php";
} else {
    $lang = require __DIR__ . "/../lang/pt.php";
}

// Garantir helper de tradução disponível (t()) para pages que usam t()
if (!function_exists('t')) {
    if (file_exists(__DIR__ . '/../lib/i18n.php')) {
        require_once __DIR__ . '/../lib/i18n.php';
        // carrega o arquivo de idioma global se não carregado
        load_lang_into_global();
    }
}

// Helper para mapear lang do HTML
$htmlLang = 'pt-BR';
if (isset($_SESSION['idioma'])) {
    if ($_SESSION['idioma'] === 'en') $htmlLang = 'en';
    elseif ($_SESSION['idioma'] === 'es') $htmlLang = 'es';
}
?>

<!-- Navigation Bar (partial) -->
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand" href="/cumulus/home.php">
            <i class="fas fa-cloud"></i> CUMULUS
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php if (!empty($_SESSION['usuario_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/cumulus/home.php">
                            <i class="fas fa-home"></i> <?php echo $lang['home'] ?? 'Home'; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/cumulus/favoritos.php">
                            <i class="fas fa-heart"></i> <?php echo $lang['favoritos'] ?? 'Favoritos'; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/cumulus/alertas.php">
                            <i class="fas fa-bell"></i> <?php echo $lang['alertas'] ?? 'Alertas'; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/cumulus/localizacoes.php">
                            <i class="fas fa-map-marker-alt"></i> <?php echo $lang['localizacoes'] ?? 'Localizações'; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/cumulus/chatbot.php">
                            <i class="fas fa-comments"></i> <?php echo $lang['assistente'] ?? 'Assistente'; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/cumulus/config_usuario.php">
                            <i class="fas fa-cog"></i> <?php echo $lang['configuracoes'] ?? 'Configurações'; ?>
                        </a>
                    </li>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/cumulus/admin/dashboard.php">
                            <i class="fas fa-tachometer-alt"></i> <?php echo $lang['admin'] ?? 'Admin'; ?>
                        </a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['usuario_nome'] ?? ''); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="/cumulus/perfil.php"><?php echo $lang['perfil'] ?? 'Meu Perfil'; ?></a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="/cumulus/logout.php"><?php echo $lang['sair'] ?? 'Sair'; ?></a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/cumulus/login.php">
                            <i class="fas fa-sign-in-alt"></i> <?php echo $lang['login'] ?? 'Login'; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/cumulus/cadastro.php">
                            <i class="fas fa-user-plus"></i> <?php echo $lang['cadastro'] ?? 'Cadastro'; ?>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Script: aplica tema globalmente e define <html>.lang se necessário -->
<script>
    (function(){
        try {
            var tema = "<?php echo addslashes($_SESSION['tema'] ?? 'light'); ?>";
            var lang = "<?php echo addslashes($htmlLang); ?>";
            // define atributo lang do documento
            if (document && document.documentElement) document.documentElement.lang = lang;

            function applyDark() {
                if (!document.body) return;
                document.body.classList.add('bg-dark','text-white');
                var nav = document.querySelector('.navbar');
                if (nav) {
                    nav.classList.remove('navbar-light','bg-light');
                    nav.classList.add('navbar-dark','bg-dark');
                }
                // ajustar cabeçalhos de cards que usam bg-* para melhor contraste
                document.querySelectorAll('.card-header').forEach(function(h){
                    // se tiver classe bg-primary/ bg-info / bg-danger etc, mantemos texto branco
                    h.classList.add('text-white');
                });
            }

            if (tema === 'dark') {
                if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', applyDark);
                else applyDark();
            }
        } catch (e) {
            console && console.warn && console.warn('Theme apply failed', e);
        }
    })();
</script>

<main class="container-fluid">
