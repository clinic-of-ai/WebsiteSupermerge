<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'includes/header.php';
include 'includes/db.php';


if (!isset($_GET['id'])) {
    header('Location: challenges.php');
    exit;
}

$challenge_id = $_GET['id'];


$stmt = $pdo->prepare("SELECT * FROM challenges WHERE id = ?");
$stmt->execute([$challenge_id]);
$challenge = $stmt->fetch();

if (!$challenge) {
    header('Location: challenges.php');
    exit;
}


$completed = false;
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM user_challenges WHERE user_id = ? AND challenge_id = ? AND completed = 1");
    $stmt->execute([$_SESSION['user_id'], $challenge_id]);
    $completed = $stmt->rowCount() > 0;
}


$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['flag'])) {
    if (!isset($_SESSION['user_id'])) {
        $error = 'You must be logged in to submit a flag';
    } else {
        $submitted_flag = trim($_POST['flag']);
        
        if (empty($submitted_flag)) {
            $error = 'Please enter a flag';
        } elseif ($submitted_flag === $challenge['flag']) {

            if ($completed) {
                $success = 'You have already completed this challenge!';
            } else {

                $stmt = $pdo->prepare("INSERT INTO user_challenges (user_id, challenge_id, completed, completed_at) VALUES (?, ?, 1, NOW())");
                $result = $stmt->execute([$_SESSION['user_id'], $challenge_id]);
                
                if ($result) {
                    $completed = true;
                    $success = 'Congratulations! You solved the challenge!';
                } else {
                    $error = 'Something went wrong. Please try again.';
                }
            }
        } else {
            $error = 'Incorrect flag. Try again!';
        }
    }
}
?>

<section class="challenge-detail">
    <div class="container">
        <div class="challenge-header">
            <h1><?php echo htmlspecialchars($challenge['name']); ?></h1>
            <div class="challenge-meta">
                <span class="category">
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
                    <?php echo ucfirst($challenge['category']); ?>
                </span>
                <span class="difficulty <?php echo $challenge['difficulty']; ?>">
                    <?php echo ucfirst($challenge['difficulty']); ?>
                </span>
                <span class="points"><?php echo $challenge['points']; ?> points</span>
            </div>
        </div>
        
        <div class="challenge-content">
            <div class="description">
                <h2>Description</h2>
                <p><?php echo nl2br(htmlspecialchars($challenge['description'])); ?></p>
            </div>
            
            <?php if (!empty($challenge['hints'])): ?>
                <div class="hints">
                    <h2>Hints</h2>
                    <ul>
                        <?php foreach (explode("\n", $challenge['hints']) as $hint): ?>
                            <li><?php echo htmlspecialchars($hint); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($challenge['files'])): ?>
                <div class="files">
                    <h2>Files</h2>
                    <ul>
                        <?php foreach (explode(',', $challenge['files']) as $file): ?>
                            <li>
                                <a href="uploads/<?php echo trim($file); ?>" download>
                                    <i class="fas fa-download"></i> <?php echo trim($file); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <div class="submission-form">
                <h2>Submit Flag</h2>
                
                <?php if ($completed): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> You have already solved this challenge!
                    </div>
                <?php else: ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <?php echo $success; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form action="challenge.php?id=<?php echo $challenge_id; ?>" method="post">
                        <div class="form-group">
                            <label for="flag">Flag</label>
                            <input type="text" id="flag" name="flag" class="form-control" placeholder="hacklab{your_flag_here}" required>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn">Submit Flag</button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="challenge-footer">
            <a href="challenges.php" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i> Back to Challenges
            </a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>