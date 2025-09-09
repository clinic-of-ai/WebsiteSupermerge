<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
class Session {
    public static function start() {

        if (session_status() === PHP_SESSION_NONE) {

            ini_set('session.cookie_httponly', 1);
            ini_set('session.use_only_cookies', 1);
            

            if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
                ini_set('session.cookie_secure', 1);
            }
            

            session_name(SESSION_NAME);
            

            session_start();
        }
        

        self::checkSessionTimeout();
        

        self::regenerateSessionId();
    }
    

    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    

    public static function isAdmin() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }
    

    private static function checkSessionTimeout() {
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {

            self::destroy();
            

            header('Location: login.php?timeout=1');
            exit;
        }
        

        $_SESSION['last_activity'] = time();
    }
    

    private static function regenerateSessionId() {
        if (!isset($_SESSION['last_regeneration'])) {
            $_SESSION['last_regeneration'] = time();
        } else if (time() - $_SESSION['last_regeneration'] > 1800) { 

            session_regenerate_id(true);
            $_SESSION['last_regeneration'] = time();
        }
    }
    

    public static function destroy() {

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
    

    public static function setFlash($type, $message) {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }
    

    public static function getFlash() {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }
    

    public static function hasFlash() {
        return isset($_SESSION['flash']);
    }
    

    public static function getUserId() {
        return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    }
    

    public static function getUsername() {
        return isset($_SESSION['username']) ? $_SESSION['username'] : null;
    }
    

    public static function getEmail() {
        return isset($_SESSION['email']) ? $_SESSION['email'] : null;
    }
    

    public static function getRole() {
        return isset($_SESSION['role']) ? $_SESSION['role'] : null;
    }
}