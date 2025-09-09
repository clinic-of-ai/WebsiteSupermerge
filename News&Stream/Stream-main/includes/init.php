<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

ob_start();


if ($_SERVER['SERVER_NAME'] === 'localhost' || $_SERVER['SERVER_NAME'] === '127.0.0.1') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}


require_once 'config/config.php';


require_once 'includes/db.php';
require_once 'includes/security.php';
require_once 'includes/session.php';
require_once 'includes/user.php';
require_once 'includes/email.php';
require_once 'includes/utils.php';


Session::start();


Security::preventXSS();


$db = Database::getInstance();


$user = new User($db->getConnection());


$email = new Email();


$isLoggedIn = Session::isLoggedIn();
$isAdmin = Session::isAdmin();


$currentPage = basename($_SERVER['PHP_SELF']);