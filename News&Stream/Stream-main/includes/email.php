<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

class Email {
    private $fromEmail;
    private $fromName;
    
    public function __construct() {

        $this->fromEmail = defined('SMTP_FROM') ? SMTP_FROM : 'noreply@example.com';
        $this->fromName = defined('SMTP_FROM_NAME') ? SMTP_FROM_NAME : 'HackLab';
    }
    
    public function send($to, $subject, $body, $altBody = '') {

        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: {$this->fromName} <{$this->fromEmail}>\r\n";
        

        if (!empty($altBody)) {
            $headers .= "X-Alternative-Content: " . $altBody . "\r\n";
        }
        
        try {
            $success = mail($to, $subject, $body, $headers);
            return $success;
        } catch (Exception $e) {
            error_log("Email sending failed: " . $e->getMessage());
            return false;
        }
    }
    

    public function sendVerificationEmail($to, $token) {
        $subject = defined('SITE_NAME') ? SITE_NAME . ' - Verify Your Email Address' : 'Verify Your Email Address';
        
        $siteUrl = defined('SITE_URL') ? SITE_URL : 'http://' . $_SERVER['HTTP_HOST'];
        $verificationLink = $siteUrl . '/verify.php?token=' . $token;
        
        $body = $this->getEmailTemplate('verification', [
            'site_name' => defined('SITE_NAME') ? SITE_NAME : 'HackLab',
            'verification_link' => $verificationLink,
            'year' => date('Y')
        ]);
        
        return $this->send($to, $subject, $body);
    }
    

    public function sendPasswordResetEmail($to, $token) {
        $subject = defined('SITE_NAME') ? SITE_NAME . ' - Password Reset Request' : 'Password Reset Request';
        
        $siteUrl = defined('SITE_URL') ? SITE_URL : 'http://' . $_SERVER['HTTP_HOST'];
        $resetLink = $siteUrl . '/reset-password.php?token=' . $token;
        
        $body = $this->getEmailTemplate('password-reset', [
            'site_name' => defined('SITE_NAME') ? SITE_NAME : 'HackLab',
            'reset_link' => $resetLink,
            'year' => date('Y')
        ]);
        
        return $this->send($to, $subject, $body);
    }
    

    public function sendWelcomeEmail($to, $username) {
        $subject = 'Welcome to ' . (defined('SITE_NAME') ? SITE_NAME : 'HackLab');
        
        $siteUrl = defined('SITE_URL') ? SITE_URL : 'http://' . $_SERVER['HTTP_HOST'];
        
        $body = $this->getEmailTemplate('welcome', [
            'site_name' => defined('SITE_NAME') ? SITE_NAME : 'HackLab',
            'username' => $username,
            'login_link' => $siteUrl . '/login.php',
            'year' => date('Y')
        ]);
        
        return $this->send($to, $subject, $body);
    }
    

    private function getEmailTemplate($templateName, $data) {
        $templatePath = __DIR__ . '/../templates/emails/' . $templateName . '.html';
        
        if (!file_exists($templatePath)) {

            return $this->getBasicTemplate($templateName, $data);
        }
        
        $template = file_get_contents($templatePath);
        

        foreach ($data as $key => $value) {
            $template = str_replace('{{' . $key . '}}', $value, $template);
        }
        
        return $template;
    }
    

    private function getBasicTemplate($type, $data) {
        switch ($type) {
            case 'verification':
                return "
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
                            <h1>{$data['site_name']}</h1>
                        </div>
                        <div class='content'>
                            <h2>Verify Your Email Address</h2>
                            <p>Thank you for registering with {$data['site_name']}. Please click the button below to verify your email address:</p>
                            <p style='text-align: center;'>
                                <a href='{$data['verification_link']}' class='button'>Verify Email</a>
                            </p>
                            <p>If the button doesn't work, you can also copy and paste the following link into your browser:</p>
                            <p>{$data['verification_link']}</p>
                            <p>This link will expire in 24 hours.</p>
                            <p>If you did not register for an account, please ignore this email.</p>
                        </div>
                        <div class='footer'>
                            <p>&copy; {$data['year']} {$data['site_name']}. All rights reserved.</p>
                        </div>
                    </div>
                </body>
                </html>
                ";
                
            case 'password-reset':
                return "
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
                            <h1>{$data['site_name']}</h1>
                        </div>
                        <div class='content'>
                            <h2>Password Reset Request</h2>
                            <p>We received a request to reset your password. Please click the button below to reset your password:</p>
                            <p style='text-align: center;'>
                                <a href='{$data['reset_link']}' class='button'>Reset Password</a>
                            </p>
                            <p>If the button doesn't work, you can also copy and paste the following link into your browser:</p>
                            <p>{$data['reset_link']}</p>
                            <p>This link will expire in 1 hour.</p>
                            <p>If you did not request a password reset, please ignore this email or contact support if you have concerns.</p>
                        </div>
                        <div class='footer'>
                            <p>&copy; {$data['year']} {$data['site_name']}. All rights reserved.</p>
                        </div>
                    </div>
                </body>
                </html>
                ";
                
            case 'welcome':
                return "
                <html>
                <head>
                    <title>Welcome to {$data['site_name']}</title>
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
                            <h1>{$data['site_name']}</h1>
                        </div>
                        <div class='content'>
                            <h2>Welcome to {$data['site_name']}, {$data['username']}!</h2>
                            <p>Thank you for joining our community. We're excited to have you on board!</p>
                            <p>With your new account, you can access all of our cybersecurity training resources, challenges, and tools.</p>
                            <p style='text-align: center;'>
                                <a href='{$data['login_link']}' class='button'>Log In Now</a>
                            </p>
                            <p>If you have any questions or need assistance, please don't hesitate to contact our support team.</p>
                        </div>
                        <div class='footer'>
                            <p>&copy; {$data['year']} {$data['site_name']}. All rights reserved.</p>
                        </div>
                    </div>
                </body>
                </html>
                ";
                
            default:
                return "
                <html>
                <body>
                    <h1>{$data['site_name']}</h1>
                    <p>This is an automated email from {$data['site_name']}.</p>
                </body>
                </html>
                ";
        }
    }
}
