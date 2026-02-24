<?php
/**
 * sobre.php
 * Página de informações sobre o projeto
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// carregar configurações do usuário e helper de i18n
require_once __DIR__ . '/load_user_config.php';
require_once __DIR__ . '/lib/i18n.php';

// define atributo html lang corretamente
$htmlLang = 'pt-BR';
if (isset($_SESSION['idioma'])) {
    if ($_SESSION['idioma'] === 'en') $htmlLang = 'en';
    elseif ($_SESSION['idioma'] === 'es') $htmlLang = 'es';
}
load_lang_into_global();
?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($htmlLang); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(t('about_title','Sobre')); ?> - CUMULUS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="Home.css">
</head>
<body>
    <?php include 'partials/header.php'; ?>
    
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="mb-4 text-center"><i class="fas fa-cloud"></i> CUMULUS</h1>
                <p class="text-center text-muted h5 mb-5"><?php echo t('about_subtitle', 'Seu guia para o clima'); ?></p>
                
                <!-- Sobre o Projeto -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle"></i> <?php echo t('about_project', 'Sobre o Projeto'); ?></h5>
                    </div>
                    <div class="card-body">
                        <p>
                            <?php echo t('about_description', 'CUMULUS é um aplicativo web inovador de previsão do tempo que oferece informações climáticas precisas e em tempo real, com alertas personalizados e um assistente inteligente baseado em IA.'); ?>
                        </p>
                        <p>
                            <?php echo t('about_description2', 'Com CUMULUS, você nunca será pego de surpresa pelo clima. Tenha previsões confiáveis, alertas instantâneos sobre mudanças bruscas no clima e um mapa interativo que coloca o controle do tempo nas suas mãos.'); ?>
                        </p>
                    </div>
                </div>
                
                <!-- Recursos Principais -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-star"></i> <?php echo t('main_features', 'Recursos Principais'); ?></h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <i class="fas fa-map text-primary"></i> <strong><?php echo t('feature_map', 'Mapa Interativo'); ?></strong> - <?php echo t('feature_map_desc', 'Visualize condições climáticas em tempo real'); ?>
                            </li>
                            <li class="list-group-item">
                                <i class="fas fa-search text-info"></i> <strong><?php echo t('feature_search', 'Busca Avançada'); ?></strong> - <?php echo t('feature_search_desc', 'Pesquise qualquer localização em até 3 segundos'); ?>
                            </li>
                            <li class="list-group-item">
                                <i class="fas fa-bell text-warning"></i> <strong><?php echo t('feature_alerts', 'Alertas Personalizados'); ?></strong> - <?php echo t('feature_alerts_desc', 'Configure regras para receber notificações'); ?>
                            </li>
                            <li class="list-group-item">
                                <i class="fas fa-calendar text-danger"></i> <strong><?php echo t('feature_forecast', 'Previsão de 7 Dias'); ?></strong> - <?php echo t('feature_forecast_desc', 'Planeje com confiança'); ?>
                            </li>
                            <li class="list-group-item">
                                <i class="fas fa-heart text-danger"></i> <strong><?php echo t('feature_favorites', 'Favoritos'); ?></strong> - <?php echo t('feature_favorites_desc', 'Salve seus locais preferidos'); ?>
                            </li>
                            <li class="list-group-item">
                                <i class="fas fa-robot text-secondary"></i> <strong><?php echo t('feature_ai', 'Assistente IA'); ?></strong> - <?php echo t('feature_ai_desc', 'Faça perguntas sobre o clima'); ?>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Equipe de Desenvolvimento -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-users"></i> <?php echo t('dev_team', 'Equipe de Desenvolvimento'); ?></h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li><i class="fas fa-user-circle"></i> Eduardo Henrique Chechin Teixeira</li>
                            <li><i class="fas fa-user-circle"></i> Carlos Eduardo Aguiar Sacerdote</li>
                            <li><i class="fas fa-user-circle"></i> Gabriel Mendes da Silva Cardin</li>
                            <li><i class="fas fa-user-circle"></i> Gabriel Ruffato Prestes</li>
                            <li><i class="fas fa-user-circle"></i> Gustavo Fagundes de Amorim</li>
                        </ul>
                    </div>
                </div>
                
                <!-- Tecnologias -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0"><i class="fas fa-code"></i> <?php echo t('technologies', 'Tecnologias Utilizadas'); ?></h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6><?php echo htmlspecialchars(t('backend','Backend')); ?></h6>
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-check"></i> PHP 8.1+</li>
                                    <li><i class="fas fa-check"></i> MySQL/MariaDB</li>
                                    <li><i class="fas fa-check"></i> OpenWeatherMap API</li>
                                    <li><i class="fas fa-check"></i> Ollama (IA)</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6><?php echo htmlspecialchars(t('frontend','Frontend')); ?></h6>
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-check"></i> HTML5</li>
                                    <li><i class="fas fa-check"></i> CSS3 / Bootstrap 5</li>
                                    <li><i class="fas fa-check"></i> JavaScript</li>
                                    <li><i class="fas fa-check"></i> Leaflet.js (Mapas)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Contato -->
                <div class="card shadow-sm">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars(t('contact_title','Contato')); ?></h5>
                    </div>
                    <div class="card-body">
                        <p>
                            <?php echo t('contact_text','Para dúvidas, sugestões ou reportar problemas, entre em contato através de:'); ?>
                        </p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-envelope"></i> <a href="mailto:contato@cumulus.app"><?php echo htmlspecialchars(t('contact_email_label','Email')); ?>: contato@cumulus.app</a></li>
                            <li><i class="fas fa-globe"></i> <a href="https://cumulus.app" target="_blank"><?php echo htmlspecialchars(t('contact_website_label','Website')); ?>: www.cumulus.app</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'partials/footer.php'; ?>
