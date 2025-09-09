<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
class Security {

    public static function generateCSRFToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $_SESSION['csrf_token_time'] = time();
        }
        

        if (time() - $_SESSION['csrf_token_time'] > 1800) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $_SESSION['csrf_token_time'] = time();
        }
        
        return $_SESSION['csrf_token'];
    }
    

    public static function verifyCSRFToken($token) {
        if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
            return false;
        }
        

        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['csrf_token_time'] = time();
        
        return true;
    }
    

    public static function hashPassword($password) {
        return password_hash($password . PASSWORD_PEPPER, PASSWORD_ARGON2ID, [
            'memory_cost' => 65536, 
            'time_cost' => 4,       
            'threads' => 2          
        ]);
    }
    

    public static function verifyPassword($password, $hash) {
        return password_verify($password . PASSWORD_PEPPER, $hash);
    }
    

    public static function generateToken($length = 32) {
        return bin2hex(random_bytes($length / 2));
    }
    

    public static function verifyRecaptcha($recaptchaResponse) {
        $url = 'https://www.google.com/recaptcha/api/siteverify';
        $data = [
            'secret' => RECAPTCHA_SECRET_KEY,
            'response' => $recaptchaResponse,
            'remoteip' => $_SERVER['REMOTE_ADDR']
        ];
        
        $options = [
            'http' => [
                'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                'method' => 'POST',
                'content' => http_build_query($data)
            ]
        ];
        
        $context = stream_context_create($options);
        $result = file_get_contents($url, false, $context);
        $response = json_decode($result, true);
        
        return isset($response['success']) && $response['success'] === true;
    }
    

    public static function sanitizeInput($input) {
        if (is_array($input)) {
            foreach ($input as $key => $value) {
                $input[$key] = self::sanitizeInput($value);
            }
            return $input;
        }
        
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
    

    public static function validatePasswordStrength($password) {
        $errors = [];
        
        if (strlen($password) < PASSWORD_MIN_LENGTH) {
            $errors[] = "Password must be at least " . PASSWORD_MIN_LENGTH . " characters long";
        }
        
        if (PASSWORD_REQUIRE_UPPERCASE && !preg_match('/[A-Z]/', $password)) {
            $errors[] = "Password must contain at least one uppercase letter";
        }
        
        if (PASSWORD_REQUIRE_LOWERCASE && !preg_match('/[a-z]/', $password)) {
            $errors[] = "Password must contain at least one lowercase letter";
        }
        
        if (PASSWORD_REQUIRE_NUMBER && !preg_match('/[0-9]/', $password)) {
            $errors[] = "Password must contain at least one number";
        }
        
        if (PASSWORD_REQUIRE_SPECIAL && !preg_match('/[^A-Za-z0-9]/', $password)) {
            $errors[] = "Password must contain at least one special character";
        }
        
        return $errors;
    }
    

    public static function preventXSS() {

        header("X-XSS-Protection: 1; mode=block");
        header("X-Content-Type-Options: nosniff");
        header("X-Frame-Options: DENY");
        header("Content-Security-Policy: default-src 'self'; script-src 'self' https://www.google.com https://www.gstatic.com; style-src 'self' 'unsafe-inline'; img-src 'self' data:; connect-src 'self'; font-src 'self'; object-src 'none'; media-src 'self'; frame-src https://www.google.com;");
        header("Referrer-Policy: strict-origin-when-cross-origin");
        

        if (session_status() === PHP_SESSION_NONE) {

            ini_set('session.cookie_httponly', 1);
            ini_set('session.cookie_secure', 1);
            ini_set('session.use_only_cookies', 1);
            ini_set('session.cookie_samesite', 'Lax');
        }
    }
    

    public static function checkLoginAttempts($email, $db) {
        $sql = "SELECT attempts, last_attempt FROM login_attempts WHERE email = ?";
        $result = $db->fetch($sql, [$email]);
        
        if (!$result) {

            $db->insert('login_attempts', [
                'email' => $email,
                'attempts' => 1,
                'last_attempt' => time()
            ]);
            return true;
        }
        
        $attempts = $result['attempts'];
        $lastAttempt = $result['last_attempt'];
        

        if ($attempts >= MAX_LOGIN_ATTEMPTS && time() - $lastAttempt < LOGIN_LOCKOUT_TIME) {
            return false;
        }
        

        if ($attempts >= MAX_LOGIN_ATTEMPTS && time() - $lastAttempt >= LOGIN_LOCKOUT_TIME) {
            $db->update('login_attempts', [
                'attempts' => 1,
                'last_attempt' => time()
            ], 'email = ?', [$email]);
            return true;
        }
        

        $db->update('login_attempts', [
            'attempts' => $attempts + 1,
            'last_attempt' => time()
        ], 'email = ?', [$email]);
        
        return $attempts + 1 < MAX_LOGIN_ATTEMPTS;
    }
    

    public static function resetLoginAttempts($email, $db) {
        $db->update('login_attempts', [
            'attempts' => 0,
            'last_attempt' => time()
        ], 'email = ?', [$email]);
    }
}