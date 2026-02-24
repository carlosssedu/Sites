<?php
/**
 * lib/analytics.php
 * Funções para logging de pesquisas e análise de dados
 */

/**
 * Log de pesquisa no banco de dados
 */
function log_pesquisa($mysqli, $data = []) {
    $usuario_id = $data['usuario_id'] ?? ($_SESSION['usuario_id'] ?? null);
    $termo = $data['termo'] ?? '';
    $origem = $data['origem'] ?? 'manual';
    $latitude = $data['lat'] ?? null;
    $longitude = $data['lon'] ?? null;
    $resultados = $data['resultados'] ?? 0;
    $sucesso = $data['sucesso'] ?? 1;
    $duracao_ms = $data['duracao_ms'] ?? 0;
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';

    $stmt = $mysqli->prepare(
        "INSERT INTO historico_pesquisas (usuario_id, termo, origem, latitude, longitude, resultados, sucesso, duracao_ms, ip, user_agent) 
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    
    if ($stmt) {
        $stmt->bind_param(
            'issddiiiss',
            $usuario_id,
            $termo,
            $origem,
            $latitude,
            $longitude,
            $resultados,
            $sucesso,
            $duracao_ms,
            $ip,
            $user_agent
        );
        $stmt->execute();
        $stmt->close();
    }
}

/**
 * Log de consulta de clima
 */
function log_consulta($mysqli, $usuario_id, $local_id, $duracao_ms, $sucesso = 1) {
    $stmt = $mysqli->prepare(
        "INSERT INTO logs_consulta (usuario_id, local_id, duracao_ms, sucesso) VALUES (?, ?, ?, ?)"
    );
    
    if ($stmt) {
        $stmt->bind_param('iiii', $usuario_id, $local_id, $duracao_ms, $sucesso);
        $stmt->execute();
        $stmt->close();
    }
}

/**
 * Obter estatísticas de pesquisas do usuário
 */
function get_user_search_stats($mysqli, $usuario_id) {
    $stmt = $mysqli->prepare(
        "SELECT COUNT(*) as total, SUM(CASE WHEN sucesso = 1 THEN 1 ELSE 0 END) as sucessos, 
                AVG(duracao_ms) as duracao_media FROM historico_pesquisas WHERE usuario_id = ?"
    );
    
    if ($stmt) {
        $stmt->bind_param('i', $usuario_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $stats = $result->fetch_assoc();
        $stmt->close();
        return $stats;
    }
    
    return null;
}

/**
 * Obter histórico de pesquisas do usuário
 */
function get_user_search_history($mysqli, $usuario_id, $limit = 20) {
    $stmt = $mysqli->prepare(
        "SELECT * FROM historico_pesquisas WHERE usuario_id = ? ORDER BY criado_em DESC LIMIT ?"
    );
    
    if ($stmt) {
        $stmt->bind_param('ii', $usuario_id, $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        $history = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $history;
    }
    
    return [];
}
?>
