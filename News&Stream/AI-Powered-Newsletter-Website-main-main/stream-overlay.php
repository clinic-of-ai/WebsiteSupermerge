<?php
session_start();
require_once 'includes/NewsAPI.php';


if (session_status() !== PHP_SESSION_ACTIVE) {
    die("Session not active. Please ensure cookies are enabled and try again.");
}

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
    'use_custom_headlines' => false
];


$settings = array_merge($default_settings, $_SESSION['overlay_settings'] ?? []);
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
    'monologue_accent_color' => '#00CFFF'
];


foreach (['show_ticker', 'show_panel', 'show_breaking', 'show_timestamps', 'show_sources', 'use_custom_headlines'] as $bool_key) {
    $settings[$bool_key] = filter_var($settings[$bool_key], FILTER_VALIDATE_BOOLEAN);
}


$_SESSION['overlay_settings'] = $settings;
$_SESSION['custom_headlines'] = $custom_headlines;
$_SESSION['monologue_settings'] = $monologue_settings;

extract($settings);

$headlines = [];
$error = null;

try {
    switch ($content_mode) {
        case 'auto':
            $headlines = fetchApiNews($filter, $limit);
            break;
            
        case 'manual':
            $headlines = [];
            for ($i = 0; $i < $limit; $i++) {
                if (isset($custom_headlines[$i])) {
                    $headlines[] = formatCustomHeadline($custom_headlines[$i]);
                }
            }
            $remaining_slots = $limit - count($headlines);
            if ($remaining_slots > 0) {
                $api_news = fetchApiNews($filter, $remaining_slots);
                $headlines = array_merge($headlines, $api_news);
            }
            break;
            
        case 'custom_only':
            $headlines = [];
            for ($i = 0; $i < $limit; $i++) {
                if (isset($custom_headlines[$i])) {
                    $headlines[] = formatCustomHeadline($custom_headlines[$i]);
                }
            }
            if (empty($headlines)) {
                $headlines = [
                    [
                        'title' => 'No custom headlines set',
                        'source' => ['name' => 'EMPTY'],
                        'publishedAt' => date('c'),
                        'url' => '#',
                        'image' => null
                    ]
                ];
            }
            break;
            
        case 'ai_monologue':

            $headlines = [];
            if ($monologue_settings['selected_headline']) {
                $headlines[] = [
                    'title' => $monologue_settings['selected_headline']['title'],
                    'source' => ['name' => $monologue_settings['selected_headline']['source']['name']],
                    'publishedAt' => $monologue_settings['selected_headline']['publishedAt'],
                    'url' => $monologue_settings['selected_headline']['url'],
                    'image' => $monologue_settings['selected_headline']['urlToImage'] ?? null,
                    'isAIMode' => true
                ];
            } else {
                $headlines = [
                    [
                        'title' => 'No headline selected for AI Monologue mode',
                        'source' => ['name' => 'AI MODE'],
                        'publishedAt' => date('c'),
                        'url' => '#',
                        'image' => null,
                        'isAIMode' => true
                    ]
                ];
            }
            break;
    }
    
} catch (Exception $e) {
    $error = $e->getMessage();
    $headlines = [];
}

function fetchApiNews($filter, $limit) {
    $newsAPI = new NewsAPI();
    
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
    
    if ($response && isset($response['articles'])) {
        return array_slice($response['articles'], 0, $limit);
    }
    
    return [];
}

function formatCustomHeadline($custom) {
    return [
        'title' => $custom['title'],
        'source' => ['name' => $custom['source']],
        'publishedAt' => $custom['publishedAt'],
        'url' => $custom['url'],
        'image' => $custom['image'] ?? null
    ];
}

function timeAgo($dateString) {
    $now = new DateTime();
    $publishedDate = new DateTime($dateString);
    $diff = $now->diff($publishedDate);
    
    if ($diff->days > 0) return $diff->days . 'd ago';
    if ($diff->h > 0) return $diff->h . 'h ago';
    if ($diff->i > 0) return $diff->i . 'm ago';
    return 'Just now';
}

