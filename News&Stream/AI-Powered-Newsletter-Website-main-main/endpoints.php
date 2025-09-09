<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

define('GNEWS_API_KEY', '2ba7fe16d6e4388dcb48832ee321dcfd'); 
define('GNEWS_API_URL', 'https://gnews.io/api/v4/');

class GNewsAPI {
    private $apiKey;
    private $baseUrl;

    public function __construct($apiKey) {
        $this->apiKey = $apiKey;
        $this->baseUrl = GNEWS_API_URL;
    }

    public function search($params = []) {
        $queryParams = array_merge([
            'token' => $this->apiKey,
            'max' => 10,
            'sortby' => 'publishedAt'
        ], $params);

        $url = $this->baseUrl . 'search?' . http_build_query($queryParams);
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            throw new Exception("API request failed with status code: " . $httpCode);
        }

        return json_decode($response, true);
    }
}

$gnewsAPI = new GNewsAPI(GNEWS_API_KEY);
$articles = [];
$error = null;

$searchParams = [
    'q' => $_GET['q'] ?? '',
    'lang' => $_GET['lang'] ?? '',
    'country' => $_GET['country'] ?? '',
    'max' => $_GET['max'] ?? 10,
    'in' => $_GET['in'] ?? 'title,description',
    'nullable' => $_GET['nullable'] ?? '',
    'from' => $_GET['from'] ?? '',
    'to' => $_GET['to'] ?? '',
    'sortby' => $_GET['sortby'] ?? 'publishedAt',
    'page' => $_GET['page'] ?? 1,
    'expand' => $_GET['expand'] ?? '',
    'category' => $_GET['category'] ?? 'general'
];

