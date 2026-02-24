<?php
// Simple i18n helper. Usage: t('key', 'Default')
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

function load_lang_into_global() {
    global $lang;
    if (isset($lang) && is_array($lang)) return;

    // Ensure session has idioma
    $idioma = 'pt';
    if (isset($_SESSION['idioma'])) {
        $idioma = $_SESSION['idioma'];
    } else {
        // try to load user config if available
        $cfgPath = __DIR__ . '/../load_user_config.php';
        if (file_exists($cfgPath)) {
            @include_once $cfgPath;
            $idioma = $_SESSION['idioma'] ?? $idioma;
        }
    }

    $langFile = __DIR__ . '/../lang/' . $idioma . '.php';
    if (file_exists($langFile)) {
        $lang = require $langFile;
    } else {
        $lang = require __DIR__ . '/../lang/pt.php';
    }
}

function t($key, $default = '') {
    global $lang;
    if (!isset($lang) || !is_array($lang)) {
        load_lang_into_global();
    }
    if (isset($lang[$key])) return $lang[$key];
    if ($default !== '') return $default;
    return $key;
}

?>