$themes = [
    'dark' => [
        'bg' => '#0A0E17',
        'accent' => '#00CFFF',
        'text' => '#F1F1F1',
        'text_secondary' => '#B0B8C0',
        'border' => '#1F2735',
        'overlay_bg' => 'rgba(10, 14, 23, 0.9)'
    ],
    'light' => [
        'bg' => '#FFFFFF',
        'accent' => '#0066FF',
        'text' => '#2C3E50',
        'text_secondary' => '#7F8C8D',
        'border' => '#E1E8ED',
        'overlay_bg' => 'rgba(255, 255, 255, 0.9)'
    ],
    'gaming' => [
        'bg' => '#0D1117',
        'accent' => '#00FF88',
        'text' => '#F0F6FC',
        'text_secondary' => '#8B949E',
        'border' => '#21262D',
        'overlay_bg' => 'rgba(13, 17, 23, 0.9)'
    ],
    'minimal' => [
        'bg' => '#1A1A1A',
        'accent' => '#FFFFFF',
        'text' => '#FFFFFF',
        'text_secondary' => '#CCCCCC',
        'border' => '#333333',
        'overlay_bg' => 'rgba(26, 26, 26, 0.9)'
    ]
];

$current_theme = $themes[$theme] ?? $themes['dark'];

$font_sizes = [
    'small' => [
        'ticker' => '12px',
        'panel' => '11px',
        'title' => '13px'
    ],
    'medium' => [
        'ticker' => '14px',
        'panel' => '13px',
        'title' => '15px'
    ],
    'large' => [
        'ticker' => '16px',
        'panel' => '15px',
        'title' => '17px'
    ]
];

$current_font = $font_sizes[$font_size] ?? $font_sizes['medium'];