try {
    if (!empty($searchParams['q'])) {
        $response = $gnewsAPI->search($searchParams);
        if ($response && isset($response['articles'])) {
            $articles = $response['articles'];
        }
    }
} catch (Exception $e) {
    $error = "Failed to fetch news: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TheZ's News Hub - Advanced Search</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">TheZ's<span>News</span> Hub</div>
                <nav class="nav-filters">
                    <a href="index.php" class="filter-btn">Back to Home</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="container">
        <section class="hero-section">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Advanced <span class="highlight">News</span> Search</h1>
                </div>
                <div class="hero-description">
                    <p>Search through millions of news articles with advanced filters. Find exactly what you're looking for with our powerful search capabilities.</p>
                </div>
            </div>
        </section>

        <section class="search-section">
            <form class="search-container" method="GET">
                <div class="search-header">
                    <h2>Advanced Search Options</h2>
                    <p>Customize your news search with multiple filters</p>
                </div>

                <div class="search-filters">
                    <div class="search-group">
                        <label>Search Keywords</label>
                        <input type="text" 
                               class="search-input" 
                               name="q" 
                               placeholder="Enter keywords (use quotes for special chars)..." 
                               value="<?= htmlspecialchars($searchParams['q']) ?>">
                    </div>

                    <div class="search-group">
                        <label>Language</label>
                        <select name="lang" class="search-input">
                            <option value="">Any Language</option>
                            <option value="ar" <?= $searchParams['lang'] === 'ar' ? 'selected' : '' ?>>Arabic</option>
                            <option value="zh" <?= $searchParams['lang'] === 'zh' ? 'selected' : '' ?>>Chinese</option>
                            <option value="nl" <?= $searchParams['lang'] === 'nl' ? 'selected' : '' ?>>Dutch</option>
                            <option value="en" <?= $searchParams['lang'] === 'en' ? 'selected' : '' ?>>English</option>
                            <option value="fr" <?= $searchParams['lang'] === 'fr' ? 'selected' : '' ?>>French</option>
                            <option value="de" <?= $searchParams['lang'] === 'de' ? 'selected' : '' ?>>German</option>
                            <option value="el" <?= $searchParams['lang'] === 'el' ? 'selected' : '' ?>>Greek</option>
                            <option value="he" <?= $searchParams['lang'] === 'he' ? 'selected' : '' ?>>Hebrew</option>
                            <option value="hi" <?= $searchParams['lang'] === 'hi' ? 'selected' : '' ?>>Hindi</option>
                            <option value="it" <?= $searchParams['lang'] === 'it' ? 'selected' : '' ?>>Italian</option>
                            <option value="ja" <?= $searchParams['lang'] === 'ja' ? 'selected' : '' ?>>Japanese</option>
                            <option value="ml" <?= $searchParams['lang'] === 'ml' ? 'selected' : '' ?>>Malayalam</option>
                            <option value="mr" <?= $searchParams['lang'] === 'mr' ? 'selected' : '' ?>>Marathi</option>
                            <option value="no" <?= $searchParams['lang'] === 'no' ? 'selected' : '' ?>>Norwegian</option>
                            <option value="pt" <?= $searchParams['lang'] === 'pt' ? 'selected' : '' ?>>Portuguese</option>
                            <option value="ro" <?= $searchParams['lang'] === 'ro' ? 'selected' : '' ?>>Romanian</option>
                            <option value="ru" <?= $searchParams['lang'] === 'ru' ? 'selected' : '' ?>>Russian</option>
                            <option value="es" <?= $searchParams['lang'] === 'es' ? 'selected' : '' ?>>Spanish</option>
                            <option value="sv" <?= $searchParams['lang'] === 'sv' ? 'selected' : '' ?>>Swedish</option>
                            <option value="ta" <?= $searchParams['lang'] === 'ta' ? 'selected' : '' ?>>Tamil</option>
                            <option value="te" <?= $searchParams['lang'] === 'te' ? 'selected' : '' ?>>Telugu</option>
                            <option value="uk" <?= $searchParams['lang'] === 'uk' ? 'selected' : '' ?>>Ukrainian</option>
                        </select>
                    </div>

                    <div class="search-group">
                        <label>Country</label>
                        <select name="country" class="search-input">
                            <option value="">Any Country</option>
                            <option value="au" <?= $searchParams['country'] === 'au' ? 'selected' : '' ?>>Australia</option>
                            <option value="br" <?= $searchParams['country'] === 'br' ? 'selected' : '' ?>>Brazil</option>
                            <option value="ca" <?= $searchParams['country'] === 'ca' ? 'selected' : '' ?>>Canada</option>
                            <option value="cn" <?= $searchParams['country'] === 'cn' ? 'selected' : '' ?>>China</option>
                            <option value="eg" <?= $searchParams['country'] === 'eg' ? 'selected' : '' ?>>Egypt</option>
                            <option value="fr" <?= $searchParams['country'] === 'fr' ? 'selected' : '' ?>>France</option>
                            <option value="de" <?= $searchParams['country'] === 'de' ? 'selected' : '' ?>>Germany</option>
                            <option value="gr" <?= $searchParams['country'] === 'gr' ? 'selected' : '' ?>>Greece</option>
                            <option value="hk" <?= $searchParams['country'] === 'hk' ? 'selected' : '' ?>>Hong Kong</option>
                            <option value="in" <?= $searchParams['country'] === 'in' ? 'selected' : '' ?>>India</option>
                            <option value="ie" <?= $searchParams['country'] === 'ie' ? 'selected' : '' ?>>Ireland</option>
                            <option value="il" <?= $searchParams['country'] === 'il' ? 'selected' : '' ?>>Israel</option>
                            <option value="it" <?= $searchParams['country'] === 'it' ? 'selected' : '' ?>>Italy</option>
                            <option value="jp" <?= $searchParams['country'] === 'jp' ? 'selected' : '' ?>>Japan</option>
                            <option value="nl" <?= $searchParams['country'] === 'nl' ? 'selected' : '' ?>>Netherlands</option>
                            <option value="no" <?= $searchParams['country'] === 'no' ? 'selected' : '' ?>>Norway</option>
                            <option value="pk" <?= $searchParams['country'] === 'pk' ? 'selected' : '' ?>>Pakistan</option>
                            <option value="pe" <?= $searchParams['country'] === 'pe' ? 'selected' : '' ?>>Peru</option>
                            <option value="ph" <?= $searchParams['country'] === 'ph' ? 'selected' : '' ?>>Philippines</option>
                            <option value="pt" <?= $searchParams['country'] === 'pt' ? 'selected' : '' ?>>Portugal</option>
                            <option value="ro" <?= $searchParams['country'] === 'ro' ? 'selected' : '' ?>>Romania</option>
                            <option value="ru" <?= $searchParams['country'] === 'ru' ? 'selected' : '' ?>>Russian Federation</option>
                            <option value="sg" <?= $searchParams['country'] === 'sg' ? 'selected' : '' ?>>Singapore</option>
                            <option value="es" <?= $searchParams['country'] === 'es' ? 'selected' : '' ?>>Spain</option>
                            <option value="se" <?= $searchParams['country'] === 'se' ? 'selected' : '' ?>>Sweden</option>
                            <option value="ch" <?= $searchParams['country'] === 'ch' ? 'selected' : '' ?>>Switzerland</option>
                            <option value="tw" <?= $searchParams['country'] === 'tw' ? 'selected' : '' ?>>Taiwan</option>
                            <option value="ua" <?= $searchParams['country'] === 'ua' ? 'selected' : '' ?>>Ukraine</option>
                            <option value="gb" <?= $searchParams['country'] === 'gb' ? 'selected' : '' ?>>United Kingdom</option>
                            <option value="us" <?= $searchParams['country'] === 'us' ? 'selected' : '' ?>>United States</option>
                        </select>
                    </div>

                    <div class="search-group">
                        <label>Category</label>
                        <select name="category" class="search-input">
                            <option value="general" <?= $searchParams['category'] === 'general' ? 'selected' : '' ?>>General</option>
                            <option value="world" <?= $searchParams['category'] === 'world' ? 'selected' : '' ?>>World</option>
                            <option value="nation" <?= $searchParams['category'] === 'nation' ? 'selected' : '' ?>>Nation</option>
                            <option value="business" <?= $searchParams['category'] === 'business' ? 'selected' : '' ?>>Business</option>
                            <option value="technology" <?= $searchParams['category'] === 'technology' ? 'selected' : '' ?>>Technology</option>
                            <option value="entertainment" <?= $searchParams['category'] === 'entertainment' ? 'selected' : '' ?>>Entertainment</option>
                            <option value="sports" <?= $searchParams['category'] === 'sports' ? 'selected' : '' ?>>Sports</option>
                            <option value="science" <?= $searchParams['category'] === 'science' ? 'selected' : '' ?>>Science</option>
                            <option value="health" <?= $searchParams['category'] === 'health' ? 'selected' : '' ?>>Health</option>
                        </select>
                    </div>

                    <div class="search-group">
                        <label>Search In</label>
                        <select name="in" class="search-input">
                            <option value="title,description" <?= $searchParams['in'] === 'title,description' ? 'selected' : '' ?>>Title & Description</option>
                            <option value="title" <?= $searchParams['in'] === 'title' ? 'selected' : '' ?>>Title Only</option>
                            <option value="description" <?= $searchParams['in'] === 'description' ? 'selected' : '' ?>>Description Only</option>
                            <option value="content" <?= $searchParams['in'] === 'content' ? 'selected' : '' ?>>Content</option>
                            <option value="title,description,content" <?= $searchParams['in'] === 'title,description,content' ? 'selected' : '' ?>>Everywhere</option>
                        </select>
                    </div>

                    <div class="search-group">
                        <label>Allow Null Fields</label>
                        <select name="nullable" class="search-input">
                            <option value="">No Null Fields</option>
                            <option value="description" <?= $searchParams['nullable'] === 'description' ? 'selected' : '' ?>>Allow Null Description</option>
                            <option value="content" <?= $searchParams['nullable'] === 'content' ? 'selected' : '' ?>>Allow Null Content</option>
                            <option value="image" <?= $searchParams['nullable'] === 'image' ? 'selected' : '' ?>>Allow Null Image</option>
                            <option value="description,content" <?= $searchParams['nullable'] === 'description,content' ? 'selected' : '' ?>>Allow Null Description & Content</option>
                            <option value="description,content,image" <?= $searchParams['nullable'] === 'description,content,image' ? 'selected' : '' ?>>Allow All Null Fields</option>
                        </select>
                    </div>

                    <div class="search-group date-range">
                        <label>Date Range</label>
                        <div class="date-inputs">
                            <input type="datetime-local" 
                                   class="search-input" 
                                   name="from" 
                                   placeholder="From Date"
                                   value="<?= $searchParams['from'] ? date('Y-m-d\TH:i', strtotime($searchParams['from'])) : '' ?>">
                            
                            <input type="datetime-local" 
                                   class="search-input" 
                                   name="to" 
                                   placeholder="To Date"
                                   value="<?= $searchParams['to'] ? date('Y-m-d\TH:i', strtotime($searchParams['to'])) : '' ?>">
                        </div>
                    </div>

                    <div class="search-group">
                        <label>Sort By</label>
                        <select name="sortby" class="search-input">
                            <option value="publishedAt" <?= $searchParams['sortby'] === 'publishedAt' ? 'selected' : '' ?>>Date</option>
                            <option value="relevance" <?= $searchParams['sortby'] === 'relevance' ? 'selected' : '' ?>>Relevance</option>
                        </select>
                    </div>

                    <div class="search-group">
                        <label>Max Results</label>
                        <input type="number" 
                               class="search-input" 
                               name="max" 
                               placeholder="1-100" 
                               min="1" 
                               max="100"
                               value="<?= htmlspecialchars($searchParams['max']) ?>">
                    </div>

                    <div class="search-group">
                        <label class="checkbox-label">
                            <input type="checkbox" 
                                   name="expand" 
                                   value="content"
                                   <?= $searchParams['expand'] === 'content' ? 'checked' : '' ?>>
                            Expand Content (Paid Feature)
                        </label>
                    </div>
                </div>

                <div class="search-actions">
                    <button type="submit" class="search-btn">
                        <span>🔍</span> Search News
                    </button>
                </div>
            </form>
        </section>

        <?php if ($error): ?>
            <div class="error-message">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (empty($articles) && !$error): ?>
            <div class="no-results">
                <h2>No articles found</h2>
                <p>Try adjusting your search terms or filters.</p>
            </div>
        <?php else: ?>
            <section class="news-grid">
                <?php foreach ($articles as $article): ?>
                    <article class="news-card">
                        <?php if (!empty($article['image'])): ?>
                            <img src="<?= htmlspecialchars($article['image']) ?>" 
                                 alt="<?= htmlspecialchars($article['title']) ?>" 
                                 class="news-image"
                                 onerror="this.style.display='none'">
                        <?php endif; ?>
                        
                        <div class="news-content">
                            <h2 class="news-title">
                                <a href="<?= htmlspecialchars($article['url']) ?>" 
                                   target="_blank" 
                                   rel="noopener noreferrer">
                                    <?= htmlspecialchars($article['title']) ?>
                                </a>
                            </h2>
                            
                            <?php if (!empty($article['description'])): ?>
                                <p class="news-description">
                                    <?= htmlspecialchars(substr($article['description'], 0, 150)) ?>...
                                </p>
                            <?php endif; ?>
                            
                            <div class="news-meta">
                                <span class="news-source">
                                    <?= htmlspecialchars($article['source']['name']) ?>
                                </span>
                                <span class="news-date">
                                    <?= date('M j, Y', strtotime($article['publishedAt'])) ?>
                                </span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>

    <script src="assets/js/main.js"></script>
</body>
</html>
