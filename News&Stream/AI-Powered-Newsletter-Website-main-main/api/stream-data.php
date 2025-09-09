<?php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Cache-Control: no-cache, must-revalidate');

require_once '../includes/NewsAPI.php';


$default_settings = [
    'filter' => 'top',
    'limit' => 5,
    'content_mode' => 'auto',
    'use_custom_headlines' => false
];

$settings = array_merge($default_settings, $_SESSION['overlay_settings'] ?? []);
$custom_headlines = $_SESSION['custom_headlines'] ?? [];


$filter = $_GET['filter'] ?? $settings['filter'];
$limit = min((int)($_GET['limit'] ?? $settings['limit']), 20);
$format = $_GET['format'] ?? 'json';
$mode = $_GET['mode'] ?? $settings['content_mode'];

try {
    $headlines = [];
    $custom_count = 0;
    $api_count = 0;
    
    switch ($mode) {
        case 'auto':

            $api_headlines = fetchApiNews($filter, $limit);
            $headlines = array_map(function($article, $index) {
                return formatApiHeadline($article, $index);
            }, $api_headlines, array_keys($api_headlines));
            $api_count = count($headlines);
            break;
            
        case 'manual':

            $headlines = [];
            

            for ($i = 0; $i < $limit; $i++) {
                if (isset($custom_headlines[$i])) {
                    $headlines[] = formatCustomHeadline($custom_headlines[$i], $i);
                    $custom_count++;
                }
            }
            

            $remaining_slots = $limit - count($headlines);
            if ($remaining_slots > 0) {
                $api_headlines = fetchApiNews($filter, $remaining_slots);
                foreach ($api_headlines as $index => $article) {
                    $headlines[] = formatApiHeadline($article, count($headlines));
                    $api_count++;
                }
            }
            break;
            
        case 'custom_only':

            $headlines = [];
            
            for ($i = 0; $i < $limit; $i++) {
                if (isset($custom_headlines[$i])) {
                    $headlines[] = formatCustomHeadline($custom_headlines[$i], $i);
                    $custom_count++;
                }
            }
            

            if (empty($headlines)) {
                $headlines = [
                    [
                        'id' => 1,
                        'title' => 'No custom headlines configured',
                        'source' => 'SYSTEM',
                        'publishedAt' => date('c'),
                        'url' => '#',
                        'image' => null,
                        'category' => 'system',
                        'priority' => 1,
                        'isCustom' => false
                    ]
                ];
            }
            break;
            
        default:
            throw new Exception('Invalid content mode: ' . $mode);
    }
    

    if ($format === 'xml') {
        header('Content-Type: application/xml');
        echo generateXML($headlines, $mode, $custom_count, $api_count);
    } else {
        echo json_encode([
            'success' => true,
            'timestamp' => date('c'),
            'count' => count($headlines),
            'custom_count' => $custom_count,
            'api_count' => $api_count,
            'mode' => $mode,
            'filter' => $filter,
            'headlines' => $headlines,
            'meta' => [
                'refreshRate' => $settings['refresh_rate'] ?? 30,
                'apiCalls' => getApiCallCount(),
                'nextUpdate' => date('c', time() + ($settings['refresh_rate'] ?? 30)),
                'contentMode' => $mode,
                'customHeadlinesAvailable' => count($custom_headlines)
            ]
        ], JSON_PRETTY_PRINT);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'timestamp' => date('c'),
        'mode' => $mode ?? 'unknown'
    ]);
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

function formatApiHeadline($article, $index) {
    return [
        'id' => $index + 1,
        'title' => $article['title'],
        'source' => $article['source']['name'],
        'image' => $article['image'] ?? null,
        'publishedAt' => $article['publishedAt'],
        'url' => $article['url'],
        'category' => detectCategory($article['title'] . ' ' . ($article['description'] ?? '')),
        'priority' => calculatePriority($article),
        'isCustom' => false
    ];
}

function formatCustomHeadline($custom, $index) {
    return [
        'id' => $index + 1,
        'title' => $custom['title'],
        'source' => $custom['source'],
        'image' => $custom['image'] ?? null,
        'publishedAt' => $custom['publishedAt'],
        'url' => $custom['url'],
        'category' => 'custom',
        'priority' => 8, 
        'isCustom' => true
    ];
}

function detectCategory($text) {
    $text = strtolower($text);
    
    if (preg_match('/\b(ai|artificial intelligence|machine learning|tech|startup|software)\b/', $text)) {
        return 'technology';
    } elseif (preg_match('/\b(business|finance|economy|market|stock|investment)\b/', $text)) {
        return 'business';
    } elseif (preg_match('/\b(science|research|study|discovery|innovation)\b/', $text)) {
        return 'science';
    }
    
    return 'general';
}

function calculatePriority($article) {
    $priority = 1;
    

    $hoursOld = (time() - strtotime($article['publishedAt'])) / 3600;
    if ($hoursOld < 1) $priority += 3;
    elseif ($hoursOld < 6) $priority += 2;
    elseif ($hoursOld < 24) $priority += 1;
    

    $highPrioritySources = ['Reuters', 'BBC', 'CNN', 'TechCrunch', 'Wired', 'Associated Press'];
    if (in_array($article['source']['name'], $highPrioritySources)) {
        $priority += 2;
    }
    

    $trendingKeywords = ['AI', 'ChatGPT', 'cryptocurrency', 'climate', 'election', 'breaking'];
    $title = strtolower($article['title']);
    foreach ($trendingKeywords as $keyword) {
        if (stripos($title, strtolower($keyword)) !== false) {
            $priority += 1;
            break;
        }
    }
    
    return min($priority, 10);
}

function generateXML($data, $mode, $custom_count, $api_count) {
    $xml = new SimpleXMLElement('<headlines/>');
    $xml->addAttribute('timestamp', date('c'));
    $xml->addAttribute('count', count($data));
    $xml->addAttribute('mode', $mode);
    $xml->addAttribute('custom_count', $custom_count);
    $xml->addAttribute('api_count', $api_count);
    
    foreach ($data as $item) {
        $headline = $xml->addChild('headline');
        $headline->addAttribute('id', $item['id']);
        $headline->addAttribute('priority', $item['priority']);
        $headline->addAttribute('isCustom', $item['isCustom'] ? 'true' : 'false');
        $headline->addChild('title', htmlspecialchars($item['title']));
        $headline->addChild('source', htmlspecialchars($item['source']));
        $headline->addChild('category', $item['category']);
        $headline->addChild('publishedAt', $item['publishedAt']);
        if ($item['image']) {
            $headline->addChild('image', htmlspecialchars($item['image']));
        }
        $headline->addChild('url', htmlspecialchars($item['url']));
    }
    
    return $xml->asXML();
}

function getApiCallCount() {
    $logFile = '../cache/api_calls.log';
    if (file_exists($logFile)) {
        $calls = file_get_contents($logFile);
        return (int)$calls;
    }
    return 0;
}


function logApiCall() {
    $logFile = '../cache/api_calls.log';
    $currentCount = getApiCallCount();
    file_put_contents($logFile, $currentCount + 1);
}


if (isset($api_count) && $api_count > 0) {
    logApiCall();
}
?>