<?php
/**
 * privacidade.php
 * Página de política de privacidade
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// load user config and translations
require_once 'load_user_config.php';
require_once 'lib/i18n.php';
load_lang_into_global();
?>
<!DOCTYPE html>
<?php
// determine html lang attribute
$idioma = $_SESSION['idioma'] ?? 'pt';
$htmlLang = 'pt-BR';
if (!empty($idioma)) {
    if ($idioma === 'pt') {
        $htmlLang = 'pt-BR';
    } elseif ($idioma === 'en') {
        $htmlLang = 'en';
    } elseif ($idioma === 'es') {
        $htmlLang = 'es';
    }
}
?>
<html lang="<?php echo htmlspecialchars($htmlLang); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(t('privacy_title','Política de Privacidade')); ?> - CUMULUS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="Home.css">
</head>
<body>
    <?php include 'partials/header.php'; ?>
    
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="mb-4"><i class="fas fa-shield-alt"></i> <?php echo htmlspecialchars(t('privacy_title','Política de Privacidade')); ?></h1>
                
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5><?php echo htmlspecialchars(t('privacy_intro_heading','1. Introdução')); ?></h5>
                        <p><?php echo htmlspecialchars(t('privacy_intro','Esta página informa você sobre nossas políticas de coleta, uso e divulgação de dados pessoais quando você usa nosso serviço.')); ?></p>
                        
                        <h5 class="mt-4"><?php echo htmlspecialchars(t('privacy_collection_heading','2. Coleta de Dados')); ?></h5>
                        <p><?php echo htmlspecialchars(t('privacy_collection_intro','Coletamos vários tipos de informações para fins diversos:')); ?></p>
                        <ul>
                            <li><?php echo t('privacy_li_account'); ?></li>
                            <li><?php echo t('privacy_li_location'); ?></li>
                            <li><?php echo t('privacy_li_usage'); ?></li>
                            <li><?php echo t('privacy_li_technical'); ?></li>
                        </ul>
                        
                        <h5 class="mt-4"><?php echo htmlspecialchars(t('privacy_usage_heading','3. Uso dos Dados')); ?></h5>
                        <p><?php echo htmlspecialchars(t('privacy_usage_intro','Os dados coletados são usados para:')); ?></p>
                        <ul>
                            <li><?php echo htmlspecialchars(t('privacy_usage_li_1','Fornecer e manter o serviço')); ?></li>
                            <li><?php echo htmlspecialchars(t('privacy_usage_li_2','Notificá-lo sobre mudanças no serviço')); ?></li>
                            <li><?php echo htmlspecialchars(t('privacy_usage_li_3','Permitir que você participe de recursos interativos')); ?></li>
                            <li><?php echo htmlspecialchars(t('privacy_usage_li_4','Melhorar e otimizar o serviço')); ?></li>
                            <li><?php echo htmlspecialchars(t('privacy_usage_li_5','Monitorar o uso do serviço')); ?></li>
                        </ul>
                        
                        <h5 class="mt-4"><?php echo htmlspecialchars(t('privacy_security_heading','4. Segurança dos Dados')); ?></h5>
                        <p><?php echo htmlspecialchars(t('privacy_security_text','A segurança de seus dados é importante para nós. Usamos criptografia SSL/TLS para proteger dados em trânsito e senhas são armazenadas com hash seguro. No entanto, nenhum método de transmissão pela Internet ou armazenamento eletrônico é 100% seguro.')); ?></p>
                        
                        <h5 class="mt-4"><?php echo htmlspecialchars(t('privacy_sharing_heading','5. Compartilhamento de Dados')); ?></h5>
                        <p><?php echo htmlspecialchars(t('privacy_sharing_text','Não compartilhamos seus dados pessoais com terceiros, exceto:')); ?></p>
                        <ul>
                            <li><?php echo htmlspecialchars(t('privacy_sharing_li_1','Com provedores de serviço que nos auxiliam na operação do site')); ?></li>
                            <li><?php echo htmlspecialchars(t('privacy_sharing_li_2','Quando obrigados por lei')); ?></li>
                            <li><?php echo htmlspecialchars(t('privacy_sharing_li_3','Para proteger nossos direitos e segurança')); ?></li>
                        </ul>
                        
                        <h5 class="mt-4"><?php echo htmlspecialchars(t('privacy_cookies_heading','6. Cookies')); ?></h5>
                        <p><?php echo htmlspecialchars(t('privacy_cookies_text','Usamos cookies para manter sua sessão de login ativa e melhorar sua experiência. Você pode controlar o uso de cookies através das configurações do seu navegador.')); ?></p>
                        
                        <h5 class="mt-4"><?php echo htmlspecialchars(t('privacy_rights_heading','7. Seus Direitos')); ?></h5>
                        <p><?php echo htmlspecialchars(t('privacy_rights_text','Você tem o direito de:')); ?></p>
                        <ul>
                            <li><?php echo htmlspecialchars(t('privacy_rights_li_1','Acessar seus dados pessoais')); ?></li>
                            <li><?php echo htmlspecialchars(t('privacy_rights_li_2','Corrigir dados imprecisos')); ?></li>
                            <li><?php echo htmlspecialchars(t('privacy_rights_li_3','Solicitar a exclusão de seus dados')); ?></li>
                            <li><?php echo htmlspecialchars(t('privacy_rights_li_4','Exportar seus dados')); ?></li>
                        </ul>
                        
                        <h5 class="mt-4"><?php echo htmlspecialchars(t('privacy_contact_heading','8. Contato')); ?></h5>
                        <p>
                            <?php echo htmlspecialchars(t('privacy_contact_text','Se você tiver dúvidas sobre esta Política de Privacidade, entre em contato conosco em:')); ?>
                            <br><a href="mailto:<?php echo htmlspecialchars(t('privacy_contact_email','privacidade@cumulus.app')); ?>"><?php echo htmlspecialchars(t('privacy_contact_email','privacidade@cumulus.app')); ?></a>
                        </p>
                        
                        <p class="text-muted mt-4">
                            <small><?php echo htmlspecialchars(sprintf(t('privacy_last_updated','Última atualização: %s'), date('d/m/Y'))); ?></small>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'partials/footer.php'; ?>
