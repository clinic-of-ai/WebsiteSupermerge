<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
class User {
    private $db;
    
    public function __construct($db) {
        $this->db = $db;
    }
    

    public function register($data) {

        if ($this->emailExists($data['email'])) {
            return [
                'success' => false,
                'message' => 'Email address is already registered'
            ];
        }
        

        if ($this->usernameExists($data['username'])) {
            return [
                'success' => false,
                'message' => 'Username is already taken'
            ];
        }
        

        $passwordErrors = Security::validatePasswordStrength($data['password']);
        if (!empty($passwordErrors)) {
            return [
                'success' => false,
                'message' => implode(', ', $passwordErrors)
            ];
        }
        

        $hashedPassword = Security::hashPassword($data['password']);
        

        $verificationToken = null;
        if (ACCOUNT_VERIFICATION_REQUIRED) {
            $verificationToken = Security::generateToken();
        }
        

        $userId = $this->db->insert('users', [
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => $hashedPassword,
            'verification_token' => $verificationToken,
            'verification_expires' => ACCOUNT_VERIFICATION_REQUIRED ? time() + VERIFICATION_TOKEN_EXPIRY : null,
            'is_verified' => ACCOUNT_VERIFICATION_REQUIRED ? 0 : 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        
        if (!$userId) {
            return [
                'success' => false,
                'message' => 'Registration failed. Please try again.'
            ];
        }
        

        if (ACCOUNT_VERIFICATION_REQUIRED) {
            $emailSent = $this->sendVerificationEmail($data['email'], $verificationToken);
            
            if (!$emailSent) {
                return [
                    'success' => true,
                    'message' => 'Registration successful, but verification email could not be sent. Please contact support.'
                ];
            }
        }
        
        return [
            'success' => true,
            'message' => ACCOUNT_VERIFICATION_REQUIRED ? 
                'Registration successful! Please check your email to verify your account.' : 
                'Registration successful! You can now log in.'
        ];
    }
    

    public function login($email, $password) {

        $user = $this->getUserByEmail($email);
        
        if (!$user) {
            return [
                'success' => false,
                'message' => 'Invalid email or password'
            ];
        }
        

        if (ACCOUNT_VERIFICATION_REQUIRED && !$user['is_verified']) {
            return [
                'success' => false,
                'message' => 'Please verify your email address before logging in'
            ];
        }
        

        if (!Security::checkLoginAttempts($email, $this->db)) {
            return [
                'success' => false,
                'message' => 'Account is temporarily locked due to too many failed login attempts. Please try again later.'
            ];
        }
        

        if (!Security::verifyPassword($password, $user['password'])) {
            return [
                'success' => false,
                'message' => 'Invalid email or password'
            ];
        }
        

        Security::resetLoginAttempts($email, $this->db);
        

        $this->db->update('users', [
            'last_login' => date('Y-m-d H:i:s')
        ], 'id = ?', [$user['id']]);
        

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['last_activity'] = time();
        

        session_regenerate_id(true);
        
        return [
            'success' => true,
            'message' => 'Login successful',
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'role' => $user['role']
            ]
        ];
    }
    

    public function logout() {

        $_SESSION = [];
        

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }
        

        session_destroy();
    }
    

    public function verifyAccount($token) {
        $sql = "SELECT id, verification_expires FROM users WHERE verification_token = ? AND is_verified = 0";
        $user = $this->db->fetch($sql, [$token]);
        
        if (!$user) {
            return [
                'success' => false,
                'message' => 'Invalid verification token'
            ];
        }
        

        if (time() > $user['verification_expires']) {
            return [
                'success' => false,
                'message' => 'Verification token has expired. Please request a new one.'
            ];
        }
        

        $updated = $this->db->update('users', [
            'is_verified' => 1,
            'verification_token' => null,
            'verification_expires' => null,
            'updated_at' => date('Y-m-d H:i:s')
        ], 'id = ?', [$user['id']]);
        
        if (!$updated) {
            return [
                'success' => false,
                'message' => 'Account verification failed. Please try again.'
            ];
        }
        
        return [
            'success' => true,
            'message' => 'Your account has been successfully verified. You can now log in.'
        ];
    }
    

