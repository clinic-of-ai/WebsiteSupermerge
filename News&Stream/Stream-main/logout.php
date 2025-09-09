<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'includes/init.php';


if ($isLoggedIn) {
    Utils::logActivity(Session::getUserId(), 'logout', 'User logged out', $db);
}


$user->logout();


Utils::redirect('login.php');
