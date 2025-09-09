<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
/**
 * Get user rank on the leaderboard
 * 
 * @param PDO $pdo Database connection
 * @param int $user_id User ID
 * @return int User rank
 */
function getUserRank($pdo, $user_id) {
    $stmt = $pdo->query("
        SELECT u.id, SUM(c.points) as total_points
        FROM users u
        LEFT JOIN user_challenges uc ON u.id = uc.user_id AND uc.completed = 1
        LEFT JOIN challenges c ON uc.challenge_id = c.id
        GROUP BY u.id
        ORDER BY total_points DESC, COUNT(uc.id) DESC
    ");
    $users = $stmt->fetchAll();
    
    foreach ($users as $index => $user) {
        if ($user['id'] == $user_id) {
            return $index + 1;
        }
    }
    
    return 0;
}

/**
 * Format date to a readable format
 * 
 * @param string $date Date string
 * @return string Formatted date
 */
function formatDate($date) {
    return date('M j, Y', strtotime($date));
}

/**
 * Get difficulty class for styling
 * 
 * @param string $difficulty Difficulty level
 * @return string CSS class
 */
function getDifficultyClass($difficulty) {
    switch (strtolower($difficulty)) {
        case 'easy':
            return 'easy';
        case 'medium':
            return 'medium';
        case 'hard':
            return 'hard';
        default:
            return '';
    }
}

/**
 * Get category icon
 * 
 * @param string $category Challenge category
 * @return string Font Awesome icon class
 */
function getCategoryIcon($category) {
    switch (strtolower($category)) {
        case 'web':
            return 'fa-globe';
        case 'crypto':
            return 'fa-key';
        case 'forensics':
            return 'fa-search';
        case 'reverse':
            return 'fa-file-code';
        case 'pwn':
            return 'fa-bug';
        default:
            return 'fa-puzzle-piece';
    }
}

/**
 * Check if user has completed a challenge
 * 
 * @param PDO $pdo Database connection
 * @param int $user_id User ID
 * @param int $challenge_id Challenge ID
 * @return bool True if completed, false otherwise
 */
function hasCompletedChallenge($pdo, $user_id, $challenge_id) {
    $stmt = $pdo->prepare("
        SELECT * FROM user_challenges 
        WHERE user_id = ? AND challenge_id = ? AND completed = 1
    ");
    $stmt->execute([$user_id, $challenge_id]);
    
    return $stmt->rowCount() > 0;
}

/**
 * Get user progress percentage
 * 
 * @param PDO $pdo Database connection
 * @param int $user_id User ID
 * @return float Progress percentage
 */
function getUserProgress($pdo, $user_id) {

    $stmt = $pdo->query("SELECT COUNT(*) as total FROM challenges");
    $total = $stmt->fetch()['total'];
    
    if ($total === 0) {
        return 0;
    }
    

    $stmt = $pdo->prepare("
        SELECT COUNT(*) as completed 
        FROM user_challenges 
        WHERE user_id = ? AND completed = 1
    ");
    $stmt->execute([$user_id]);
    $completed = $stmt->fetch()['completed'];
    
    return ($completed / $total) * 100;
}