<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'includes/init.php';


if (!$isLoggedIn) {
    Session::setFlash('error', 'Please log in to access the dashboard.');
    Utils::redirect('login.php');
}


$userData = $user->getUserById(Session::getUserId());


$sql = "SELECT 
            COUNT(DISTINCT c.id) as total_challenges,
            COUNT(DISTINCT uc.challenge_id) as completed_challenges
        FROM 
            challenges c
        LEFT JOIN 
            user_challenges uc ON c.id = uc.challenge_id AND uc.user_id = ?";
$progress = $db->fetch($sql, [Session::getUserId()]);


$completionPercentage = 0;
if ($progress['total_challenges'] > 0) {
    $completionPercentage = round(($progress['completed_challenges'] / $progress['total_challenges']) * 100);
}


$sql = "SELECT * FROM activity_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 5";
$recentActivity = $db->fetchAll($sql, [Session::getUserId()]);


$sql = "SELECT 
            c.*, 
            CASE WHEN uc.user_id IS NOT NULL THEN 1 ELSE 0 END as completed
        FROM 
            challenges c
        LEFT JOIN 
            user_challenges uc ON c.id = uc.challenge_id AND uc.user_id = ?
        ORDER BY 
            c.created_at DESC 
        LIMIT 5";
$latestChallenges = $db->fetchAll($sql, [Session::getUserId()]);


$pageTitle = 'Dashboard';


include 'templates/header.php';
?>

<div class="dashboard-container">
    <div class="dashboard-header">
        <h1>Welcome, <?php echo htmlspecialchars(Session::getUsername()); ?>!</h1>
        <p>Your cybersecurity training dashboard</p>
    </div>
    
    <?php if (Session::hasFlash()): ?>
        <?php $flash = Session::getFlash(); ?>
        <div class="alert alert-<?php echo $flash['type']; ?>">
            <?php echo $flash['message']; ?>
        </div>
    <?php endif; ?>
    
    <div class="dashboard-stats">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-trophy"></i>
            </div>
            <div class="stat-content">
                <h3>Progress</h3>
                <div class="progress-bar">
                    <div class="progress" style="width: <?php echo $completionPercentage; ?>%"></div>
                </div>
                <p><?php echo $completionPercentage; ?>% Complete</p>
                <p><?php echo $progress['completed_challenges']; ?> of <?php echo $progress['total_challenges']; ?> challenges completed</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="stat-content">
                <h3>Account Info</h3>
                <p>Member since: <?php echo Utils::formatDate($userData['created_at']); ?></p>
                <p>Last login: <?php echo Utils::formatDate($userData['last_login']); ?></p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-flag"></i>
            </div>
            <div class="stat-content">
                <h3>Challenges</h3>
                <p>Completed: <?php echo $progress['completed_challenges']; ?></p>
                <p>Remaining: <?php echo $progress['total_challenges'] - $progress['completed_challenges']; ?></p>
                <a href="challenges.php" class="btn btn-sm">View All Challenges</a>
            </div>
        </div>
    </div>
    
    <div class="dashboard-content">
        <div class="dashboard-section">
            <h2>Latest Challenges</h2>
            <?php if (empty($latestChallenges)): ?>
                <p>No challenges available yet. Check back soon!</p>
            <?php else: ?>
                <div class="challenge-list">
                    <?php foreach ($latestChallenges as $challenge): ?>
                        <div class="challenge-card <?php echo $challenge['completed'] ? 'completed' : ''; ?>">
                            <div class="challenge-header">
                                <h3><?php echo htmlspecialchars($challenge['title']); ?></h3>
                                <span class="challenge-difficulty <?php echo strtolower($challenge['difficulty']); ?>">
                                    <?php echo $challenge['difficulty']; ?>
                                </span>
                            </div>
                            <div class="challenge-content">
                                <p><?php echo Utils::truncate(htmlspecialchars($challenge['description']), 100); ?></p>
                            </div>
                            <div class="challenge-footer">
                                <a href="challenge.php?id=<?php echo $challenge['id']; ?>" class="btn btn-sm">
                                    <?php echo $challenge['completed'] ? 'Review Challenge' : 'Start Challenge'; ?>
                                </a>
                                <?php if ($challenge['completed']): ?>
                                    <span class="challenge-status completed">
                                        <i class="fas fa-check-circle"></i> Completed
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="view-all">
                    <a href="challenges.php" class="btn">View All Challenges</a>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="dashboard-section">
            <h2>Recent Activity</h2>
            <?php if (empty($recentActivity)): ?>
                <p>No recent activity.</p>
            <?php else: ?>
                <div class="activity-list">
                    <?php foreach ($recentActivity as $activity): ?>
                        <div class="activity-item">
                            <div class="activity-icon">
                                <?php if ($activity['action'] === 'login'): ?>
                                    <i class="fas fa-sign-in-alt"></i>
                                <?php elseif ($activity['action'] === 'logout'): ?>
                                    <i class="fas fa-sign-out-alt"></i>
                                <?php elseif ($activity['action'] === 'challenge_completed'): ?>
                                    <i class="fas fa-trophy"></i>
                                <?php elseif ($activity['action'] === 'challenge_started'): ?>
                                    <i class="fas fa-play"></i>
                                <?php else: ?>
                                    <i class="fas fa-history"></i>
                                <?php endif; ?>
                            </div>
                            <div class="activity-content">
                                <p class="activity-text">
                                    <?php 
                                    switch ($activity['action']) {
                                        case 'login':
                                            echo 'You logged in';
                                            break;
                                        case 'logout':
                                            echo 'You logged out';
                                            break;
                                        case 'challenge_completed':
                                            echo 'You completed a challenge: ' . htmlspecialchars($activity['details']);
                                            break;
                                        case 'challenge_started':
                                            echo 'You started a challenge: ' . htmlspecialchars($activity['details']);
                                            break;
                                        default:
                                            echo htmlspecialchars($activity['action'] . ': ' . $activity['details']);
                                    }
                                    ?>
                                </p>
                                <p class="activity-time"><?php echo Utils::timeElapsed($activity['created_at']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php

include 'templates/footer.php';
?>