    public function requestPasswordReset($email) {
        $user = $this->getUserByEmail($email);
        
        if (!$user) {

            return [
                'success' => true,
                'message' => 'If your email is registered, you will receive a password reset link shortly.'
            ];
        }
        

        $resetToken = Security::generateToken();
        $resetExpires = time() + PASSWORD_RESET_TOKEN_EXPIRY;
        

        $updated = $this->db->update('users', [
            'reset_token' => $resetToken,
            'reset_expires' => $resetExpires,
            'updated_at' => date('Y-m-d H:i:s')
        ], 'id = ?', [$user['id']]);
        
        if (!$updated) {
            return [
                'success' => false,
                'message' => 'Failed to generate reset token. Please try again.'
            ];
        }
        

        $emailSent = $this->sendPasswordResetEmail($email, $resetToken);
        
        if (!$emailSent) {
            return [
                'success' => false,
                'message' => 'Failed to send password reset email. Please try again later.'
            ];
        }
        
        return [
            'success' => true,
            'message' => 'If your email is registered, you will receive a password reset link shortly.'
        ];
    }
    

    public function resetPassword($token, $password) {
        $sql = "SELECT id, reset_expires FROM users WHERE reset_token = ?";
        $user = $this->db->fetch($sql, [$token]);
        
        if (!$user) {
            return [
                'success' => false,
                'message' => 'Invalid reset token'
            ];
        }
        

        if (time() > $user['reset_expires']) {
            return [
                'success' => false,
                'message' => 'Reset token has expired. Please request a new one.'
            ];
        }
        

        $passwordErrors = Security::validatePasswordStrength($password);
        if (!empty($passwordErrors)) {
            return [
                'success' => false,
                'message' => implode(', ', $passwordErrors)
            ];
        }
        

        $hashedPassword = Security::hashPassword($password);
        

        $updated = $this->db->update('users', [
            'password' => $hashedPassword,
            'reset_token' => null,
            'reset_expires' => null,
            'updated_at' => date('Y-m-d H:i:s')
        ], 'id = ?', [$user['id']]);
        
        if (!$updated) {
            return [
                'success' => false,
                'message' => 'Password reset failed. Please try again.'
            ];
        }
        
        return [
            'success' => true,
            'message' => 'Your password has been successfully reset. You can now log in with your new password.'
        ];
    }
    

    public function emailExists($email) {
        $sql = "SELECT id FROM users WHERE email = ?";
        $result = $this->db->fetch($sql, [$email]);
        return $result !== false;
    }
    

    public function usernameExists($username) {
        $sql = "SELECT id FROM users WHERE username = ?";
        $result = $this->db->fetch($sql, [$username]);
        return $result !== false;
    }
    

