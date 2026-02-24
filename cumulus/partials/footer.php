    </main>

    <?php
    // Garantir que helper de tradução esteja disponível quando o partial for incluído
    if (session_status() === PHP_SESSION_NONE) {
        @session_start();
    }
    if (!function_exists('t')) {
        require_once __DIR__ . "/../lib/i18n.php";
        // carrega $lang global se necessário
        load_lang_into_global();
    }

    // Footer
    ?>

    <!-- Footer -->
    <footer class="bg-light border-top mt-5 py-4">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="fas fa-cloud"></i> CUMULUS</h5>
                    <p class="text-muted"><?php echo t('about_subtitle', 'Seu guia para o clima'); ?></p>
                </div>
                <div class="col-md-4">
                    <h6><?php echo t('footer_resources', 'Recursos'); ?></h6>
                    <ul class="list-unstyled">
                        <li><a href="/cumulus/home.php" class="text-decoration-none"><?php echo t('map_interactive', 'Mapa Interativo'); ?></a></li>
                        <li><a href="/cumulus/alertas.php" class="text-decoration-none"><?php echo t('alertas', 'Alertas'); ?></a></li>
                        <li><a href="/cumulus/chatbot.php" class="text-decoration-none"><?php echo t('assistente', 'Assistente'); ?></a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6><?php echo t('footer_info', 'Informações'); ?></h6>
                    <ul class="list-unstyled">
                        <li><a href="/cumulus/sobre.php" class="text-decoration-none"><?php echo t('nav_about', 'Sobre'); ?></a></li>
                        <li><a href="/cumulus/privacidade.php" class="text-decoration-none"><?php echo t('nav_privacy', 'Privacidade'); ?></a></li>
                        <li><a href="/cumulus/contato.php" class="text-decoration-none"><?php echo t('nav_contact', 'Contato'); ?></a></li>
                    </ul>
                </div>
            </div>
            <hr>
            <div class="text-center text-muted">
                <p><?php echo t('footer_copyright', '&copy; 2025 CUMULUS. Todos os direitos reservados.'); ?></p>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <!-- Custom JS -->
    <script src="/cumulus/assets/main.js"></script>
</body>
</html>
