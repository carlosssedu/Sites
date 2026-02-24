<?php
// search_proxy.php — proxy Nominatim → sempre retorna JSON

error_reporting(E_ALL);
ini_set('display_errors', 0);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require __DIR__ . '/config.php';


header('Content-Type: application/json; charset=utf-8');

try {
    // 🔹 Mantém a mesma forma de capturar lat/lon que o api_clima.php usa
    $lat = isset($_GET['lat']) ? (float)$_GET['lat'] : null;
    $lon = isset($_GET['lon']) ? (float)$_GET['lon'] : null;

    // 🔹 NOVO: captura da pesquisa (q) igual forma de coordenadas
    //  1. Tenta por GET (como antes)
    //  2. Se não existir, tenta por POST
    //  3. Se não existir, tenta corpo JSON
    //  4. Se ainda não existir, tenta $_SESSION['q'] (caso o sistema salve lá)
    $q = '';
    if (isset($_GET['q'])) {
        $q = trim($_GET['q']);
    } elseif (isset($_POST['q'])) {
        $q = trim($_POST['q']);
    } else {
        $raw = json_decode(file_get_contents('php://input'), true);
        if (is_array($raw) && isset($raw['q'])) {
            $q = trim($raw['q']);
        } elseif (isset($_SESSION['q'])) {
            $q = trim($_SESSION['q']);
        }
    }

    // 🔹 Validação de parâmetros
    if ($q === '' && ($lat === null || $lon === null)) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'MISSING_PARAMS']);
        exit;
    }

    // Se veio parâmetro de busca textual (q) -> faz geocoding via Nominatim
    if ($q !== '') {
        $url = "https://nominatim.openstreetmap.org/search?" .
            http_build_query([
                'q' => $q,
                'format' => 'json',
                'addressdetails' => 1,
                'limit' => 10
            ]);

        $opts = [
            'http' => [
                'method'  => 'GET',
                'header'  => "User-Agent: CumulusApp/1.0 (email@exemplo.com)\r\n",
                'timeout' => 5
            ]
        ];
        $ctx = stream_context_create($opts);
        $raw = @file_get_contents($url, false, $ctx);

        if ($raw === false) {
            http_response_code(502);
            echo json_encode(['ok' => false, 'error' => 'GEOCODER_DOWN']);
            exit;
        }

        // Retorna os resultados do geocoder
        echo json_encode(['ok' => true, 'data' => json_decode($raw, true)], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Se veio lat/lon -> retorna dados de clima (JSON)
    if ($lat !== null && $lon !== null) {
        // carrega helper de clima
        require_once __DIR__ . '/lib/weather.php';
        // carrega config de sessão para obter unidade (se existir)
        require_once __DIR__ . '/load_user_config.php';

    $unit = $_SESSION['unidade_temp'] ?? ($_SESSION['unidade'] ?? 'C');
        // normalize: aceita 'C' ou 'F'
        $unit = strtoupper(substr($unit,0,1));

    // idioma atual (se houver)
    $idioma = $_SESSION['idioma'] ?? 'pt';

    $weather = get_weather_data($lat, $lon, $unit, null, $idioma);
        if (!$weather['ok']) {
            http_response_code(502);
            echo json_encode(['ok' => false, 'error' => $weather['error'] ?? 'WEATHER_DOWN']);
            exit;
        }

        echo json_encode(['ok' => true, 'data' => $weather], JSON_UNESCAPED_UNICODE);
        exit;
    }

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'SERVER_ERROR', 'message' => $e->getMessage()]);
}
?>
