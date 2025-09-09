<?php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

try {
    $settings = $_SESSION['overlay_settings'] ?? [];
    $custom_headlines = $_SESSION['custom_headlines'] ?? [];
    
    echo json_encode([
        'success' => true,
        'settings' => $settings,
        'custom_headlines' => $custom_headlines,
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