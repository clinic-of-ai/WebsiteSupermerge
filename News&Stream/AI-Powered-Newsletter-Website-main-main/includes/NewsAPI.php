<?php
require_once 'config/config.php';

class NewsAPI {
    private $apiKey;
    private $baseUrl;
    private $cacheDir;
    
    public function __construct() {
        $this->apiKey = GNEWS_API_KEY;
        $this->baseUrl = GNEWS_BASE_URL;
        

        $this->cacheDir = $this->getCacheDirectory();
        $this->ensureCacheDirectory();
    }
    
    private function getCacheDirectory() {

        $possiblePaths = [
            __DIR__ . '/../cache',
            'cache',
            '../cache'
        ];
        
        foreach ($possiblePaths as $path) {
            if (@is_dir($path) || $this->createDirectory($path)) {
                return $path;
            }
        }
        

        return __DIR__ . '/../cache';
    }
    
    private function createDirectory($path) {
        try {
            if (!@is_dir($path)) {
                return @mkdir($path, 0755, true);
            }
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function ensureCacheDirectory() {
        if (!@is_dir($this->cacheDir)) {
            @$this->createDirectory($this->cacheDir);
        }
    }
    
    public function fetchNews($params = []) {
        $defaultParams = [
            'token' => $this->apiKey,
            'lang' => 'en',
            'country' => 'us',
            'max' => MAX_ARTICLES
        ];
        
        $queryParams = array_merge($defaultParams, $params);
        $url = $this->baseUrl . 'search?' . http_build_query($queryParams);
        

        $cacheKey = md5($url);
        $cachedData = $this->getFromCache($cacheKey);
        
        if ($cachedData) {
            return json_decode($cachedData, true);
        }
        

        $response = $this->makeRequest($url);
        
        if ($response) {
            $this->saveToCache($cacheKey, $response);
            return json_decode($response, true);
        }
        
        return null;
    }
    
    private function makeRequest($url) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_USERAGENT, 'NewsAggregator/1.0');
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            error_log("cURL Error: " . $error);
            return null;
        }
        
        if ($httpCode !== 200) {
            error_log("HTTP Error: " . $httpCode);
            return null;
        }
        
        return $response;
    }
    
    private function getFromCache($key) {
        $cacheFile = $this->cacheDir . "/{$key}.json";
        try {
            if (@file_exists($cacheFile) && (time() - @filemtime($cacheFile)) < CACHE_DURATION) {
                return @file_get_contents($cacheFile);
            }
        } catch (Exception $e) {

        }
        return null;
    }
    
    private function saveToCache($key, $data) {
        try {
            $cacheFile = $this->cacheDir . "/{$key}.json";
            @file_put_contents($cacheFile, $data);
        } catch (Exception $e) {

        }
    }
    
    public function getTopHeadlines() {
        try {
            $url = "https://gnews.io/api/v4/top-headlines?token={$this->apiKey}&lang=en&max=10";
            $response = $this->makeRequest($url);
            
            if ($response) {
                $data = json_decode($response, true);
                if (json_last_error() === JSON_ERROR_NONE && isset($data['articles'])) {

                    foreach ($data['articles'] as &$article) {
                        if (empty($article['image'])) {

                            if (!empty($article['content'])) {
                                preg_match('/<img[^>]+src="([^">]+)"/', $article['content'], $matches);
                                if (!empty($matches[1])) {
                                    $article['image'] = $matches[1];
                                }
                            }
                        }
                        

                        if (!empty($article['image'])) {
                            $article['urlToImage'] = $article['image'];
                        } else {
                            $article['urlToImage'] = null;
                        }
                    }
                    return $data;
                }
            }
            return null;
        } catch (Exception $e) {
            error_log("Error fetching top headlines: " . $e->getMessage());
            return null;
        }
    }

    public function searchByKeyword($keyword) {
        try {
            $url = "https://gnews.io/api/v4/search?token={$this->apiKey}&q=" . urlencode($keyword) . "&lang=en&max=10";
            $response = $this->makeRequest($url);
            
            if ($response) {
                $data = json_decode($response, true);
                if (json_last_error() === JSON_ERROR_NONE && isset($data['articles'])) {

                    foreach ($data['articles'] as &$article) {
                        if (empty($article['image'])) {

                            if (!empty($article['content'])) {
                                preg_match('/<img[^>]+src="([^">]+)"/', $article['content'], $matches);
                                if (!empty($matches[1])) {
                                    $article['image'] = $matches[1];
                                }
                            }
                        }
                        

                        if (!empty($article['image'])) {
                            $article['urlToImage'] = $article['image'];
                        } else {
                            $article['urlToImage'] = null;
                        }
                    }
                    return $data;
                }
            }
            return null;
        } catch (Exception $e) {
            error_log("Error searching news: " . $e->getMessage());
            return null;
        }
    }
}
?>
