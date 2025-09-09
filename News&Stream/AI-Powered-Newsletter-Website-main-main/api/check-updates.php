<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../includes/NewsAPI.php';

$newsAPI = new NewsAPI();
$filter = $_GET['filter'] ?? 'top';
$lastCheck = $_GET['lastCheck'] ?? date('c', strtotime('-1 hour'));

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
        $articles = $response['articles'];
        

        $newArticles = array_filter($articles, function($article) use ($lastCheck) {
            return strtotime($article['publishedAt']) > strtotime($lastCheck);
        });
        
        $hasUpdates = count($newArticles) > 0;
        
        echo json_encode([
            'success' => true,
            'hasUpdates' => $hasUpdates,
            'newCount' => count($newArticles),
            'totalArticles' => count($articles),
            'lastChecked' => date('c'),
            'filter' => $filter
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'hasUpdates' => false,
            'newCount' => 0,
            'lastChecked' => date('c')
        ]);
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