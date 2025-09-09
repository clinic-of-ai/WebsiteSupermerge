<?php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Invalid JSON data');
    }
    

    if (isset($input['settings'])) {
        $_SESSION['overlay_settings'] = $input['settings'];
    }
    

    if (isset($input['custom_headlines'])) {
        $_SESSION['custom_headlines'] = array_values(array_filter($input['custom_headlines']));
    }
    

    $dataFile = '../cache/overlay_data.json';
    $data = [
        'settings' => $_SESSION['overlay_settings'] ?? [],
        'custom_headlines' => $_SESSION['custom_headlines'] ?? [],
        'last_updated' => date('c')
    ];
    
    if (!is_dir('../cache')) {
        mkdir('../cache', 0755, true);
    }
    
    file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT));
    
    echo json_encode([
        'success' => true,
        'message' => 'Settings saved successfully',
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