if (isset($_POST['action']) && $_POST['action'] === 'reset_settings') {
    $_SESSION['overlay_settings'] = [];
    $_SESSION['custom_headlines'] = [];
    $_SESSION['monologue_settings'] = [];
    echo json_encode(['success' => true]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News Stream Overlay</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: transparent;
            color: <?= $current_theme['text'] ?>;
            overflow: hidden;
            opacity: <?= $opacity ?>;
        }


        .ai-monologue-container {
            position: fixed;
            <?php
            switch ($monologue_settings['image_position']) {
                case 'top-left':
                    echo 'top: 20px; left: 20px;';
                    break;
                case 'top-right':
                    echo 'top: 20px; right: 20px;';
                    break;
                case 'bottom-left':
                    echo 'bottom: 80px; left: 20px;';
                    break;
                case 'bottom-right':
                    echo 'bottom: 80px; right: 20px;';
                    break;
                case 'center':
                    echo 'top: 50%; left: 50%; transform: translate(-50%, -50%);';
                    break;
                default:
                    echo 'top: 20px; right: 20px;';
            }
            ?>
            width: 400px;
            background: transparent;
            backdrop-filter: blur(10px);
            border: 2px solid #0066CC;
            border-radius: <?= $monologue_settings['monologue_border_style'] === 'rounded' ? '20px' : '8px' ?>;
            padding: 20px;
            z-index: 2000;
            box-shadow: 0 10px 20px rgba(0, 102, 204, 0.2);
            animation: <?= $monologue_settings['monologue_animation'] ?> 3s ease-in-out infinite alternate;
            opacity: <?= $monologue_settings['monologue_opacity'] ?>;
            color: <?= $monologue_settings['monologue_text_color'] ?>;
            font-family: <?= $monologue_settings['monologue_font'] === 'default' ? 'inherit' : $monologue_settings['monologue_font'] ?>;
            <?= $content_mode !== 'ai_monologue' ? 'display: none;' : '' ?>
        }

        @keyframes aiGlow {
            0% { box-shadow: 0 10px 20px rgba(0, 102, 204, 0.2); }
            100% { box-shadow: 0 15px 30px rgba(0, 102, 204, 0.3); }
        }

        .ai-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }

        .ai-icon {
            width: 24px;
            height: 24px;
            background: linear-gradient(45deg, #FF6B6B, #4ECDC4);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
            animation: pulse 2s infinite;
        }

        .ai-title {
            color: #004C99;
            font-size: 16px;
            font-weight: 700;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .ai-headline {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 15px;
            border-left: 4px solid #FFD700;
        }

        .ai-headline-title {
            color: #004C99;
            font-size: <?= $current_font['title'] ?>;
            font-weight: 600;
            line-height: 1.4;
            margin-bottom: 8px;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .ai-headline-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            color: #0055AA;
        }

        .ai-source {
            background: #0066CC;
            color: white;
            padding: 2px 8px;
            border-radius: 8px;
            font-weight: 600;
        }

        .ai-image {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 12px;
            margin-top: 10px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            <?= !$monologue_settings['show_image'] ? 'display: none;' : '' ?>
        }

        .ai-monologue-indicator {
            background: rgba(0, 102, 204, 0.1);
            border-radius: 8px;
            padding: 8px 12px;
            text-align: center;
            font-size: 11px;
            color: #004C99;
            font-style: italic;
        }


        .news-ticker {
            position: fixed;
            <?= $ticker_position === 'top' ? 'top: 0;' : 'bottom: 40px;' ?>
            left: 0;
            right: 0;
            background: <?= $current_theme['overlay_bg'] ?>;
            backdrop-filter: blur(10px);
            border-<?= $ticker_position === 'top' ? 'bottom' : 'top' ?>: 2px solid <?= $current_theme['accent'] ?>;
            padding: 12px 0;
            z-index: 1000;
            <?= !$show_ticker || $ticker_position === 'hidden' || $content_mode === 'ai_monologue' ? 'display: none;' : '' ?>
        }

        .ticker-content {
            display: flex;
            align-items: center;
            white-space: nowrap;
            animation: scroll-left <?= $ticker_speed ?>s linear infinite;
        }

        .ticker-item {
            display: inline-flex;
            align-items: center;
            margin-right: 3rem;
            font-size: <?= $current_font['ticker'] ?>;
            font-weight: 500;
        }

        .ticker-item.ticker-custom {
            border-left: 3px solid #FFD700;
            padding-left: 12px;
        }

        .ticker-item.ticker-ai {
            border-left: 3px solid #00CFFF;
            padding-left: 12px;
        }

        .ticker-label {
            background: <?= $current_theme['accent'] ?>;
            color: <?= $current_theme['bg'] ?>;
            padding: 4px 12px;
            border-radius: 12px;
            font-weight: 600;
            font-size: calc(<?= $current_font['ticker'] ?> - 2px);
            margin-right: 12px;
        }

        .ticker-label.ai-label {
            background: linear-gradient(45deg, #00CFFF, #00A3FF);
        }

        .ticker-text {
            color: <?= $current_theme['text'] ?>;
        }

        .ticker-time {
            color: <?= $current_theme['text_secondary'] ?>;
            font-size: calc(<?= $current_font['ticker'] ?> - 2px);
            margin-left: 12px;
        }

        @keyframes scroll-left {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }


        .headlines-panel {
            position: fixed;
            <?php
            switch ($panel_position) {
                case 'left':
                    echo 'top: 20px; left: 20px;';
                    break;
                case 'top-right':
                    echo 'top: 20px; right: 20px;';
                    break;
                case 'top-left':
                    echo 'top: 20px; left: 20px;';
                    break;
                case 'right':
                default:
                    echo 'top: 20px; right: 20px;';
                    break;
            }
            ?>
            width: 350px;
            background: <?= $current_theme['overlay_bg'] ?>;
            backdrop-filter: blur(20px);
            border: 1px solid <?= $current_theme['border'] ?>;
            border-radius: 16px;
            padding: 20px;
            max-height: 80vh;
            overflow-y: auto;
            z-index: 1001;
            <?= !$show_panel || $panel_position === 'hidden' || $content_mode === 'ai_monologue' ? 'display: none;' : '' ?>
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid <?= $current_theme['border'] ?>;
        }

        .panel-title {
            font-size: <?= $current_font['title'] ?>;
            font-weight: 700;
            color: <?= $current_theme['text'] ?>;
        }

        .live-indicator {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: calc(<?= $current_font['panel'] ?> - 1px);
            color: <?= $current_theme['accent'] ?>;
            font-weight: 600;
        }

        .live-dot {
            width: 8px;
            height: 8px;
            background: <?= $current_theme['accent'] ?>;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        .headline-item {
            margin-bottom: 16px;
            padding: 12px;
            background: rgba(<?= hexToRgb($current_theme['border']) ?>, 0.3);
            border-radius: 12px;
            border-left: 3px solid <?= $current_theme['accent'] ?>;
            transition: all 0.3s ease;
        }

        .headline-item.custom-headline {
            border-left-color: #FFD700;
            background: rgba(255, 215, 0, 0.1);
        }

        .headline-item.ai-headline {
            border-left-color: #00CFFF;
            background: rgba(0, 207, 255, 0.1);
        }

        .headline-item:hover {
            background: rgba(<?= hexToRgb($current_theme['border']) ?>, 0.5);
            transform: translateX(4px);
        }

        .headline-title {
            font-size: <?= $current_font['panel'] ?>;
            font-weight: 600;
            color: <?= $current_theme['text'] ?>;
            line-height: 1.4;
            margin-bottom: 6px;
        }

        .headline-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: calc(<?= $current_font['panel'] ?> - 2px);
        }

        .headline-source {
            background: <?= $current_theme['accent'] ?>;
            color: <?= $current_theme['bg'] ?>;
            padding: 2px 8px;
            border-radius: 8px;
            font-weight: 600;
        }

        .headline-source.custom-source {
            background: #FFD700;
            color: #000;
        }

        .headline-source.ai-source {
            background: linear-gradient(45deg, #00CFFF, #00A3FF);
            color: white;
        }

        .headline-time {
            color: <?= $current_theme['text_secondary'] ?>;
            <?= !$show_timestamps ? 'display: none;' : '' ?>
        }


        .breaking-alert {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: linear-gradient(135deg, #ff4757, #ff3742);
            color: white;
            padding: 20px 30px;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(255, 71, 87, 0.4);
            text-align: center;
            animation: breakingAlert 0.5s ease;
            z-index: 2000;
            max-width: 80%;
            <?= !$show_breaking ? 'display: none;' : '' ?>
        }

        .breaking-label {
            font-size: calc(<?= $current_font['title'] ?> - 1px);
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 8px;
            animation: flash 1s infinite;
        }

        .breaking-text {
            font-size: <?= $current_font['title'] ?>;
            font-weight: 600;
            line-height: 1.4;
        }

        @keyframes breakingAlert {
            0% {
                opacity: 0;
                transform: translate(-50%, -50%) scale(0.8);
            }
            100% {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }
        }

        @keyframes flash {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }


        .watermark {
            position: fixed;
            bottom: 8px;
            right: 20px;
            background: rgba(<?= hexToRgb($current_theme['bg']) ?>, 0.6);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(<?= hexToRgb($current_theme['border']) ?>, 0.5);
            border-radius: 20px;
            padding: 6px 16px;
            font-size: calc(<?= $current_font['panel'] ?> - 2px);
            font-weight: 500;
            color: <?= $current_theme['text_secondary'] ?>;
            z-index: 999;
            opacity: 0.7;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }

        .watermark:hover {
            opacity: 1;
            background: rgba(<?= hexToRgb($current_theme['bg']) ?>, 0.8);
            color: <?= $current_theme['text'] ?>;
            transform: translateY(-1px);
        }

        .creator-name {
            background: linear-gradient(135deg, <?= $current_theme['accent'] ?>, <?= adjustBrightness($current_theme['accent'], -20) ?>);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 600;
        }


        .mode-indicator {
            position: fixed;
            top: 10px;
            left: 10px;
            background: rgba(<?= hexToRgb($current_theme['bg']) ?>, 0.8);
            border: 1px solid <?= $current_theme['border'] ?>;
            border-radius: 8px;
            padding: 4px 8px;
            font-size: calc(<?= $current_font['panel'] ?> - 3px);
            color: <?= $current_theme['text_secondary'] ?>;
            z-index: 998;
            opacity: 0.6;
        }

        .mode-indicator.auto { border-left: 3px solid #2ecc71; }
        .mode-indicator.manual { border-left: 3px solid <?= $current_theme['accent'] ?>; }
        .mode-indicator.custom-only { border-left: 3px solid #FFD700; }
        .mode-indicator.ai-monologue { border-left: 3px solid #00CFFF; }


        .error-message {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(231, 76, 60, 0.9);
            color: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            z-index: 2001;
        }


        .empty-state {
            text-align: center;
            padding: 2rem;
            color: <?= $current_theme['text_secondary'] ?>;
        }


        @media (max-width: 1280px) {
            .headlines-panel, .ai-monologue-container {
                width: 300px;
                right: 10px;
                top: 10px;
            }
            
            .ticker-item {
                font-size: calc(<?= $current_font['ticker'] ?> - 2px);
                margin-right: 2rem;
            }
        }

        @media (max-width: 720px) {
            .headlines-panel, .ai-monologue-container {
                width: 250px;
                padding: 15px;
            }
            
            .headline-title {
                font-size: calc(<?= $current_font['panel'] ?> - 1px);
            }
        }


        .headlines-panel::-webkit-scrollbar {
            width: 4px;
        }

        .headlines-panel::-webkit-scrollbar-track {
            background: transparent;
        }

        .headlines-panel::-webkit-scrollbar-thumb {
            background: <?= $current_theme['accent'] ?>;
            border-radius: 2px;
        }


        .fade-in {
            animation: fadeIn 0.5s ease;
        }

        .fade-out {
            animation: fadeOut 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
    </style>
</head>
<body>

    <div class="mode-indicator <?= $content_mode ?>">
        <?php
        switch ($content_mode) {
            case 'auto':
                echo 'AUTO MODE';
                break;
            case 'manual':
                echo 'MANUAL MODE';
                break;
            case 'custom_only':
                echo 'CUSTOM ONLY';
                break;
            case 'ai_monologue':
                echo 'AI MONOLOGUE';
                break;
        }
        ?>
    </div>


    <?php if ($error): ?>
        <div class="error-message">
            <strong>Error:</strong> <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>


    <?php if ($content_mode === 'ai_monologue'): ?>
        <div class="ai-monologue-container">
            <div class="ai-header">
                <div class="ai-icon">🤖</div>
                <div class="ai-title">AI Monologue Mode</div>
            </div>
            
            <?php if ($monologue_settings['selected_headline']): ?>
                <div class="ai-headline">
                    <div class="ai-headline-title">
                        <?= htmlspecialchars($monologue_settings['selected_headline']['title']) ?>
                    </div>
                    <div class="ai-headline-meta">
                        <span class="ai-source">
                            <?= htmlspecialchars($monologue_settings['selected_headline']['source']['name']) ?>
                        </span>
                        <span><?= timeAgo($monologue_settings['selected_headline']['publishedAt']) ?></span>
                    </div>
                    <?php if ($monologue_settings['show_image'] && !empty($monologue_settings['selected_headline']['urlToImage'])): ?>
                        <img src="<?= htmlspecialchars($monologue_settings['selected_headline']['urlToImage']) ?>" 
                             alt="News image" class="ai-image">
                    <?php endif; ?>
                </div>
                
                <?php if (!empty($monologue_settings['generated_monologue'])): ?>

                <?php else: ?>
                    <div class="ai-monologue-indicator">
                        ⚠️ No monologue generated yet
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="ai-headline">
                    <div class="ai-headline-title">No headline selected</div>
                    <div class="ai-monologue-indicator">
                        Please select a headline in the control panel
                    </div>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>


    <?php if ($show_ticker && $ticker_position !== 'hidden' && $content_mode !== 'ai_monologue' && !empty($headlines)): ?>
        <div class="news-ticker">
            <div class="ticker-content">
                <?php foreach ($headlines as $index => $headline): ?>
                    <?php 
                    $isCustom = isset($custom_headlines[$index]) && $content_mode !== 'auto';
                    $isAI = isset($headline['isAIMode']) && $headline['isAIMode'];
                    $timeAgoText = $show_timestamps ? timeAgo($headline['publishedAt']) : '';
                    $tickerClass = $isAI ? 'ticker-ai' : ($isCustom ? 'ticker-custom' : '');
                    $labelClass = $isAI ? 'ai-label' : ($isCustom ? 'custom-source' : '');
                    ?>
                    <div class="ticker-item <?= $tickerClass ?>">
                        <?php if ($show_sources): ?>
                            <span class="ticker-label <?= $labelClass ?>">
                                <?= htmlspecialchars($headline['source']['name']) ?>
                            </span>
                        <?php endif; ?>
                        <span class="ticker-text"><?= htmlspecialchars($headline['title']) ?></span>
                        <?php if ($timeAgoText): ?>
                            <span class="ticker-time"><?= $timeAgoText ?></span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>


    <?php if ($show_panel && $panel_position !== 'hidden' && $content_mode !== 'ai_monologue'): ?>
        <div class="headlines-panel">
            <div class="panel-header">
                <div class="panel-title">
                    <?php
                    switch ($content_mode) {
                        case 'auto':
                            echo 'Latest Headlines';
                            break;
                        case 'manual':
                            echo 'Mixed Headlines';
                            break;
                        case 'custom_only':
                            echo 'Custom Headlines';
                            break;
                    }
                    ?>
                </div>
                <div class="live-indicator">
                    <div class="live-dot"></div>
                    <?= strtoupper($content_mode) ?>
                </div>
            </div>
            
            <div class="headlines-list">
                <?php if (empty($headlines)): ?>
                    <div class="empty-state">
                        <p>No headlines available</p>
                        <?php if ($content_mode === 'custom_only'): ?>
                            <small>Add custom headlines in the control panel</small>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <?php foreach ($headlines as $index => $headline): ?>
                        <?php 
                        $isCustom = isset($custom_headlines[$index]) && $content_mode !== 'auto';
                        $isAI = isset($headline['isAIMode']) && $headline['isAIMode'];
                        $timeAgoText = $show_timestamps ? timeAgo($headline['publishedAt']) : '';
                        $headlineClass = $isAI ? 'ai-headline' : ($isCustom ? 'custom-headline' : '');
                        $sourceClass = $isAI ? 'ai-source' : ($isCustom ? 'custom-source' : '');
                        ?>
                        <div class="headline-item <?= $headlineClass ?>">
                            <div class="headline-title">
                                <?= htmlspecialchars(strlen($headline['title']) > 80 ? substr($headline['title'], 0, 80) . '...' : $headline['title']) ?>
                            </div>
                            <div class="headline-meta">
                                <?php if ($show_sources): ?>
                                    <span class="headline-source <?= $sourceClass ?>">
                                        <?= htmlspecialchars($headline['source']['name']) ?>
                                    </span>
                                <?php endif; ?>
                                <?php if ($timeAgoText): ?>
                                    <span class="headline-time"><?= $timeAgoText ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>


    <?php if ($show_breaking): ?>
        <div class="breaking-alert" id="breakingAlert" style="display: none;">
            <div class="breaking-label">BREAKING NEWS</div>
            <div class="breaking-text" id="breakingText"></div>
        </div>
    <?php endif; ?>


    <div class="watermark">
        Made By <span class="creator-name">TheHolyOneZ</span>
    </div>

    <script>

        const config = {
            refreshRate: <?= $refresh_rate * 1000 ?>, 
            contentMode: '<?= $content_mode ?>',
            filter: '<?= $filter ?>',
            limit: <?= $limit ?>,
            showBreaking: <?= $show_breaking ? 'true' : 'false' ?>,
            customHeadlinesCount: <?= count($custom_headlines) ?>,
            hasMonologue: <?= !empty($monologue_settings['generated_monologue']) ? 'true' : 'false' ?>
        };


        if (config.refreshRate > 0) {
            setInterval(() => {

                if (config.contentMode !== 'custom_only' && config.contentMode !== 'ai_monologue') {
                    window.location.reload();
                } else if (config.contentMode === 'custom_only' && config.customHeadlinesCount === 0) {

                    window.location.reload();
                }
            }, config.refreshRate);
        }


        if (config.showBreaking && config.contentMode !== 'ai_monologue') {
            const headlines = <?= json_encode($headlines) ?>;
            const breakingKeywords = ['breaking', 'urgent', 'alert', 'emergency', 'developing'];
            
            headlines.forEach(headline => {
                const title = headline.title.toLowerCase();
                const isBreaking = breakingKeywords.some(keyword => title.includes(keyword));
                
                if (isBreaking) {
                    showBreakingNews(headline.title);
                }
            });
        }

        function showBreakingNews(text) {
            const breakingAlert = document.getElementById('breakingAlert');
            const breakingText = document.getElementById('breakingText');
            
            if (!breakingAlert || !breakingText) return;


            const lastBreaking = localStorage.getItem('lastBreakingNews');
            if (lastBreaking === text) return;
            
            localStorage.setItem('lastBreakingNews', text);
            
            breakingText.textContent = text;
            breakingAlert.style.display = 'block';
            breakingAlert.classList.add('fade-in');


            setTimeout(() => {
                breakingAlert.classList.add('fade-out');
                setTimeout(() => {
                    breakingAlert.style.display = 'none';
                    breakingAlert.classList.remove('fade-in', 'fade-out');
                }, 500);
            }, 10000);
        }


        if (config.contentMode === 'ai_monologue') {
            console.log('AI Monologue Mode Active');
            console.log('Monologue available:', config.hasMonologue);
            

            document.addEventListener('keydown', function(e) {
                if (e.ctrlKey && e.key === 'c' && e.shiftKey) {
                    e.preventDefault();
                    copyMonologueToClipboard();
                }
            });
        }

        function copyMonologueToClipboard() {
            const monologue = <?= json_encode($monologue_settings['generated_monologue'] ?? '') ?>;
            if (monologue) {
                navigator.clipboard.writeText(monologue).then(() => {
                    showNotification('Monologue copied to clipboard!');
                }).catch(err => {
                    console.error('Failed to copy monologue: ', err);
                });
            }
        }

        function showNotification(message) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                left: 50%;
                transform: translateX(-50%);
                background: rgba(139, 92, 246, 0.9);
                color: white;
                padding: 10px 20px;
                border-radius: 8px;
                z-index: 3000;
                font-size: 14px;
                font-weight: 500;
            `;
            notification.textContent = message;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }


        console.log('Stream Overlay Loaded');
        console.log('Content Mode:', config.contentMode);
        console.log('Custom Headlines:', config.customHeadlinesCount);
        console.log('Auto Refresh:', config.refreshRate > 0 ? `${config.refreshRate/1000}s` : 'Disabled');
        
        if (config.contentMode === 'ai_monologue') {
            console.log('AI Monologue Mode - Use Ctrl+Shift+C to copy monologue');
        }


        window.streamOverlayAPI = {
            copyMonologue: copyMonologueToClipboard,
            showBreaking: showBreakingNews,
            getConfig: () => config
        };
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