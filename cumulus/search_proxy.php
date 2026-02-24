<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

try {
    // ✅ Aceitar tanto 'q' quanto 'query' (compatível com o home.php)
    $query = isset($_GET['query']) ? trim($_GET['query']) : (isset($_GET['q']) ? trim($_GET['q']) : '');

    if (empty($query)) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'MISSING_QUERY']);
        exit;
    }

    // API do Nominatim (OpenStreetMap)
    $url = "https://nominatim.openstreetmap.org/search?format=json&limit=5&q=" . urlencode($query);

    $opts = [
        "http" => [
            "header" => "User-Agent: CumulusApp/1.0\r\n"
        ]
    ];
    $context = stream_context_create($opts);
    $response = @file_get_contents($url, false, $context);

    if ($response === false) {
        http_response_code(502);
        echo json_encode(['ok' => false, 'error' => 'API_UNAVAILABLE']);
        exit;
    }

    echo $response;

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'SERVER_ERROR', 'message' => $e->getMessage()]);
}
?>
