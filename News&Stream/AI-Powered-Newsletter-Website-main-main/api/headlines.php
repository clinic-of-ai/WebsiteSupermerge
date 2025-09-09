<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../includes/NewsAPI.php';

$newsAPI = new NewsAPI();
$filter = $_GET['filter'] ?? 'top';
$limit = min((int)($_GET['limit'] ?? 10), 50);

try {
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
        $headlines = array_slice($response['articles'], 0, $limit);
        

        $streamData = array_map(function($article) {
            return [
                'title' => $article['title'],
                'source' => $article['source']['name'],
                'image' => $article['image'] ?? null,
                'publishedAt' => $article['publishedAt'],
                'url' => $article['url']
            ];
        }, $headlines);
        
        echo json_encode([
            'success' => true,
            'count' => count($streamData),
            'headlines' => $streamData,
            'timestamp' => date('c')
        ]);
    } else {
        throw new Exception('No articles found');
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'timestamp' => date('c')
    ]);
}
?>