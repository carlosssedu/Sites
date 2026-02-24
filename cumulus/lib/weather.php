<?php



function get_weather_data($lat, $lon, $unit = 'C', $api_key = null, $lang = null) {
    if ($api_key === null) {
        $api_key = 'cdda28c3ec1aa80e3749c9c97e824b65';
    }

    // Determina o idioma a ser usado na API: parâmetro > sessão > padrão 'pt'
    if ($lang === null) {
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        $lang = $_SESSION['idioma'] ?? 'pt';
    }

    // Mapeia as siglas internas para os códigos suportados pelo OpenWeatherMap
    $lang_map = [
        'pt' => 'pt_br',
        'pt_br' => 'pt_br',
        'en' => 'en',
        'es' => 'es'
    ];
    $api_lang = $lang_map[$lang] ?? 'pt_br';

    $unit = strtoupper($unit); // Garante que a unidade seja maiúscula
    $unit_param = ($unit === 'F') ? 'imperial' : 'metric'; // OpenWeatherMap units
    
    $start_time = microtime(true);
    
    $base_url = 'https://api.openweathermap.org/data/2.5/';
    $params = http_build_query([
        'lat' => $lat,
        'lon' => $lon,
        'appid' => $api_key,
        'units' => $unit_param,
        'lang' => $api_lang
    ]);
    
    $current_url = $base_url . 'weather?' . $params;
    $forecast_url = $base_url . 'forecast?' . $params;
    
    $options = [
        'http' => [
            'method' => 'GET',
            'header' => "User-Agent: CumulusApp/1.0\r\n",
            'timeout' => 6
        ]
    ];
    
    $context = stream_context_create($options);
    
    $current_data = @file_get_contents($current_url, false, $context);
    $forecast_data = @file_get_contents($forecast_url, false, $context);
    
    $duration_ms = (int)((microtime(true) - $start_time) * 1000);
    
    if ($current_data === false || $forecast_data === false) {
        return [
            'ok' => false,
            'error' => 'WEATHER_SERVICE_DOWN',
            'duration_ms' => $duration_ms
        ];
    }
    
    $current = json_decode($current_data, true);
    $forecast = json_decode($forecast_data, true);
    
    return [
        'unit' => $unit,
        'ok' => true,
        'current' => $current,
        'forecast' => $forecast,
        'duration_ms' => $duration_ms
    ];
}


function format_weather_display($weather_data) {
    if (!$weather_data['ok'] || !isset($weather_data['current'])) {
        // use translation helper if available
        if (file_exists(__DIR__ . '/i18n.php')) {
            require_once __DIR__ . '/i18n.php';
            return '<div class="alert alert-warning">' . htmlspecialchars(t('weather_unavailable','Dados de clima indisponíveis')) . '</div>';
        }
        return '<div class="alert alert-warning">Dados de clima indisponíveis</div>';
    }
    
    $current = $weather_data['current'];
    $forecast = $weather_data['forecast'] ?? [];
    // unidade retornada por get_weather_data
    $unit = isset($weather_data['unit']) ? strtoupper($weather_data['unit']) : 'C';
    
    $html = '<div class="weather-info">';
    
    // allow translations for headings
    $current_heading = 'Condições Atuais';
    $label_temp = 'Temperatura';
    $label_feels = 'Sensação';
    $label_humidity = 'Umidade';
    $label_condition = 'Condição';
    if (file_exists(__DIR__ . '/i18n.php')) {
        require_once __DIR__ . '/i18n.php';
        $current_heading = t('current_conditions','Condições Atuais');
        $label_temp = t('temperatura','Temperatura');
        $label_feels = t('sensation_label','Sensação');
        $label_humidity = t('humidade_label','Umidade');
        $label_condition = t('condicao_label','Condição');
    }

    if (isset($current['main'])) {
        $temp = $current['main']['temp'] ?? 'N/A';
        $humidity = $current['main']['humidity'] ?? 'N/A';
        $feels_like = $current['main']['feels_like'] ?? 'N/A';
        $description = $current['weather'][0]['description'] ?? 'N/A';
        
        $html .= '<div class="current-weather">';
        $html .= '<h6>' . htmlspecialchars($current_heading) . '</h6>';
        $html .= '<p><strong>' . htmlspecialchars($label_temp) . ':</strong> ' . $temp . '°' . $unit . '</p>';
        $html .= '<p><strong>' . htmlspecialchars($label_feels) . ':</strong> ' . $feels_like . '°' . $unit . '</p>';
        $html .= '<p><strong>' . htmlspecialchars($label_humidity) . ':</strong> ' . $humidity . '%</p>';
        $html .= '<p><strong>' . htmlspecialchars($label_condition) . ':</strong> ' . ucfirst($description) . '</p>';
        $html .= '</div>';
    }
    
    
    if (isset($forecast['list']) && count($forecast['list']) > 0) {
        $html .= '<div class="forecast mt-3">';
        $html .= '<h6>Previsão (Próximas 24h)</h6>';
        $html .= '<div class="row">';
        
        $count = 0;
        foreach ($forecast['list'] as $item) {
            if ($count >= 8) break; // 8 períodos = 24 horas
            
            $time = date('H:i', strtotime($item['dt_txt']));
            $temp = $item['main']['temp'] ?? 'N/A';
            $description = $item['weather'][0]['main'] ?? 'N/A';
            
            $html .= '<div class="col-3">';
            $html .= '<small><strong>' . $time . '</strong></small><br>';
            $html .= '<small>' . $temp . '°' . $unit . '</small><br>';
            $html .= '<small>' . $description . '</small>';
            $html .= '</div>';
            
            $count++;
        }
        
        $html .= '</div>';
        $html .= '</div>';
    }
    
    $html .= '</div>';
    
    return $html;
}


function get_location_by_name($query) {
    $url = 'https://nominatim.openstreetmap.org/search?q=' . urlencode($query) . '&format=json&limit=5';
    
    $options = [
        'http' => [
            'method' => 'GET',
            'header' => "User-Agent: CumulusApp/1.0\r\n",
            'timeout' => 5
        ]
    ];
    
    $context = stream_context_create($options);
    $response = @file_get_contents($url, false, $context);
    
    if ($response === false) {
        return [];
    }
    
    return json_decode($response, true) ?? [];
}


function save_forecast($mysqli, $local_id, $forecast_data) {
    if (!isset($forecast_data['list']) || !is_array($forecast_data['list'])) {
        return false;
    }
    
    
    $stmt = $mysqli->prepare("DELETE FROM previsoes WHERE local_id = ?");
    if ($stmt) {
        $stmt->bind_param('i', $local_id);
        $stmt->execute();
        $stmt->close();
    }
    
    
    $stmt = $mysqli->prepare(
        "INSERT INTO previsoes (local_id, data_hora, temp_c, umidade, condicao, raw) 
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    
    if (!$stmt) {
        return false;
    }
    
    foreach ($forecast_data['list'] as $item) {
        $data_hora = $item['dt_txt'] ?? null;
        $temp_c = $item['main']['temp'] ?? null;
        $umidade = $item['main']['humidity'] ?? null;
        $condicao = $item['weather'][0]['main'] ?? null;
        $raw_json = json_encode($item);
        
        $stmt->bind_param('isiiis', $local_id, $data_hora, $temp_c, $umidade, $condicao, $raw_json);
        $stmt->execute();
    }
    
    $stmt->close();
    return true;
}
?>
