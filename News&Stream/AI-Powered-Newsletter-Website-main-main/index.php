<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'includes/NewsAPI.php';

$newsAPI = new NewsAPI();
$articles = [];
$error = null;
$currentFilter = $_GET['filter'] ?? 'top';
$searchQuery = $_GET['q'] ?? '';

try {
    if ($searchQuery) {
        $response = $newsAPI->searchByKeyword($searchQuery);
    } else {
        switch ($currentFilter) {
            case 'tech':
                $response = $newsAPI->searchByKeyword('technology OR AI OR startup OR ');
                break;
            case 'business':
                $response = $newsAPI->searchByKeyword('business OR finance OR economy');
                break;
            case 'science':
                $response = $newsAPI->searchByKeyword('science OR research OR innovation');
                break;
            case 'culture': 
                $response = $newsAPI->searchByKeyword('culture OR art OR music');
                break;
            case 'Brainrot':
                $response = $newsAPI->searchByKeyword('brainrot OR stupid OR funny OR meme');
                break;
            case 'Kung':
                $response = $newsAPI->searchByKeyword('AbsurdTech OR ParadigmShift OR Futurology OR MachineLearning OR FunnyAI OR MaterialScience OR meme OR goofy');
                break;
            case 'politics':
                $response = $newsAPI->searchByKeyword('politics OR government OR election OR policy OR');
                break;
            case 'sports':
                $response = $newsAPI->searchByKeyword('sports OR athlete OR game OR competition');
                break;
            default:
                $response = $newsAPI->getTopHeadlines();
        }
    }
    if ($response && isset($response['articles'])) {
        $articles = $response['articles'];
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
    <title>TheZ's News Hub - Latest Headlines</title>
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
                    <button class="filter-btn <?= $currentFilter === 'top' ? 'active' : '' ?>" 
                            onclick="filterNews('top')">Top Stories</button>
                    
                    <div class="dropdown">
                        <button class="filter-btn dropdown-toggle">
                            Categories <span class="dropdown-arrow">▼</span>
                        </button>
                        <div class="dropdown-menu">
                            <button class="dropdown-item <?= $currentFilter === 'tech' ? 'active' : '' ?>" 
                                    onclick="filterNews('tech')">Technology</button>
                            <button class="dropdown-item <?= $currentFilter === 'business' ? 'active' : '' ?>" 
                                    onclick="filterNews('business')">Business</button>
                            <button class="dropdown-item <?= $currentFilter === 'science' ? 'active' : '' ?>" 
                                    onclick="filterNews('science')">Science</button>
                            <button class="dropdown-item <?= $currentFilter === 'culture' ? 'active' : '' ?>"
                                    onclick="filterNews('culture')">Culture</button>
                            <button class="dropdown-item <?= $currentFilter === 'Brainrot' ? 'active' : '' ?>"
                                    onclick="filterNews('Brainrot')">Brainrot</button>
                            <button class="dropdown-item <?= $currentFilter === 'Kung' ? 'active' : '' ?>"
                                    onclick="filterNews('Kung')">Kung</button>
                            <button class="dropdown-item <?= $currentFilter === 'politics' ? 'active' : '' ?>"
                                    onclick="filterNews('politics')">Politics</button>
                            <button class="dropdown-item <?= $currentFilter === 'sports' ? 'active' : '' ?>"
                                    onclick="filterNews('sports')">Sports</button>
                        </div>
                    </div>

                    <a href="endpoints.php" class="filter-btn advanced-search">
                        <span>🔍</span> Advanced Search
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <main class="container">
        <section class="hero-section">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Stay Ahead with <span class="highlight">Real-Time</span> News</h1>
                </div>
                <div class="hero-description">
                    <p>Get the latest headlines from trusted sources worldwide. Our platform aggregates breaking news, technology updates, and industry insights to keep you informed and ahead of the curve.</p>
                </div>
            </div>
        </section>

        <section class="search-section">
            <form class="search-container" method="GET">
                <input type="text" 
                       class="search-input" 
                       name="q" 
                       placeholder="Search for news..." 
                       value="<?= htmlspecialchars($searchQuery) ?>">
                <button type="submit" class="search-btn">Search</button>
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
                    <article class="news-card" data-title="<?= htmlspecialchars($article['title']) ?>">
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
