<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'includes/init.php';


if (!$isLoggedIn) {
    Session::setFlash('error', 'Please log in to access your profile.');
    Utils::redirect('login.php');
}


$userData = $user->getUserById(Session::getUserId());

$errors = [];
$success = false;


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_POST['csrf_token']) || !Security::verifyCSRFToken($_POST['csrf_token'])) {
        $errors[] = 'Invalid form submission.';
    } else {

        if (isset($_POST['update_profile'])) {

            $username = Security::sanitizeInput($_POST['username']);
            

            if (empty($username)) {
                $errors[] = 'Username is required.';
            } elseif (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
                $errors[] = 'Username must be 3-20 characters and can only contain letters, numbers, and underscores.';
            }
            

            if (empty($errors)) {
                $result = $user->updateProfile(Session::getUserId(), [
                    'username' => $username
                ]);
                
                if ($result['success']) {
                    $success = true;
                    $userData['username'] = $username; 
                    Session::setFlash('success', 'Profile updated successfully.');
                    Utils::redirect('profile.php');
                } else {
                    $errors[] = $result['message'];
                }
            }
        } elseif (isset($_POST['change_password'])) {

            $currentPassword = $_POST['current_password']; 
            $newPassword = $_POST['new_password']; 
            $confirmPassword = $_POST['confirm_password']; 
            

            if (empty($currentPassword)) {
                $errors[] = 'Current password is required.';
            }
            
            if (empty($newPassword)) {
                $errors[] = 'New password is required.';
            } else {

                $passwordErrors = Security::validatePasswordStrength($newPassword);
                if (!empty($passwordErrors)) {
                    $errors = array_merge($errors, $passwordErrors);
                }
            }
            
            if ($newPassword !== $confirmPassword) {
                $errors[] = 'New passwords do not match.';
            }
            

            if (empty($errors)) {
                $result = $user->changePassword(Session::getUserId(), $currentPassword, $newPassword);
                
                if ($result['success']) {
                    $success = true;
                    Session::setFlash('success', 'Password changed successfully.');
                    Utils::redirect('profile.php');
                } else {
                    $errors[] = $result['message'];
                }
            }
        }
    }
}


$csrfToken = Security::generateCSRFToken();


$pageTitle = 'My Profile';


include 'templates/header.php';
?>

<div class="profile-container">
    <div class="profile-header">
        <h1>My Profile</h1>
        <p>Manage your account settings</p>
    </div>
    
    <?php if (Session::hasFlash()): ?>
        <?php $flash = Session::getFlash(); ?>
        <div class="alert alert-<?php echo $flash['type']; ?>">
            <?php echo $flash['message']; ?>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <div class="profile-content">
        <div class="profile-section">
            <h2>Account Information</h2>
            <div class="profile-info">
                <div class="info-item">
                    <span class="info-label">Username:</span>
                    <span class="info-value"><?php echo htmlspecialchars($userData['username']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Email:</span>
                    <span class="info-value"><?php echo htmlspecialchars($userData['email']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Member Since:</span>
                    <span class="info-value"><?php echo Utils::formatDate($userData['created_at']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Last Login:</span>
                    <span class="info-value"><?php echo Utils::formatDate($userData['last_login']); ?></span>
                </div>
            </div>
        </div>
        
        <div class="profile-section">
            <h2>Update Profile</h2>
            <form method="POST" action="profile.php" class="profile-form">
                <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                <input type="hidden" name="update_profile" value="1">
                
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($userData['username']); ?>" required>
                    <small>3-20 characters, letters, numbers, and underscores only</small>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Update Profile</button>
                </div>
            </form>
        </div>
        
        <div class="profile-section">
            <h2>Change Password</h2>
            <form method="POST" action="profile.php" class="profile-form">
                <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                <input type="hidden" name="change_password" value="1">
                
                <div class="form-group">
                    <label for="current_password">Current Password</label>
                    <input type="password" id="current_password" name="current_password" required>
                </div>
                
                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password" required>
                    <small>
                        Must be at least <?php echo PASSWORD_MIN_LENGTH; ?> characters long and include 
                        <?php if (PASSWORD_REQUIRE_UPPERCASE): ?>uppercase letters, <?php endif; ?>
                        <?php if (PASSWORD_REQUIRE_LOWERCASE): ?>lowercase letters, <?php endif; ?>
                        <?php if (PASSWORD_REQUIRE_NUMBER): ?>numbers, <?php endif; ?>
                        <?php if (PASSWORD_REQUIRE_SPECIAL): ?>and special characters<?php endif; ?>
                    </small>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Change Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php

include 'templates/footer.php';
?>