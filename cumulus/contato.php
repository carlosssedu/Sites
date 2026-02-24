<?php
/**
 * contato.php
 * Página de contato
 */

require 'config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $assunto = $_POST['assunto'] ?? '';
    $mensagem = $_POST['mensagem'] ?? '';
    
    if ($nome && $email && $assunto && $mensagem) {
        // Aqui você poderia enviar um email
        // Por enquanto, apenas salvamos uma mensagem de sucesso
    $message = '<div class="alert alert-success"><i class="fas fa-check"></i> ' . htmlspecialchars(t('contato_success_message','Mensagem enviada com sucesso! Entraremos em contato em breve.')) . '</div>';
    } else {
    $message = '<div class="alert alert-danger"><i class="fas fa-exclamation"></i> ' . htmlspecialchars(t('contato_error_fill_fields','Por favor, preencha todos os campos.')) . '</div>';
    }
}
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
    <?php require_once 'load_user_config.php'; ?>
    <?php require_once 'lib/i18n.php'; load_lang_into_global(); ?>
    <title><?php echo htmlspecialchars(t('contato_title','Contato - CUMULUS')); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="Home.css">
</head>
<body>
    <?php include 'partials/header.php'; ?>
    
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="mb-4 text-center"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars(t('contato_header','Entre em Contato')); ?></h1>

                <?php echo $message; ?>

                <div class="card shadow-sm">
                    <div class="card-body">
                        <p class="text-muted mb-4">
                            <?php echo htmlspecialchars(t('contato_intro_paragraph','Tem dúvidas ou sugestões? Preencha o formulário abaixo e entraremos em contato em breve.')); ?>
                        </p>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="nome" class="form-label"><?php echo htmlspecialchars(t('label_nome','Nome')); ?></label>
                                <input type="text" class="form-control" id="nome" name="nome" required>
                            </div>
                            
                            <div class="mb-3">
                                    <label for="email" class="form-label"><?php echo htmlspecialchars(t('label_email','Email')); ?></label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            
                            <div class="mb-3">
                                    <label for="assunto" class="form-label"><?php echo htmlspecialchars(t('contato_label_assunto','Assunto')); ?></label>
                                    <select class="form-select" id="assunto" name="assunto" required>
                                        <option value=""><?php echo htmlspecialchars(t('contato_select_placeholder','Selecione um assunto...')); ?></option>
                                        <option value="sugestao"><?php echo htmlspecialchars(t('contato_option_sugestao','Sugestão')); ?></option>
                                        <option value="problema"><?php echo htmlspecialchars(t('contato_option_problema','Problema')); ?></option>
                                        <option value="duvida"><?php echo htmlspecialchars(t('contato_option_duvida','Dúvida')); ?></option>
                                        <option value="outro"><?php echo htmlspecialchars(t('contato_option_outro','Outro')); ?></option>
                                    </select>
                            </div>
                            
                            <div class="mb-3">
                                    <label for="mensagem" class="form-label"><?php echo htmlspecialchars(t('label_mensagem','Mensagem')); ?></label>
                                <textarea class="form-control" id="mensagem" name="mensagem" rows="5" required></textarea>
                            </div>
                            
                            <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-paper-plane"></i> <?php echo htmlspecialchars(t('contato_send_button','Enviar Mensagem')); ?>
                                    </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Informações de Contato -->
                <div class="row mt-5">
                    <div class="col-md-4">
                        <div class="card text-center shadow-sm">
                            <div class="card-body">
                                <h5><i class="fas fa-envelope text-primary"></i></h5>
                                <h6><?php echo htmlspecialchars(t('contact_email_label','Email')); ?></h6>
                                <p class="text-muted"><a href="mailto:contato@cumulus.app">contato@cumulus.app</a></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card text-center shadow-sm">
                            <div class="card-body">
                                <h5><i class="fas fa-phone text-success"></i></h5>
                                <h6><?php echo htmlspecialchars(t('contact_card_phone_label','Telefone')); ?></h6>
                                <p class="text-muted">(11) 9999-9999</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card text-center shadow-sm">
                            <div class="card-body">
                                <h5><i class="fas fa-map-marker-alt text-danger"></i></h5>
                                <h6><?php echo htmlspecialchars(t('contact_card_location_label','Localização')); ?></h6>
                                <p class="text-muted">São Paulo, Brasil</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'partials/footer.php'; ?>
