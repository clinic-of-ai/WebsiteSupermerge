<?php
session_start();
require_once 'includes/NewsAPI.php';
require_once 'includes/OpenAI.php';

$default_settings = [
    'show_ticker' => true,
    'show_panel' => true,
    'show_breaking' => true,
    'filter' => 'top',
    'limit' => 5,
    'refresh_rate' => 30,
    'panel_position' => 'right',
    'ticker_position' => 'bottom',
    'ticker_speed' => 60,
    'theme' => 'dark',
    'opacity' => 0.9,
    'font_size' => 'medium',
    'show_timestamps' => true,
    'show_sources' => true,
    'content_mode' => 'auto',
    'use_custom_headlines' => false,

    'mode_settings' => [
        'auto' => [
            'theme' => 'dark',
            'opacity' => 0.9,
            'font_size' => 'medium',
            'panel_position' => 'right',
            'ticker_position' => 'bottom'
        ],
        'manual' => [
            'theme' => 'dark',
            'opacity' => 0.9,
            'font_size' => 'medium',
            'panel_position' => 'right',
            'ticker_position' => 'bottom'
        ],
        'custom_only' => [
            'theme' => 'dark',
            'opacity' => 0.9,
            'font_size' => 'medium',
            'panel_position' => 'right',
            'ticker_position' => 'bottom'
        ],
        'ai_monologue' => [
            'theme' => 'dark',
            'opacity' => 0.9,
            'font_size' => 'medium',
            'panel_position' => 'right',
            'ticker_position' => 'bottom'
        ]
    ]
];

