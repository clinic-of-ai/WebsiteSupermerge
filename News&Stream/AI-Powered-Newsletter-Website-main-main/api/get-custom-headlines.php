<?php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

try {
    $custom_headlines = $_SESSION['custom_headlines'] ?? [];
    

    if (empty($custom_headlines)) {
        $dataFile = __DIR__ . '/../cache/overlay_data.json';
        if (file_exists($dataFile)) {
            $data = json_decode(file_get_contents($dataFile), true);
            if ($data && isset($data['custom_headlines'])) {
                $custom_headlines = $data['custom_headlines'];
                $_SESSION['custom_headlines'] = $custom_headlines;
            }
        }
    }
    
    echo json_encode([
        'success' => true,
        'headlines' => $custom_headlines,
        'count' => count($custom_headlines),
        'timestamp' => date('c')
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'timestamp' => date('c')
    ]);
}
?>
