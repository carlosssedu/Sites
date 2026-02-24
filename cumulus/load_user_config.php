<?php
require 'config.php';
require_once 'check_login.php';

// Se não estiver logado, não tenta carregar config
if (!is_logged_in()) return;

$usuario_id = get_user_id();

// Buscar configurações do usuário
$stmt = $mysqli->prepare("SELECT idioma, tema, unidade_temp FROM config_usuario WHERE usuario_id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$config = $result->fetch_assoc();
$stmt->close();

// Se não achar, define padrão
$idioma = $config['idioma'] ?? 'pt';
$tema = $config['tema'] ?? 'light';
$unidade_temp = $config['unidade_temp'] ?? 'C';

// Salvar em sessão
$_SESSION['idioma'] = $idioma;
$_SESSION['tema'] = $tema;
$_SESSION['unidade_temp'] = $unidade_temp;
?>