    public function getUserByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = ?";
        return $this->db->fetch($sql, [$email]);
    }
    

    public function getUserById($id) {
        $sql = "SELECT * FROM users WHERE id = ?";
        return $this->db->fetch($sql, [$id]);
    }
    

    public function updateProfile($userId, $data) {

        if (isset($data['username'])) {
            $currentUser = $this->getUserById($userId);
            
            if ($currentUser['username'] !== $data['username'] && $this->usernameExists($data['username'])) {
                return [
                    'success' => false,
                    'message' => 'Username is already taken'
                ];
            }
        }
        

        $data['updated_at'] = date('Y-m-d H:i:s');
        

        $updated = $this->db->update('users', $data, 'id = ?', [$userId]);
        
        if (!$updated) {
            return [
                'success' => false,
                'message' => 'Profile update failed. Please try again.'
            ];
        }
        

        if (isset($data['username'])) {
            $_SESSION['username'] = $data['username'];
        }
        
        return [
            'success' => true,
            'message' => 'Profile updated successfully'
        ];
    }
    

    public function changePassword($userId, $currentPassword, $newPassword) {

        $user = $this->getUserById($userId);
        
        if (!$user) {
            return [
                'success' => false,
                'message' => 'User not found'
            ];
        }
        

        if (!Security::verifyPassword($currentPassword, $user['password'])) {
            return [
                'success' => false,
                'message' => 'Current password is incorrect'
            ];
        }
        

        $passwordErrors = Security::validatePasswordStrength($newPassword);
        if (!empty($passwordErrors)) {
            return [
                'success' => false,
                'message' => implode(', ', $passwordErrors)
            ];
        }
        

        $hashedPassword = Security::hashPassword($newPassword);
        

        $updated = $this->db->update('users', [
            'password' => $hashedPassword,
            'updated_at' => date('Y-m-d H:i:s')
        ], 'id = ?', [$userId]);
        
        if (!$updated) {
            return [
                'success' => false,
                'message' => 'Password change failed. Please try again.'
            ];
        }
        
        return [
            'success' => true,
            'message' => 'Password changed successfully'
        ];
    }
    

    private function sendVerificationEmail($email, $token) {
        $subject = SITE_NAME . ' - Verify Your Email Address';
        
        $verificationLink = SITE_URL . '/verify.php?token=' . $token;
        
        $message = "
        <html>
        <head>
            <title>Verify Your Email Address</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #ff6b01; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .button { display: inline-block; background-color: #ff6b01; color: white; text-decoration: none; padding: 12px 24px; border-radius: 4px; }
                .footer { padding: 20px; text-align: center; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>" . SITE_NAME . "</h1>
                </div>
                <div class='content'>
                    <h2>Verify Your Email Address</h2>
                    <p>Thank you for registering with " . SITE_NAME . ". Please click the button below to verify your email address:</p>
                    <p style='text-align: center;'>
                        <a href='" . $verificationLink . "' class='button'>Verify Email</a>
                    </p>
                    <p>If the button doesn't work, you can also copy and paste the following link into your browser:</p>
                    <p>" . $verificationLink . "</p>
                    <p>This link will expire in 24 hours.</p>
                    <p>If you did not register for an account, please ignore this email.</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " " . SITE_NAME . ". All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        return $this->sendEmail($email, $subject, $message);
    }
    

    private function sendPasswordResetEmail($email, $token) {
        $subject = SITE_NAME . ' - Password Reset Request';
        
        $resetLink = SITE_URL . '/reset-password.php?token=' . $token;
        
        $message = "
        <html>
        <head>
            <title>Password Reset Request</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #ff6b01; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .button { display: inline-block; background-color: #ff6b01; color: white; text-decoration: none; padding: 12px 24px; border-radius: 4px; }
                .footer { padding: 20px; text-align: center; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>" . SITE_NAME . "</h1>
                </div>
                <div class='content'>
                    <h2>Password Reset Request</h2>
                    <p>We received a request to reset your password. Please click the button below to reset your password:</p>
                    <p style='text-align: center;'>
                        <a href='" . $resetLink . "' class='button'>Reset Password</a>
                    </p>
                    <p>If the button doesn't work, you can also copy and paste the following link into your browser:</p>
                    <p>" . $resetLink . "</p>
                    <p>This link will expire in 1 hour.</p>
                    <p>If you did not request a password reset, please ignore this email or contact support if you have concerns.</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " " . SITE_NAME . ". All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        return $this->sendEmail($email, $subject, $message);
    }
    

    private function sendEmail($to, $subject, $message) {

        require_once 'vendor/autoload.php';
        
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        
        try {

            $mail->isSMTP();
            $mail->Host = SMTP_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = SMTP_USER;
            $mail->Password = SMTP_PASS;
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = SMTP_PORT;
            

            $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
            $mail->addAddress($to);
            

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $message;
            $mail->AltBody = strip_tags(str_replace('<br>', "\n", $message));
            
            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Email sending failed: " . $mail->ErrorInfo);
            return false;
        }
    }
}