$settings = $_SESSION['overlay_settings'] ?? $default_settings;
$custom_headlines = $_SESSION['custom_headlines'] ?? [];
$monologue_settings = $_SESSION['monologue_settings'] ?? [
    'selected_headline' => null,
    'generated_monologue' => '',
    'image_position' => 'top-right',
    'show_image' => true,
    'monologue_style' => 'modern',
    'monologue_opacity' => 0.9,
    'monologue_background' => 'gradient',
    'monologue_border_style' => 'rounded',
    'monologue_animation' => 'fade',
    'monologue_font' => 'default',
    'monologue_text_color' => '#F1F1F1',
    'monologue_accent_color' => '#8B5CF6'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'save_settings':
            $content_mode = $_POST['content_mode'] ?? 'auto';
            $settings['content_mode'] = $content_mode;
            

            if (!isset($settings['mode_settings'][$content_mode])) {
                $settings['mode_settings'][$content_mode] = $default_settings['mode_settings'][$content_mode];
            }
            

            foreach ($default_settings['mode_settings'][$content_mode] as $key => $default_value) {
                if (isset($_POST[$key])) {
                    $value = $_POST[$key];
                    if (in_array($key, ['show_ticker', 'show_panel', 'show_breaking', 'show_timestamps', 'show_sources', 'use_custom_headlines'])) {
                        $settings['mode_settings'][$content_mode][$key] = filter_var($value, FILTER_VALIDATE_BOOLEAN);
                    } else {
                        $settings['mode_settings'][$content_mode][$key] = $value;
                    }
                }
            }
            

            switch ($content_mode) {
                case 'auto':
                    $settings['use_custom_headlines'] = false;
                    break;
                case 'manual':
                    $settings['use_custom_headlines'] = true;
                    break;
                case 'custom_only':
                    $settings['use_custom_headlines'] = true;
                    break;
                case 'ai_monologue':
                    $settings['use_custom_headlines'] = false;

                    $monologue_settings_keys = [
                        'monologue_style',
                        'monologue_opacity',
                        'monologue_background',
                        'monologue_border_style',
                        'monologue_animation',
                        'monologue_font',
                        'monologue_text_color',
                        'monologue_accent_color'
                    ];
                    
                    foreach ($monologue_settings_keys as $key) {
                        if (isset($_POST[$key])) {
                            $monologue_settings[$key] = $_POST[$key];
                        }
                    }
                    break;
            }
            

            $_SESSION['overlay_settings'] = $settings;
            $_SESSION['monologue_settings'] = $monologue_settings;
            
            echo json_encode(['success' => true]);
            exit;
            
        case 'save_custom_headlines':
            $headlines_json = $_POST['headlines'] ?? '[]';
            $headlines = json_decode($headlines_json, true);
            
            if (json_last_error() === JSON_ERROR_NONE) {
                $_SESSION['custom_headlines'] = $headlines;
                echo json_encode(['success' => true, 'message' => 'Custom headlines saved']);
            } else {
                echo json_encode(['success' => false, 'error' => 'Invalid JSON data']);
            }
            exit;
            
        case 'search_news':
            $query = $_POST['query'] ?? '';
            $filter = $_POST['filter'] ?? '';
            
            try {
                $newsAPI = new NewsAPI();
                
                if (!empty($query)) {
                    $searchTerm = $query;
                    if (!empty($filter)) {
                        $filterKeywords = [
                            'tech' => 'technology OR AI OR startup',
                            'business' => 'business OR finance OR economy',
                            'science' => 'science OR research OR innovation'
                        ];
                        $searchTerm = $query . ' AND (' . ($filterKeywords[$filter] ?? $filter) . ')';
                    }
                    $response = $newsAPI->searchByKeyword($searchTerm);
                } else {
                    switch ($filter) {
                        case 'tech':
                            $response = $newsAPI->searchByKeyword('technology OR AI OR startup');
                            break;
                        case 'business':
                            $response = $newsAPI->searchByKeyword('business OR finance OR economy');
                            break;
                        case 'science':
                            $response = $newsAPI->searchByKeyword('science OR research OR innovation');
                            break;
                        default:
                            $response = $newsAPI->getTopHeadlines();
                    }
                }
                
                if ($response && isset($response['articles'])) {
                    echo json_encode([
                        'success' => true,
                        'articles' => array_slice($response['articles'], 0, 20)
                    ]);
                } else {
                    echo json_encode(['success' => false, 'error' => 'No articles found']);
                }
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            }
            exit;
            
        case 'generate_monologue':
            header('Content-Type: application/json');
            ob_clean(); 
            
            $headline = $_POST['headline'] ?? '';
            $context = $_POST['context'] ?? '';
            $image = $_POST['image'] ?? null;
            
            if (empty($headline)) {
                echo json_encode(['success' => false, 'error' => 'Headline is required']);
                exit;
            }
            
            try {
                if (!class_exists('OpenAI')) {
                    throw new Exception('OpenAI class not found. Please check if includes/OpenAI.php exists.');
                }
                
                $openAI = new OpenAI();
                $result = $openAI->generateMonologue($headline, $context);
                
                if ($result['success']) {
                    $response = [
                        'success' => true,
                        'monologue' => $result['monologue'],
                        'usage' => $result['usage'] ?? null,
                        'image' => $image
                    ];
                    

                    $_SESSION['monologue_settings']['generated_monologue'] = $result['monologue'];
                    $_SESSION['monologue_settings']['selected_headline'] = [
                        'title' => $headline,
                        'description' => $context,
                        'urlToImage' => $image
                    ];
                    
                    echo json_encode($response);
                } else {
                    throw new Exception('Failed to generate monologue: ' . ($result['error'] ?? 'Unknown error'));
                }
            } catch (Exception $e) {
                error_log("Monologue generation error: " . $e->getMessage());
                echo json_encode([
                    'success' => false, 
                    'error' => 'Failed to generate monologue: ' . $e->getMessage()
                ]);
            }
            exit;

        case 'save_monologue_settings':
            $monologue_data = [
                'selected_headline' => json_decode($_POST['selected_headline'] ?? 'null', true),
                'generated_monologue' => $_POST['generated_monologue'] ?? '',
                'image_position' => $_POST['image_position'] ?? 'top-right',
                'show_image' => filter_var($_POST['show_image'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'monologue_style' => $_POST['monologue_style'] ?? 'modern',
                'monologue_opacity' => floatval($_POST['monologue_opacity'] ?? 0.9),
                'monologue_background' => $_POST['monologue_background'] ?? 'gradient',
                'monologue_border_style' => $_POST['monologue_border_style'] ?? 'rounded',
                'monologue_animation' => $_POST['monologue_animation'] ?? 'fade',
                'monologue_font' => $_POST['monologue_font'] ?? 'default',
                'monologue_text_color' => $_POST['monologue_text_color'] ?? '#F1F1F1',
                'monologue_accent_color' => $_POST['monologue_accent_color'] ?? '#8B5CF6'
            ];
            
            $_SESSION['monologue_settings'] = $monologue_data;
            echo json_encode(['success' => true, 'message' => 'Monologue settings saved']);
            exit;
            
        case 'reset_settings':
            $_SESSION['overlay_settings'] = [];
            $_SESSION['custom_headlines'] = [];
            $_SESSION['monologue_settings'] = [];
            echo json_encode(['success' => true]);
            exit;
    }
}

foreach (['show_ticker', 'show_panel', 'show_breaking', 'show_timestamps', 'show_sources', 'use_custom_headlines'] as $bool_key) {
    $settings[$bool_key] = $settings[$bool_key] ? true : false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script src="assets/js/control-panel.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stream Overlay Control Panel</title>
    <style>
        :root {
            --bg-dark: #0A0E17;
            --primary-cyan: #00CFFF;
            --text-headline: #F1F1F1;
            --text-body: #B0B8C0;
            --border-lines: #1F2735;
            --card-bg: rgba(31, 39, 53, 0.3);
            --success-green: #2ecc71;
            --warning-orange: #f39c12;
            --error-red: #e74c3c;
            --ai-purple: #8B5CF6;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: var(--bg-dark);
            color: var(--text-body);
            line-height: 1.6;
            min-height: 100vh;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        .header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .header h1 {
            color: var(--text-headline);
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .subtitle {
            color: var(--text-body);
            font-size: 1.1rem;
        }

        .control-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 2fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .control-section {
            background: var(--card-bg);
            border: 1px solid var(--border-lines);
            border-radius: 16px;
            padding: 1.5rem;
            backdrop-filter: blur(10px);
        }

        .section-title {
            color: var(--text-headline);
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            color: var(--text-headline);
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .form-control {
            width: 100%;
            background: rgba(10, 14, 23, 0.8);
            border: 1px solid var(--border-lines);
            color: var(--text-headline);
            padding: 0.75rem;
            border-radius: 8px;
            font-family: inherit;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-cyan);
            box-shadow: 0 0 10px rgba(0, 207, 255, 0.3);
        }


        .content-mode-toggle {
            display: flex;
            background: rgba(10, 14, 23, 0.8);
            border: 1px solid var(--border-lines);
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 1rem;
        }

        .mode-btn {
            flex: 1;
            background: transparent;
            border: none;
            color: var(--text-body);
            padding: 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 0.85rem;
        }

        .mode-btn.active {
            background: var(--primary-cyan);
            color: var(--bg-dark);
        }

        .mode-btn.ai-mode.active {
            background: var(--ai-purple);
            color: white;
        }

        .mode-btn:hover:not(.active) {
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-headline);
        }


        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 24px;
            margin-left: auto;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: var(--border-lines);
            transition: 0.3s;
            border-radius: 24px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: 0.3s;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: var(--primary-cyan);
        }

        input:checked + .slider:before {
            transform: translateX(26px);
        }


        .search-section {
            margin-bottom: 2rem;
        }

        .search-controls {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .search-results {
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid var(--border-lines);
            border-radius: 8px;
            background: rgba(10, 14, 23, 0.8);
        }

        .search-item {
            padding: 1rem;
            border-bottom: 1px solid var(--border-lines);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .search-item:hover {
            background: rgba(0, 207, 255, 0.1);
        }

        .search-item:last-child {
            border-bottom: none;
        }

        .search-title {
            color: var(--text-headline);
            font-weight: 500;
            margin-bottom: 0.25rem;
        }

        .search-meta {
            color: var(--text-body);
            font-size: 0.9rem;
            display: flex;
            justify-content: space-between;
        }


        .ai-monologue-section {
            background: linear-gradient(135deg, rgba(0, 207, 255, 0.1), rgba(0, 207, 255, 0.05));
            border: 1px solid rgba(0, 207, 255, 0.3);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .monologue-workspace {
            margin-top: 1.5rem;
        }

        .selected-headline-display {
            background: rgba(0, 207, 255, 0.1);
            border: 1px solid rgba(0, 207, 255, 0.3);
            border-radius: 8px;
            padding: 1rem;
            min-height: 80px;
        }

        .monologue-textarea {
            background: rgba(10, 14, 23, 0.8);
            border: 1px solid var(--border-lines);
            color: var(--text-headline);
            border-radius: 8px;
            padding: 1rem;
            font-family: 'Courier New', monospace;
            line-height: 1.6;
            resize: vertical;
        }


        .custom-headlines {
            margin-top: 1.5rem;
        }

        .headline-slot {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.75rem;
            margin-bottom: 0.5rem;
            background: rgba(10, 14, 23, 0.5);
            border: 1px solid var(--border-lines);
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .headline-slot.has-content {
            border-color: var(--primary-cyan);
            background: rgba(0, 207, 255, 0.1);
        }

        .slot-number {
            background: var(--primary-cyan);
            color: var(--bg-dark);
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 0.8rem;
            flex-shrink: 0;
        }

        .slot-content {
            flex: 1;
            min-height: 20px;
        }

        .slot-empty {
            color: var(--text-body);
            font-style: italic;
        }

        .slot-title {
            color: var(--text-headline);
            font-weight: 500;
            margin-bottom: 0.25rem;
        }

        .slot-source {
            color: var(--text-body);
            font-size: 0.8rem;
        }

        .slot-actions {
            display: flex;
            gap: 0.25rem;
        }


        .btn {
            background: var(--primary-cyan);
            border: none;
            color: var(--bg-dark);
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-family: inherit;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 207, 255, 0.3);
        }

        .btn-small {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }

        .btn-secondary {
            background: var(--border-lines);
            color: var(--text-headline);
        }

        .btn-success {
            background: var(--success-green);
            color: white;
        }

        .btn-warning {
            background: var(--warning-orange);
            color: white;
        }

        .btn-danger {
            background: var(--error-red);
            color: white;
        }

        .btn-ai {
            background: var(--primary-cyan);
            color: var(--bg-dark);
        }

        .btn-group {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }


        .status-indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 0.5rem;
        }

        .status-live {
            background: var(--success-green);
            animation: pulse 2s infinite;
        }

        .status-offline {
            background: var(--error-red);
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }


        .preview-section {
            grid-column: 1 / -1;
            margin-top: 2rem;
        }

        .preview-container {
            background: var(--card-bg);
            border: 1px solid var(--border-lines);
            border-radius: 16px;
            padding: 1.5rem;
            backdrop-filter: blur(10px);
        }

        .preview-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .preview-frame {
            width: 100%;
            height: 600px;
            border: 1px solid var(--border-lines);
            border-radius: 8px;
            background: #000;
        }

        .url-display {
            background: rgba(10, 14, 23, 0.8);
            border: 1px solid var(--border-lines);
            border-radius: 8px;
            padding: 0.75rem;
            margin-top: 1rem;
            font-family: monospace;
            font-size: 0.9rem;
            color: var(--primary-cyan);
            word-break: break-all;
        }


        .hidden {
            display: none !important;
        }


        .spinner {
            width: 16px;
            height: 16px;
            border: 2px solid var(--border-lines);
            border-top: 2px solid var(--primary-cyan);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }


        .mode-description {
            background: rgba(0, 207, 255, 0.1);
            border: 1px solid rgba(0, 207, 255, 0.3);
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            color: var(--text-body);
        }

        .mode-description.auto {
            background: rgba(46, 204, 113, 0.1);
            border-color: rgba(46, 204, 113, 0.3);
        }

        .mode-description.custom-only {
            background: rgba(255, 215, 0, 0.1);
            border-color: rgba(255, 215, 0, 0.3);
        }

        .mode-description.ai-monologue {
            background: rgba(0, 207, 255, 0.1);
            border-color: rgba(0, 207, 255, 0.3);
        }


        @media (max-width: 1200px) {
            .control-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .control-grid {
                grid-template-columns: 1fr;
            }
            
            .container {
                padding: 1rem;
            }
        }


        .monologue-styling-section {
            background: rgba(139, 92, 246, 0.1);
            border: 1px solid rgba(139, 92, 246, 0.3);
            border-radius: 12px;
            padding: 1.5rem;
            margin: 1.5rem 0;
        }

        .styling-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .styling-grid .form-group {
            margin-bottom: 0;
        }

        input[type="color"] {
            -webkit-appearance: none;
            width: 100%;
            height: 40px;
            padding: 0;
            border: 1px solid var(--border-lines);
            border-radius: 8px;
            cursor: pointer;
        }

        input[type="color"]::-webkit-color-swatch-wrapper {
            padding: 0;
        }

        input[type="color"]::-webkit-color-swatch {
            border: none;
            border-radius: 8px;
        }


        .monologue-preview {
            transition: all 0.3s ease;
        }

        .monologue-preview.modern {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(139, 92, 246, 0.05));
            border-radius: 16px;
        }

        .monologue-preview.minimal {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .monologue-preview.futuristic {
            background: linear-gradient(135deg, rgba(0, 207, 255, 0.1), rgba(139, 92, 246, 0.1));
            border: 1px solid rgba(0, 207, 255, 0.3);
            box-shadow: 0 0 20px rgba(0, 207, 255, 0.1);
        }

        .monologue-preview.elegant {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .monologue-preview.gaming {
            background: linear-gradient(135deg, rgba(46, 204, 113, 0.1), rgba(52, 152, 219, 0.1));
            border: 2px solid rgba(46, 204, 113, 0.3);
            box-shadow: 0 0 15px rgba(46, 204, 113, 0.2);
        }


        .monologue-animation-fade {
            animation: fadeIn 0.5s ease;
        }

        .monologue-animation-slide {
            animation: slideIn 0.5s ease;
        }

        .monologue-animation-scale {
            animation: scaleIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @keyframes scaleIn {
            from { transform: scale(0.95); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }


        .font-default {
            font-family: 'Arial', sans-serif;
        }

        .font-modern {
            font-family: 'Segoe UI', 'Roboto', sans-serif;
        }

        .font-elegant {
            font-family: 'Georgia', 'Times New Roman', serif;
        }

        .font-gaming {
            font-family: 'Rajdhani', 'Orbitron', sans-serif;
        }


        .monologue-preview {
            margin: 1rem 0;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }

        .preview-content {
            text-align: center;
        }

        .preview-content h4 {
            color: var(--text-headline);
            margin-bottom: 1rem;
        }

        .preview-headline {
            margin-top: 1rem;
            padding: 1rem;
            border: 1px solid var(--border-lines);
            border-radius: 8px;
        }

        .preview-headline h5 {
            color: var(--text-headline);
            margin-bottom: 0.5rem;
        }

        .preview-headline img {
            max-width: 100%;
            height: auto;
            border-radius: 4px;
            margin-top: 0.5rem;
        }
    </style>
    <link rel="stylesheet" href="assets/css/control-panel.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎥 Stream Overlay Control Panel</h1>
            <p class="subtitle">Configure your news overlay for OBS/streaming software</p>
        </div>

        <form id="controlForm">
            <input type="hidden" name="content_mode" value="<?= $settings['content_mode'] ?>">
            <input type="hidden" name="use_custom_headlines" value="<?= $settings['use_custom_headlines'] ? 'true' : 'false' ?>">
            
            <div class="control-grid">

                <div class="control-section">
                    <h3 class="section-title">
                        <span class="status-indicator <?= $settings['show_ticker'] || $settings['show_panel'] ? 'status-live' : 'status-offline' ?>"></span>
                        Display Settings
                    </h3>
                    
                    <div class="form-group">
                        <label>
                            Show News Ticker
                            <label class="toggle-switch">
                                <input type="checkbox" name="show_ticker" <?= $settings['show_ticker'] ? 'checked' : '' ?> onchange="saveSettings(); updateStatusIndicators();">
                                <span class="slider"></span>
                            </label>
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            Show Headlines Panel
                            <label class="toggle-switch">
                                <input type="checkbox" name="show_panel" <?= $settings['show_panel'] ? 'checked' : '' ?> onchange="saveSettings(); updateStatusIndicators();">
                                <span class="slider"></span>
                            </label>
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            Show Breaking News
                            <label class="toggle-switch">
                                <input type="checkbox" name="show_breaking" <?= $settings['show_breaking'] ? 'checked' : '' ?> onchange="saveSettings();">
                                <span class="slider"></span>
                            </label>
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            Show Timestamps
                            <label class="toggle-switch">
                                <input type="checkbox" name="show_timestamps" <?= $settings['show_timestamps'] ? 'checked' : '' ?> onchange="saveSettings();">
                                <span class="slider"></span>
                            </label>
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            Show Sources
                            <label class="toggle-switch">
                                <input type="checkbox" name="show_sources" <?= $settings['show_sources'] ? 'checked' : '' ?> onchange="saveSettings();">
                                <span class="slider"></span>
                            </label>
                        </label>
                    </div>
                </div>


                <div class="control-section">
                    <h3 class="section-title">📰 Content Settings</h3>
                    
                    <div class="form-group">
                        <label>Content Mode</label>
                        <div class="content-mode-toggle">
                            <button type="button" class="mode-btn <?= $settings['content_mode'] === 'auto' ? 'active' : '' ?>" onclick="setContentMode('auto')">Auto</button>
                            <button type="button" class="mode-btn <?= $settings['content_mode'] === 'manual' ? 'active' : '' ?>" onclick="setContentMode('manual')">Manual</button>
                            <button type="button" class="mode-btn <?= $settings['content_mode'] === 'custom_only' ? 'active' : '' ?>" onclick="setContentMode('custom_only')">Custom</button>
                            <button type="button" class="mode-btn ai-mode <?= $settings['content_mode'] === 'ai_monologue' ? 'active' : '' ?>" onclick="setContentMode('ai_monologue')">AI Monologue</button>
                        </div>
                    </div>


                    <div id="autoModeDescription" class="mode-description auto <?= $settings['content_mode'] !== 'auto' ? 'hidden' : '' ?>">
                        <strong>Auto Mode:</strong> Shows only automatic news from selected category. Ignores all custom headlines.
                    </div>
                    
                    <div id="manualModeDescription" class="mode-description <?= $settings['content_mode'] !== 'manual' ? 'hidden' : '' ?>">
                        <strong>Manual Mode:</strong> Uses custom headlines first, then fills remaining slots with automatic news.
                    </div>
                    
                    <div id="customOnlyDescription" class="mode-description custom-only <?= $settings['content_mode'] !== 'custom_only' ? 'hidden' : '' ?>">
                        <strong>Custom Only:</strong> Shows ONLY your custom headlines. No automatic news will be displayed.
                    </div>
                    
                    <div id="aiMonologueDescription" class="mode-description ai-monologue <?= $settings['content_mode'] !== 'ai_monologue' ? 'hidden' : '' ?>">
                        <strong>AI Monologue Mode:</strong> Search for news, select ONE prominent headline with image, and generate AI-powered monologue for streaming.
                    </div>


                    <div id="autoModeSettings" class="<?= $settings['content_mode'] === 'auto' ? '' : 'hidden' ?>">
                        <div class="form-group">
                            <label for="filter">News Category</label>
                            <select name="filter" id="filter" class="form-control" onchange="saveSettings(); updatePreview();">
                                <option value="top" <?= $settings['filter'] === 'top' ? 'selected' : '' ?>>Top Stories</option>
                                <option value="tech" <?= $settings['filter'] === 'tech' ? 'selected' : '' ?>>Technology</option>
                                <option value="business" <?= $settings['filter'] === 'business' ? 'selected' : '' ?>>Business</option>
                                <option value="science" <?= $settings['filter'] === 'science' ? 'selected' : '' ?>>Science</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="limit">Headlines Limit</label>
                        <select name="limit" id="limit" class="form-control" onchange="updateHeadlineSlots(this.value); saveSettings(); updatePreview();">
                            <?php for ($i = 1; $i <= 10; $i++): ?>
                                <option value="<?= $i ?>" <?= $settings['limit'] == $i ? 'selected' : '' ?>><?= $i ?> Headlines</option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="refresh_rate">Auto Refresh (seconds)</label>
                        <select name="refresh_rate" id="refresh_rate" class="form-control" onchange="saveSettings(); updatePreview();">
                            <option value="0" <?= $settings['refresh_rate'] == 0 ? 'selected' : '' ?>>Disabled</option>
                            <option value="30" <?= $settings['refresh_rate'] == 30 ? 'selected' : '' ?>>30 seconds</option>
                            <option value="60" <?= $settings['refresh_rate'] == 60 ? 'selected' : '' ?>>1 minute</option>
                            <option value="300" <?= $settings['refresh_rate'] == 300 ? 'selected' : '' ?>>5 minutes</option>
                            <option value="600" <?= $settings['refresh_rate'] == 600 ? 'selected' : '' ?>>10 minutes</option>
                        </select>
                    </div>
                </div>


                <div class="control-section">
                    <h3 class="section-title">🎨 Layout & Style</h3>
                    
                    <div class="form-group">
                        <label for="panel_position">Panel Position</label>
                        <select name="panel_position" id="panel_position" class="form-control" onchange="saveSettings(); updatePreview();">
                            <option value="right" <?= $settings['panel_position'] === 'right' ? 'selected' : '' ?>>Right</option>
                            <option value="left" <?= $settings['panel_position'] === 'left' ? 'selected' : '' ?>>Left</option>
                            <option value="top-right" <?= $settings['panel_position'] === 'top-right' ? 'selected' : '' ?>>Top Right</option>
                            <option value="top-left" <?= $settings['panel_position'] === 'top-left' ? 'selected' : '' ?>>Top Left</option>
                            <option value="hidden" <?= $settings['panel_position'] === 'hidden' ? 'selected' : '' ?>>Hidden</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="ticker_position">Ticker Position</label>
                        <select name="ticker_position" id="ticker_position" class="form-control" onchange="saveSettings(); updatePreview();">
                            <option value="bottom" <?= $settings['ticker_position'] === 'bottom' ? 'selected' : '' ?>>Bottom</option>
                            <option value="top" <?= $settings['ticker_position'] === 'top' ? 'selected' : '' ?>>Top</option>
                            <option value="hidden" <?= $settings['ticker_position'] === 'hidden' ? 'selected' : '' ?>>Hidden</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="theme">Theme</label>
                        <select name="theme" id="theme" class="form-control" onchange="saveSettings(); updatePreview();">
                            <option value="dark" <?= $settings['theme'] === 'dark' ? 'selected' : '' ?>>Dark</option>
                            <option value="light" <?= $settings['theme'] === 'light' ? 'selected' : '' ?>>Light</option>
                            <option value="gaming" <?= $settings['theme'] === 'gaming' ? 'selected' : '' ?>>Gaming</option>
                            <option value="minimal" <?= $settings['theme'] === 'minimal' ? 'selected' : '' ?>>Minimal</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="font_size">Font Size</label>
                        <select name="font_size" id="font_size" class="form-control" onchange="saveSettings(); updatePreview();">
                            <option value="small" <?= $settings['font_size'] === 'small' ? 'selected' : '' ?>>Small</option>
                            <option value="medium" <?= $settings['font_size'] === 'medium' ? 'selected' : '' ?>>Medium</option>
                            <option value="large" <?= $settings['font_size'] === 'large' ? 'selected' : '' ?>>Large</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="opacity">Opacity</label>
                        <input type="range" name="opacity" id="opacity" class="form-control" min="0.1" max="1" step="0.1" value="<?= $settings['opacity'] ?>" onchange="saveSettings(); updatePreview();">
                        <small>Current: <span id="opacityValue"><?= $settings['opacity'] ?></span></small>
                    </div>
                </div>


                <div class="control-section">
                    <h3 class="section-title">✏️ Manual Content Control</h3>
                    

                    <div id="manualModeSettings" class="<?= in_array($settings['content_mode'], ['manual', 'custom_only', 'ai_monologue']) ? '' : 'hidden' ?>">
                        <div class="search-section">
                            <div class="search-controls">
                                <input type="text" id="searchQuery" class="form-control" placeholder="Search news..." style="flex: 1;">
                                <select id="searchFilter" class="form-control" style="width: auto;">
                                    <option value="">All</option>
                                    <option value="tech">Tech</option>
                                    <option value="business">Business</option>
                                    <option value="science">Science</option>
                                </select>
                                <button type="button" class="btn btn-small" onclick="searchNews()">
                                    <span id="searchSpinner" class="spinner hidden"></span>
                                    Search
                                </button>
                            </div>
                            
                            <div id="searchResults" class="search-results hidden"></div>
                        </div>


                        <div id="monologuePreview" class="monologue-preview <?= $monologue_settings['monologue_style'] ?? 'modern' ?> <?= $monologue_settings['monologue_animation'] ?? 'fade' ?>" style="
                            opacity: <?= $monologue_settings['monologue_opacity'] ?? 0.9 ?>;
                            color: <?= $monologue_settings['monologue_text_color'] ?? '#F1F1F1' ?>;
                            <?php
                            $accentColor = $monologue_settings['monologue_accent_color'] ?? '#8B5CF6';
                            $background = $monologue_settings['monologue_background'] ?? 'gradient';
                            $borderStyle = $monologue_settings['monologue_border_style'] ?? 'rounded';
                            
                            switch ($background) {
                                case 'gradient':
                                    echo "background: linear-gradient(135deg, {$accentColor}20, {$accentColor}10);";
                                    break;
                                case 'solid':
                                    echo "background: {$accentColor}20;";
                                    break;
                                case 'glass':
                                    echo "background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px);";
                                    break;
                                case 'blur':
                                    echo "background: transparent; backdrop-filter: blur(5px);";
                                    break;
                                case 'none':
                                    echo "background: transparent;";
                                    break;
                            }
                            
                            switch ($borderStyle) {
                                case 'rounded':
                                    echo "border-radius: 16px; border: 1px solid {$accentColor}40;";
                                    break;
                                case 'sharp':
                                    echo "border-radius: 0; border: 2px solid {$accentColor};";
                                    break;
                                case 'glow':
                                    echo "border-radius: 16px; border: 1px solid {$accentColor}40; box-shadow: 0 0 20px {$accentColor}20;";
                                    break;
                                case 'none':
                                    echo "border: none;";
                                    break;
                            }
                            ?>
                        ">
                            <div class="preview-content">
                                <h4>Preview</h4>
                                <p>This is how your monologue will appear in the overlay.</p>
                                <?php if ($monologue_settings['selected_headline']): ?>
                                    <div class="preview-headline">
                                        <h5><?= htmlspecialchars($monologue_settings['selected_headline']['title']) ?></h5>
                                        <?php if ($monologue_settings['selected_headline']['urlToImage']): ?>
                                            <img src="<?= htmlspecialchars($monologue_settings['selected_headline']['urlToImage']) ?>" alt="Preview image">
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="custom-headlines">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                                <h4 style="color: var(--text-headline); margin: 0;">Custom Headlines</h4>
                                <button type="button" class="btn btn-small btn-warning" onclick="clearAllSlots()">Clear All</button>
                            </div>
                            
                            <div id="headlineSlots"></div>
                        </div>
                    </div>


                    <div id="aiMonologueSettings" class="<?= $settings['content_mode'] === 'ai_monologue' ? '' : 'hidden' ?>">
                        <div class="ai-monologue-section">
                            <h4 style="color: var(--primary-cyan); margin-bottom: 1rem;">🤖 AI Monologue Generator</h4>
                            

                            <div class="search-section">
                                <div class="search-controls">
                                    <input type="text" id="aiSearchQuery" class="form-control" placeholder="Search news for monologue..." style="flex: 1;">
                                    <select id="aiSearchFilter" class="form-control" style="width: auto;">
                                        <option value="">All</option>
                                        <option value="tech">Tech</option>
                                        <option value="business">Business</option>
                                        <option value="science">Science</option>
                                    </select>
                                    <button type="button" class="btn btn-small" onclick="searchNewsForMonologue()">
                                        <span id="aiSearchSpinner" class="spinner hidden"></span>
                                        Search
                                    </button>
                                </div>
                                
                                <div id="aiSearchResults" class="search-results hidden"></div>
                            </div>
                            

                            <div class="monologue-workspace">
                                <div class="form-group">
                                    <label>Selected Headline</label>
                                    <div id="selectedHeadlineDisplay" class="selected-headline-display">
                                        <em style="color: var(--text-body);">No headline selected. Search and click on a news item above.</em>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label style="display: flex; justify-content: space-between; align-items: center;">
                                        Generated Monologue
                                        <button type="button" id="generateMonologueBtn" class="btn btn-small" onclick="generateMonologue()" disabled>
                                            <span id="monologueSpinner" class="spinner hidden"></span>
                                            Generate Monologue
                                        </button>
                                    </label>
                                    <textarea id="generatedMonologue" class="form-control monologue-textarea" rows="8" placeholder="Generated monologue will appear here..." readonly style="resize: vertical;"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="btn-group">
                <button type="button" class="btn btn-success" onclick="saveSettings()">💾 Save Settings</button>
                <button type="button" class="btn btn-secondary" onclick="updatePreview()">🔄 Refresh Preview</button>
                <a href="stream-overlay.php" target="_blank" class="btn">🎥 Open Overlay</a>
                <button type="button" class="btn btn-warning" onclick="resetSettings()">⚠️ Reset to Defaults</button>
            </div>
        </form>


        <div class="preview-section">
            <div class="preview-container">
                <div class="preview-header">
                    <h3 class="section-title">🔍 Live Preview</h3>
                    <div>
                        <button type="button" class="btn btn-small btn-secondary" onclick="updatePreview()">Refresh</button>
                        <button type="button" class="btn btn-small" onclick="openOverlayWindow()">Open in New Window</button>
                    </div>
                </div>
                
                <iframe id="previewFrame" class="preview-frame" src="stream-overlay.php"></iframe>
                
                <div class="url-display">
                    <strong>OBS Browser Source URL:</strong><br>
                    <span id="overlayUrl"><?= (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']) . '/stream-overlay.php' ?></span>
                </div>
            </div>
        </div>
    </div>

    <script>
        let customHeadlines = <?= json_encode($custom_headlines) ?>;
        let currentSettings = <?= json_encode($settings) ?>;
        let monologueSettings = <?= json_encode($monologue_settings) ?>;
        let searchResults = [];
        let selectedHeadlineForMonologue = null;
        let currentMonologue = '';

        document.addEventListener('DOMContentLoaded', function() {

            const settings = <?php echo json_encode($settings); ?>;
            const monologueSettings = <?php echo json_encode($monologue_settings); ?>;
            const currentMode = settings.content_mode;
            

            function getCurrentModeSettings() {
                return settings.mode_settings[currentMode] || settings.mode_settings['auto'];
            }
            

            function updateUIForCurrentMode() {
                const modeSettings = getCurrentModeSettings();
                

                document.getElementById('showTicker').checked = modeSettings.show_ticker;
                document.getElementById('showPanel').checked = modeSettings.show_panel;
                document.getElementById('showBreaking').checked = modeSettings.show_breaking;
                document.getElementById('filter').value = modeSettings.filter;
                document.getElementById('limit').value = modeSettings.limit;
                document.getElementById('refreshRate').value = modeSettings.refresh_rate;
                document.getElementById('panelPosition').value = modeSettings.panel_position;
                document.getElementById('tickerPosition').value = modeSettings.ticker_position;
                document.getElementById('tickerSpeed').value = modeSettings.ticker_speed;
                document.getElementById('theme').value = modeSettings.theme;
                document.getElementById('opacity').value = modeSettings.opacity;
                document.getElementById('fontSize').value = modeSettings.font_size;
                document.getElementById('showTimestamps').checked = modeSettings.show_timestamps;
                document.getElementById('showSources').checked = modeSettings.show_sources;
                

                document.querySelectorAll('.mode-specific-settings').forEach(el => {
                    el.style.display = 'none';
                });
                
                const currentModeSettings = document.getElementById(`${currentMode}ModeSettings`);
                if (currentModeSettings) {
                    currentModeSettings.style.display = 'block';
                }
                

                if (currentMode === 'ai_monologue') {
                    document.getElementById('aiMonologueStyle').value = monologueSettings.monologue_style;
                    document.getElementById('aiMonologueOpacity').value = monologueSettings.monologue_opacity;
                    document.getElementById('aiMonologueBackground').value = monologueSettings.monologue_background;
                    document.getElementById('aiMonologueBorder').value = monologueSettings.monologue_border_style;
                    document.getElementById('aiMonologueAnimation').value = monologueSettings.monologue_animation;
                    document.getElementById('aiMonologueFont').value = monologueSettings.monologue_font;
                    document.getElementById('aiMonologueTextColor').value = monologueSettings.monologue_text_color;
                    document.getElementById('aiMonologueAccentColor').value = monologueSettings.monologue_accent_color;
                    

                    updateAIMonologuePreview();
                }
            }
            

            function saveSettings() {
                const formData = new FormData();
                formData.append('action', 'save_settings');
                formData.append('content_mode', document.querySelector('input[name="content_mode"]').value);
                formData.append('use_custom_headlines', document.querySelector('input[name="use_custom_headlines"]').value);
                

                const formControls = document.querySelectorAll('select, input[type="range"], input[type="checkbox"]');
                formControls.forEach(control => {
                    if (control.name && control.name !== 'content_mode' && control.name !== 'use_custom_headlines') {
                        if (control.type === 'checkbox') {
                            formData.append(control.name, control.checked);
                        } else {
                            formData.append(control.name, control.value);
                        }
                    }
                });
                

                if (document.querySelector('input[name="content_mode"]').value === 'ai_monologue') {
                    const monologueSettings = {
                        monologue_style: document.getElementById('aiMonologueStyle')?.value || 'modern',
                        monologue_opacity: document.getElementById('aiMonologueOpacity')?.value || 0.9,
                        monologue_background: document.getElementById('aiMonologueBackground')?.value || 'gradient',
                        monologue_border_style: document.getElementById('aiMonologueBorder')?.value || 'rounded',
                        monologue_animation: document.getElementById('aiMonologueAnimation')?.value || 'fade',
                        monologue_font: document.getElementById('aiMonologueFont')?.value || 'default',
                        monologue_text_color: document.getElementById('aiMonologueTextColor')?.value || '#F1F1F1',
                        monologue_accent_color: document.getElementById('aiMonologueAccentColor')?.value || '#8B5CF6'
                    };
                    

                    Object.entries(monologueSettings).forEach(([key, value]) => {
                        formData.append(key, value);
                    });
                }
                
                fetch('control.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('Settings saved successfully', 'success');
                    } else {
                        showNotification(data.message || 'Error saving settings', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Error saving settings', 'error');
                });
            }
            

            document.querySelectorAll('input[name="contentMode"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    if (this.checked) {
                        currentMode = this.value;
                        updateUIForCurrentMode();
                        saveSettings();
                    }
                });
            });
            

            document.querySelectorAll('select, input[type="range"], input[type="checkbox"]').forEach(element => {
                element.addEventListener('change', saveSettings);
            });
            

            updateUIForCurrentMode();
        });

        function setContentMode(mode) {
            document.querySelectorAll('.mode-btn').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            

            document.querySelector('input[name="content_mode"]').value = mode;
            

            document.getElementById('autoModeSettings').classList.toggle('hidden', mode !== 'auto');
            document.getElementById('manualModeSettings').classList.toggle('hidden', !['manual', 'custom_only', 'ai_monologue'].includes(mode));
            document.getElementById('aiMonologueSettings').classList.toggle('hidden', mode !== 'ai_monologue');
            

            document.getElementById('autoModeDescription').classList.toggle('hidden', mode !== 'auto');
            document.getElementById('manualModeDescription').classList.toggle('hidden', mode !== 'manual');
            document.getElementById('customOnlyDescription').classList.toggle('hidden', mode !== 'custom_only');
            document.getElementById('aiMonologueDescription').classList.toggle('hidden', mode !== 'ai_monologue');
            

            const monologueStylingSection = document.querySelector('.monologue-styling-section');
            if (monologueStylingSection) {
                monologueStylingSection.style.display = mode === 'ai_monologue' ? 'block' : 'none';
            }
            

            const useCustom = !['auto', 'ai_monologue'].includes(mode);
            document.querySelector('input[name="use_custom_headlines"]').value = useCustom ? 'true' : 'false';
            

            currentSettings.content_mode = mode;
            currentSettings.use_custom_headlines = useCustom;
            

            if (mode === 'ai_monologue') {

                const monologueSettings = {
                    monologue_style: document.getElementById('aiMonologueStyle')?.value || 'modern',
                    monologue_opacity: document.getElementById('aiMonologueOpacity')?.value || 0.9,
                    monologue_background: document.getElementById('aiMonologueBackground')?.value || 'gradient',
                    monologue_border_style: document.getElementById('aiMonologueBorder')?.value || 'rounded',
                    monologue_animation: document.getElementById('aiMonologueAnimation')?.value || 'fade',
                    monologue_font: document.getElementById('aiMonologueFont')?.value || 'default',
                    monologue_text_color: document.getElementById('aiMonologueTextColor')?.value || '#F1F1F1',
                    monologue_accent_color: document.getElementById('aiMonologueAccentColor')?.value || '#8B5CF6'
                };
                

                updateAIMonologuePreview();
            }
            

            saveSettings();
            updatePreview();
        }


        async function searchNewsForMonologue() {
            const query = document.getElementById('aiSearchQuery').value.trim();
            const filter = document.getElementById('aiSearchFilter').value;
            const spinner = document.getElementById('aiSearchSpinner');
            const resultsContainer = document.getElementById('aiSearchResults');
            
            if (!query && !filter) {
                alert('Please enter a search term or select a category');
                return;
            }
            
            spinner.classList.remove('hidden');
            
            try {
                const formData = new FormData();
                formData.append('action', 'search_news');
                formData.append('query', query);
                formData.append('filter', filter);
                
                const response = await fetch('control.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    displayAISearchResults(data.articles);
                    resultsContainer.classList.remove('hidden');
                } else {
                    alert('Search failed: ' + data.error);
                }
            } catch (error) {
                console.error('Search error:', error);
                alert('Search failed: ' + error.message);
            } finally {
                spinner.classList.add('hidden');
            }
        }

        function displayAISearchResults(articles) {
            const container = document.getElementById('aiSearchResults');
            
            if (articles.length === 0) {
                container.innerHTML = '<div class="search-item"><div class="search-title">No results found</div></div>';
                return;
            }
            
            container.innerHTML = articles.map((article, index) => `
                <div class="search-item" onclick="selectHeadlineForMonologue(${index})">
                    <div class="search-title">${escapeHtml(article.title)}</div>
                    <div class="search-meta">
                        <span>${escapeHtml(article.source.name)}</span>
                        <span>${formatDate(article.publishedAt)}</span>
                    </div>
                </div>
            `).join('');
            

            window.aiSearchResults = articles;
        }

        function selectHeadlineForMonologue(index) {
            const article = window.aiSearchResults[index];
            if (!article) return;
            
            selectedHeadlineForMonologue = article;
            
            const displayElement = document.getElementById('selectedHeadlineDisplay');
            displayElement.innerHTML = `
                <div style="color: var(--text-headline); font-weight: 500; margin-bottom: 0.5rem;">
                    ${escapeHtml(article.title)}
                </div>
                <div style="color: var(--text-body); font-size: 0.9rem;">
                    Source: ${escapeHtml(article.source.name)} | ${formatDate(article.publishedAt)}
                </div>
                ${article.urlToImage ? `<div style="margin-top: 0.5rem;"><img src="${article.urlToImage}" style="max-width: 100%; height: 60px; object-fit: cover; border-radius: 4px;" alt="Article image"></div>` : ''}
            `;
            

            document.getElementById('generateMonologueBtn').disabled = false;
            

            document.getElementById('generatedMonologue').value = '';
            currentMonologue = '';
        }

        async function generateMonologue() {
            if (!selectedHeadlineForMonologue) {
                alert('Please select a headline first');
                return;
            }
            
            const spinner = document.getElementById('monologueSpinner');
            const generateBtn = document.getElementById('generateMonologueBtn');
            const monologueTextarea = document.getElementById('generatedMonologue');
            
            spinner.classList.remove('hidden');
            generateBtn.disabled = true;
            monologueTextarea.value = 'Generating monologue...';
            
            try {
                const formData = new FormData();
                formData.append('action', 'generate_monologue');
                formData.append('headline', selectedHeadlineForMonologue.title);
                formData.append('context', selectedHeadlineForMonologue.description || '');
                formData.append('image', selectedHeadlineForMonologue.urlToImage || '');
                
                const response = await fetch('control.php', {
                    method: 'POST',
                    body: formData
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                
                if (data.success) {
                    currentMonologue = data.monologue;
                    monologueTextarea.value = currentMonologue;
                    monologueTextarea.style.color = 'var(--text-headline)';
                    

                    const displayElement = document.getElementById('selectedHeadlineDisplay');
                    if (displayElement) {
                        displayElement.innerHTML = `
                            <div style="color: var(--text-headline); font-weight: 500; margin-bottom: 0.5rem;">
                                ${escapeHtml(selectedHeadlineForMonologue.title)}
                            </div>
                            <div style="color: var(--text-body); font-size: 0.9rem;">
                                Source: ${escapeHtml(selectedHeadlineForMonologue.source.name)} | ${formatDate(selectedHeadlineForMonologue.publishedAt)}
                            </div>
                            ${selectedHeadlineForMonologue.urlToImage ? `
                                <div style="margin-top: 0.5rem;">
                                    <img src="${selectedHeadlineForMonologue.urlToImage}" 
                                         style="max-width: 100%; height: 120px; object-fit: cover; border-radius: 4px;" 
                                         alt="Article image">
                                </div>
                            ` : ''}
                        `;
                    }
                    
                    generateBtn.disabled = false;
                } else {
                    throw new Error(data.error || 'Failed to generate monologue');
                }
            } catch (error) {
                console.error('Generate error:', error);
                alert('Failed to generate monologue: ' + error.message);
                monologueTextarea.value = '';
                generateBtn.disabled = false;
            } finally {
                spinner.classList.add('hidden');
            }
        }

        async function saveMonologueSettings() {
            if (!selectedHeadlineForMonologue) {
                alert('Please select a headline first');
                return;
            }
            
            const formData = new FormData();
            formData.append('action', 'save_monologue_settings');
            formData.append('selected_headline', JSON.stringify(selectedHeadlineForMonologue));
            formData.append('generated_monologue', currentMonologue);
            formData.append('image_position', document.getElementById('imagePosition').value);
            formData.append('show_image', document.getElementById('showImageOverlay').checked);
            

            formData.append('monologue_style', document.getElementById('monologueStyle').value);
            formData.append('monologue_opacity', document.getElementById('monologueOpacity').value);
            formData.append('monologue_background', document.getElementById('monologueBackground').value);
            formData.append('monologue_border_style', document.getElementById('monologueBorderStyle').value);
            formData.append('monologue_animation', document.getElementById('monologueAnimation').value);
            formData.append('monologue_font', document.getElementById('monologueFont').value);
            formData.append('monologue_text_color', document.getElementById('monologueTextColor').value);
            formData.append('monologue_accent_color', document.getElementById('monologueAccentColor').value);
            
            try {
                const response = await fetch('control.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    console.log('Monologue settings saved successfully');
                    updatePreview();
                } else {
                    alert('Failed to save monologue settings: ' + data.error);
                }
            } catch (error) {
                console.error('Save error:', error);
                alert('Failed to save monologue settings: ' + error.message);
            }
        }

        function loadMonologueSettings() {
            if (monologueSettings.selected_headline) {
                selectedHeadlineForMonologue = monologueSettings.selected_headline;
                currentMonologue = monologueSettings.generated_monologue;
                
                const displayElement = document.getElementById('selectedHeadlineDisplay');
                const article = selectedHeadlineForMonologue;
                displayElement.innerHTML = `
                    <div style="color: var(--text-headline); font-weight: 500; margin-bottom: 0.5rem;">
                        ${escapeHtml(article.title)}
                    </div>
                    <div style="color: var(--text-body); font-size: 0.9rem;">
                        Source: ${escapeHtml(article.source.name)} | ${formatDate(article.publishedAt)}
                    </div>
                    ${article.urlToImage ? `<div style="margin-top: 0.5rem;"><img src="${article.urlToImage}" style="max-width: 100%; height: 60px; object-fit: cover; border-radius: 4px;" alt="Article image"></div>` : ''}
                `;
                
                document.getElementById('generatedMonologue').value = currentMonologue;
                document.getElementById('generateMonologueBtn').disabled = false;
            }
        }

        function clearMonologue() {
            if (confirm('Clear the current monologue and selected headline?')) {
                selectedHeadlineForMonologue = null;
                currentMonologue = '';
                document.getElementById('selectedHeadlineDisplay').innerHTML = '<em style="color: var(--text-body);">No headline selected. Search and click on a news item above.</em>';
                document.getElementById('generatedMonologue').value = '';
                document.getElementById('generateMonologueBtn').disabled = true;
            }
        }

        function copyMonologueToClipboard() {
            if (!currentMonologue) {
                alert('No monologue to copy');
                return;
            }
            
            navigator.clipboard.writeText(currentMonologue).then(() => {
                alert('Monologue copied to clipboard!');
            }).catch(err => {
                console.error('Failed to copy: ', err);
                alert('Failed to copy monologue');
            });
        }


        async function searchNews() {
            const query = document.getElementById('searchQuery').value.trim();
            const filter = document.getElementById('searchFilter').value;
            const spinner = document.getElementById('searchSpinner');
            const resultsContainer = document.getElementById('searchResults');
            
            if (!query && !filter) {
                alert('Please enter a search term or select a category');
                return;
            }
            
            spinner.classList.remove('hidden');
            
            try {
                const formData = new FormData();
                formData.append('action', 'search_news');
                formData.append('query', query);
                formData.append('filter', filter);
                
                const response = await fetch('control.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    searchResults = data.articles;
                    displaySearchResults(data.articles);
                    resultsContainer.classList.remove('hidden');
                } else {
                    alert('Search failed: ' + data.error);
                }
            } catch (error) {
                console.error('Search error:', error);
                alert('Search failed: ' + error.message);
            } finally {
                spinner.classList.add('hidden');
            }
        }

        function displaySearchResults(articles) {
            const container = document.getElementById('searchResults');
            
            if (articles.length === 0) {
                container.innerHTML = '<div class="search-item"><div class="search-title">No results found</div></div>';
                return;
            }
            
            container.innerHTML = articles.map((article, index) => `
                <div class="search-item" onclick="selectArticle(${index})">
                    <div class="search-title">${escapeHtml(article.title)}</div>
                    <div class="search-meta">
                        <span>${escapeHtml(article.source.name)}</span>
                        <span>${formatDate(article.publishedAt)}</span>
                    </div>
                </div>
            `).join('');
        }

        function selectArticle(index) {
            const article = searchResults[index];
            if (!article) return;
            
            const emptySlotIndex = findEmptySlot();
            if (emptySlotIndex === -1) {
                if (confirm('All slots are filled. Replace the last headline?')) {
                    addToSlot(currentSettings.limit - 1, article);
                }
            } else {
                addToSlot(emptySlotIndex, article);
            }
        }

        function findEmptySlot() {
            for (let i = 0; i < currentSettings.limit; i++) {
                if (!customHeadlines[i]) {
                    return i;
                }
            }
            return -1;
        }

        function addToSlot(slotIndex, article) {
            customHeadlines[slotIndex] = {
                title: article.title,
                source: article.source.name,
                url: article.url,
                publishedAt: article.publishedAt,
                image: article.urlToImage || null
            };
            
            updateHeadlineSlots(currentSettings.limit);
            saveCustomHeadlines();
            updateCustomHeadlinesCount();
        }

        function updateHeadlineSlots(limit) {
            const container = document.getElementById('headlineSlots');
            if (!container) return;
            
            container.innerHTML = '';
            
            for (let i = 0; i < limit; i++) {
                const headline = customHeadlines[i];
                const slotDiv = document.createElement('div');
                slotDiv.className = `headline-slot ${headline ? 'has-content' : ''}`;
                
                slotDiv.innerHTML = `
                    <div class="slot-number">${i + 1}</div>
                    <div class="slot-content">
                        ${headline ? `
                            <div class="slot-title">${escapeHtml(headline.title)}</div>
                            <div class="slot-source">${escapeHtml(headline.source)}</div>
                        ` : `
                            <div class="slot-empty">Click search results to add headline here</div>
                        `}
                    </div>
                    <div class="slot-actions">
                        ${headline ? `
                            <button type="button" class="btn btn-small btn-danger" onclick="clearSlot(${i})">×</button>
                        ` : ''}
                    </div>
                `;
                
                container.appendChild(slotDiv);
            }
        }

        function clearSlot(index) {
            delete customHeadlines[index];
            updateHeadlineSlots(currentSettings.limit);
            saveCustomHeadlines();
            updateCustomHeadlinesCount();
        }

        function clearAllSlots() {
            if (confirm('Clear all custom headlines?')) {
                customHeadlines = {};
                updateHeadlineSlots(currentSettings.limit);
                saveCustomHeadlines();
                updateCustomHeadlinesCount();
            }
        }

        async function saveSettings() {
            const formData = new FormData();
            formData.append('action', 'save_settings');
            formData.append('content_mode', document.querySelector('input[name="content_mode"]').value);
            formData.append('use_custom_headlines', document.querySelector('input[name="use_custom_headlines"]').value);
            

            const formControls = document.querySelectorAll('select, input[type="range"], input[type="checkbox"]');
            formControls.forEach(control => {
                if (control.name && control.name !== 'content_mode' && control.name !== 'use_custom_headlines') {
                    if (control.type === 'checkbox') {
                        formData.append(control.name, control.checked);
                    } else {
                        formData.append(control.name, control.value);
                    }
                }
            });
            

            if (document.querySelector('input[name="content_mode"]').value === 'ai_monologue') {
                const monologueSettings = {
                    monologue_style: document.getElementById('aiMonologueStyle')?.value || 'modern',
                    monologue_opacity: document.getElementById('aiMonologueOpacity')?.value || 0.9,
                    monologue_background: document.getElementById('aiMonologueBackground')?.value || 'gradient',
                    monologue_border_style: document.getElementById('aiMonologueBorder')?.value || 'rounded',
                    monologue_animation: document.getElementById('aiMonologueAnimation')?.value || 'fade',
                    monologue_font: document.getElementById('aiMonologueFont')?.value || 'default',
                    monologue_text_color: document.getElementById('aiMonologueTextColor')?.value || '#F1F1F1',
                    monologue_accent_color: document.getElementById('aiMonologueAccentColor')?.value || '#8B5CF6'
                };
                

                Object.entries(monologueSettings).forEach(([key, value]) => {
                    formData.append(key, value);
                });
            }
            
            fetch('control.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Settings saved successfully', 'success');
                } else {
                    showNotification(data.message || 'Error saving settings', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error saving settings', 'error');
            });
        }

        async function saveCustomHeadlines() {
            const formData = new FormData();
            formData.append('action', 'save_custom_headlines');
            formData.append('headlines', JSON.stringify(customHeadlines));
            
            try {
                const response = await fetch('control.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    console.log('Custom headlines saved successfully');
                    updatePreview();
                } else {
                    alert('Failed to save custom headlines: ' + data.error);
                }
            } catch (error) {
                console.error('Save error:', error);
                alert('Failed to save custom headlines: ' + error.message);
            }
        }

        function updateOpacityDisplay() {
            const opacitySlider = document.getElementById('opacity');
            const opacityValue = document.getElementById('opacityValue');
            if (opacitySlider && opacityValue) {
                opacityValue.textContent = opacitySlider.value;
            }
        }

        function updateStatusIndicators() {
            const showTicker = document.querySelector('input[name="show_ticker"]').checked;
            const showPanel = document.querySelector('input[name="show_panel"]').checked;
            const indicators = document.querySelectorAll('.status-indicator');
            
            indicators.forEach(indicator => {
                if (showTicker || showPanel) {
                    indicator.classList.remove('status-offline');
                    indicator.classList.add('status-live');
                } else {
                    indicator.classList.remove('status-live');
                    indicator.classList.add('status-offline');
                }
            });
        }

        function updateCustomHeadlinesCount() {
            const count = Object.keys(customHeadlines).length;
            const countElement = document.getElementById('customHeadlinesCount');
            if (countElement) {
                countElement.textContent = `${count} / ${currentSettings.limit} slots filled`;
            }
        }

        function updatePreview() {
            const iframe = document.getElementById('previewFrame');
            if (iframe) {
                const url = new URL('stream-overlay.php', window.location.origin + window.location.pathname.replace('control.php', ''));
                url.searchParams.set('_t', Date.now());
                iframe.src = url.toString();
            }
        }

        function openOverlayWindow() {
            const url = new URL('stream-overlay.php', window.location.origin + window.location.pathname.replace('control.php', ''));
            window.open(url.toString(), 'overlay', 'width=1920,height=1080,scrollbars=no,resizable=yes');
        }

        function resetSettings() {
            if (confirm('Reset all settings to defaults? This will clear custom headlines and monologue data.')) {
                fetch('control.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'action=reset_settings'
                }).then(() => {
                    window.location.reload();
                });
            }
        }


        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const diffInMinutes = Math.floor((now - date) / (1000 * 60));
            
            if (diffInMinutes < 1) return 'Just now';
            if (diffInMinutes < 60) return `${diffInMinutes}m ago`;
            
            const diffInHours = Math.floor(diffInMinutes / 60);
            if (diffInHours < 24) return `${diffInHours}h ago`;
            
            const diffInDays = Math.floor(diffInHours / 24);
            return `${diffInDays}d ago`;
        }


        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 's') {
                e.preventDefault();
                saveSettings();
            }
            
            if (e.ctrlKey && e.key === 'r') {
                e.preventDefault();
                updatePreview();
            }
            
            if (e.key === 'Enter' && e.target.id === 'searchQuery') {
                e.preventDefault();
                searchNews();
            }
            
            if (e.key === 'Enter' && e.target.id === 'aiSearchQuery') {
                e.preventDefault();
                searchNewsForMonologue();
            }
        });


        document.getElementById('controlForm').addEventListener('change', function(e) {
            if (e.target.type !== 'button' && e.target.type !== 'submit') {
                saveSettings();
                if (['filter', 'limit', 'refresh_rate', 'panel_position', 'ticker_position', 'theme', 'font_size'].includes(e.target.name)) {
                    updatePreview();
                }
                if (e.target.name === 'limit') {
                    updateHeadlineSlots(e.target.value);
                    updateCustomHeadlinesCount();
                }
            }
        });

        function updateAIMonologuePreview() {
            const currentMode = document.querySelector('input[name="content_mode"]').value;
            if (currentMode !== 'ai_monologue') return;

            const monologueContainer = document.getElementById('monologuePreview');
            if (!monologueContainer) return;


            const previewContent = monologueContainer.querySelector('.preview-content');
            if (previewContent) {
                previewContent.style.color = 'var(--text-headline)';
            }


            const previewMonologue = monologueContainer.querySelector('.preview-monologue');
            if (previewMonologue) {
                previewMonologue.style.borderTop = '1px solid var(--border-lines)';
            }
        }

        async function saveAIMonologueSettings() {
            const currentMode = document.querySelector('input[name="content_mode"]').value;
            if (currentMode !== 'ai_monologue') return;

            const formData = new FormData();
            formData.append('action', 'save_monologue_settings');
            formData.append('selected_headline', JSON.stringify(selectedHeadlineForMonologue));
            formData.append('generated_monologue', currentMonologue);

            try {
                const response = await fetch('control.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    console.log('AI Monologue settings saved successfully');
                    updatePreview();
                } else {
                    alert('Failed to save AI Monologue settings: ' + data.error);
                }
            } catch (error) {
                console.error('Save error:', error);
                alert('Failed to save AI Monologue settings: ' + error.message);
            }
        }
    </script>
</body>
</html>

<?php
function hexToRgb($hex) {
    $hex = ltrim($hex, '#');
    return implode(', ', [
        hexdec(substr($hex, 0, 2)),
        hexdec(substr($hex, 2, 2)),
        hexdec(substr($hex, 4, 2))
    ]);
}

function adjustBrightness($hex, $percent) {
    $hex = ltrim($hex, '#');
    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));
    
    $r = max(0, min(255, $r + ($r * $percent / 100)));
    $g = max(0, min(255, $g + ($g * $percent / 100)));
    $b = max(0, min(255, $b + ($b * $percent / 100)));
    
    return sprintf("#%02x%02x%02x", $r, $g, $b);
}
?>
