<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'includes/init.php';


if ($isLoggedIn) {
    Utils::redirect('dashboard.php');
}

$errors = [];
$success = false;
$token = $_GET['token'] ?? '';


if (empty($token)) {
    Utils::redirect('login.php');
}


$result = $user->verifyAccount($token);
$success = $result['success'];
if (!$success) {
    $errors[] = $result['message'];
}


$pageTitle = 'Verify Email';


include 'templates/header.php';
?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Email Verification</h1>
        </div>
        
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="auth-links">
                <p>
                    <a href="login.php">Back to Login</a>
                </p>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <p><?php echo $result['message']; ?></p>
                <p><a href="login.php?verified=1" class="btn btn-primary">Login Now</a></p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php

include 'templates/footer.php';
?>