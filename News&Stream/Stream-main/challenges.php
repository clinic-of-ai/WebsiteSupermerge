<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'includes/header.php';
include 'includes/db.php';


$stmt = $pdo->query("SELECT * FROM challenges ORDER BY difficulty, name");
$challenges = $stmt->fetchAll();


$completed_challenges = [];
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT challenge_id FROM user_challenges WHERE user_id = ? AND completed = 1");
    $stmt->execute([$_SESSION['user_id']]);
    $completed = $stmt->fetchAll(PDO::FETCH_COLUMN);
    $completed_challenges = array_flip($completed);
}


$category = isset($_GET['category']) ? $_GET['category'] : null;
$categories = ['web', 'crypto', 'forensics', 'reverse', 'pwn', 'misc'];
?>

<section class="challenges-section">
    <div class="container">
        <div class="section-header">
            <h1 class="page-title">Challenges</h1>
            <p>Test your skills with our diverse range of cybersecurity challenges</p>
        </div>
        
        <div class="filter-bar">
            <div class="filter-categories">
                <a href="challenges.php" class="filter-btn <?php echo !$category ? 'active' : ''; ?>">All</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="challenges.php?category=<?php echo $cat; ?>" class="filter-btn <?php echo $category === $cat ? 'active' : ''; ?>">
                        <?php echo ucfirst($cat); ?>
                    </a>
                <?php endforeach; ?>
            </div>
            
            <div class="filter-difficulty">
                <select class="form-control" id="difficulty-filter">
                    <option value="">All Difficulties</option>
                    <option value="easy">Easy</option>
                    <option value="medium">Medium</option>
                    <option value="hard">Hard</option>
                </select>
            </div>
        </div>
        
        <div class="challenges-grid">
            <?php foreach ($challenges as $challenge): ?>
                <?php if (!$category || $challenge['category'] === $category): ?>
                    <div class="challenge-card <?php echo isset($completed_challenges[$challenge['id']]) ? 'completed' : ''; ?>" data-difficulty="<?php echo $challenge['difficulty']; ?>">
                        <div class="challenge-img">
                            <?php if ($challenge['category'] === 'web'): ?>
                                <i class="fas fa-globe"></i>
                            <?php elseif ($challenge['category'] === 'crypto'): ?>
                                <i class="fas fa-key"></i>
                            <?php elseif ($challenge['category'] === 'forensics'): ?>
                                <i class="fas fa-search"></i>
                            <?php elseif ($challenge['category'] === 'reverse'): ?>
                                <i class="fas fa-file-code"></i>
                            <?php elseif ($challenge['category'] === 'pwn'): ?>
                                <i class="fas fa-bug"></i>
                            <?php else: ?>
                                <i class="fas fa-puzzle-piece"></i>
                            <?php endif; ?>
                        </div>
                        <div class="challenge-content">
                            <h3><?php echo htmlspecialchars($challenge['name']); ?></h3>
                            <p><?php echo htmlspecialchars($challenge['description']); ?></p>
                            <div class="challenge-meta">
                                <span class="difficulty <?php echo $challenge['difficulty']; ?>" data-tooltip="<?php echo ucfirst($challenge['difficulty']); ?> difficulty">
                                    <?php echo ucfirst($challenge['difficulty']); ?>
                                </span>
                                <span class="points"><?php echo $challenge['points']; ?> points</span>
                            </div>
                            <div class="challenge-actions">
                                <a href="challenge.php?id=<?php echo $challenge['id']; ?>" class="btn btn-sm">View Challenge</a>
                                <?php if (isset($completed_challenges[$challenge['id']])): ?>
                                    <span class="completed-badge"><i class="fas fa-check-circle"></i> Completed</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>

    document.getElementById('difficulty-filter').addEventListener('change', function() {
        const difficulty = this.value;
        const challenges = document.querySelectorAll('.challenge-card');
        
        challenges.forEach(challenge => {
            if (!difficulty || challenge.dataset.difficulty === difficulty) {
                challenge.style.display = 'block';
            } else {
                challenge.style.display = 'none';
            }
        });
    });
</script>

<?php include 'includes/footer.php'; ?>