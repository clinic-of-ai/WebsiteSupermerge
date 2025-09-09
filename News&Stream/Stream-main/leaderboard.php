<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'includes/header.php';
include 'includes/db.php';


$stmt = $pdo->query("
    SELECT u.id, u.username, COUNT(uc.id) as challenges_solved, SUM(c.points) as total_points
    FROM users u
    LEFT JOIN user_challenges uc ON u.id = uc.user_id AND uc.completed = 1
    LEFT JOIN challenges c ON uc.challenge_id = c.id
    GROUP BY u.id
    ORDER BY total_points DESC, challenges_solved DESC
    LIMIT 50
");
$leaderboard = $stmt->fetchAll();
?>

<section class="leaderboard-section">
    <div class="container">
        <div class="section-header">
            <h1 class="page-title">Leaderboard</h1>
            <p>Top hackers ranked by points and challenges solved</p>
        </div>
        
        <div class="leaderboard-table-container">
            <table class="leaderboard-table">
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>User</th>
                        <th>Challenges Solved</th>
                        <th>Points</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($leaderboard as $index => $user): ?>
                        <tr class="<?php echo isset($_SESSION['user_id']) && $_SESSION['user_id'] == $user['id'] ? 'current-user' : ''; ?>">
                            <td class="rank">
                                <?php if ($index < 3): ?>
                                    <span class="top-rank">
                                        <?php if ($index === 0): ?>
                                            <i class="fas fa-trophy gold"></i>
                                        <?php elseif ($index === 1): ?>
                                            <i class="fas fa-trophy silver"></i>
                                        <?php else: ?>
                                            <i class="fas fa-trophy bronze"></i>
                                        <?php endif; ?>
                                    </span>
                                <?php else: ?>
                                    <?php echo $index + 1; ?>
                                <?php endif; ?>
                            </td>
                            <td class="username">
                                <a href="profile.php?id=<?php echo $user['id']; ?>">
                                    <?php echo htmlspecialchars($user['username']); ?>
                                </a>
                                <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $user['id']): ?>
                                    <span class="current-user-badge">You</span>
                                <?php endif; ?>
                            </td>
                            <td class="challenges"><?php echo $user['challenges_solved'] ?? 0; ?></td>
                            <td class="points"><?php echo $user['total_points'] ?? 0; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>