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
$email = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_POST['csrf_token']) || !Security::verifyCSRFToken($_POST['csrf_token'])) {
        $errors[] = 'Invalid form submission.';
    } else {

        $email = Security::sanitizeInput($_POST['email']);
        

        if (empty($email)) {
            $errors[] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        

        if (defined('RECAPTCHA_SECRET_KEY') && !empty(RECAPTCHA_SECRET_KEY)) {
            $recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';
            
            if (empty($recaptchaResponse)) {
                $errors[] = 'Please complete the reCAPTCHA.';
            } else if (!Security::verifyRecaptcha($recaptchaResponse)) {
                $errors[] = 'reCAPTCHA verification failed. Please try again.';
            }
        }
        

        if (empty($errors)) {
            $result = $user->requestPasswordReset($email);
            
            if ($result['success']) {
                $success = true;
                $email = ''; 
            } else {
                $errors[] = $result['message'];
            }
        }
    }
}


$csrfToken = Security::generateCSRFToken();


$pageTitle = 'Forgot Password';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - ClinicOfAI</title>
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/style.css">
    <style>

        .noise-overlay {
            background-image: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADIAAAAyCAMAAAAp4XiDAAAAUVBMVEWFhYWDg4N3d3dtbW17e3t1dXWBgYGHh4d5eXlzc3OLi4ubm5uVlZWPj4+NjY19fX2JiYl/f39ra2uRkZGZmZlpaWmXl5dvb29xcXGTk5NnZ2c8TV1mAAAAG3RSTlNAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEAvEOwtAAAFVklEQVR4XpWWB67c2BUFb3g557T/hRo9/WUMZHlgr4Bg8Z4qQgQJlHI4A8SzFVrapvmTF9O7dmYRFZ60YiBhJRCgh1FYhiLAmdvX0CzTOpNE77ME0Zty/nWWzchDtiqrmQDeuv3powQ5ta2eN0FY0InkqDD73lT9c9lEzwUNqgFHs9VQce3TVClFCQrSTfOiYkVJQBmpbq2L6iZavPnAPcoU0dSw0SUTqz/GtrGuXfbyyBniKykOWQWGqwwMA7QiYAxi+IlPdqo+hYHnUt5ZPfnsHJyNiDtnpJyayNBkF6cWoYGAMY92U2hXHF/C1M8uP/ZtYdiuj26UdAdQQSXQErwSOMzt/XWRWAz5GuSBIkwG1H3FabJ2OsUOUhGC6tK4EMtJO0ttC6IBD3kM0ve0tJwMdSfjZo+EEISaeTr9P3wYrGjXqyC1krcKdhMpxEnt5JetoulscpyzhXN5FRpuPHvbeQaKxFAEB6EN+cYN6xD7RYGpXpNndMmZgM5Dcs3YSNFDHUo2LGfZuukSWyUYirJAdYbF3MfqEKmjM+I2EfhA94iG3L7uKrR+GdWD73ydlIB+6hgref1QTlmgmbM3/LeX5GI1Ux1RWpgxpLuZ2+I+IjzZ8wqE4nilvQdkUdfhzI5QDWy+kw5Wgg2pGpeEVeCCA7b85BO3F9DzxB3cdqvBzWcmzbyMiqhzuYqtHRVG2y4x+KOlnyqla8AoWWpuBoYRxzXrfKuILl6SfiWCbjxoZJUaCBj1CjH7GIaDbc9kqBY3W/Rgjda1iqQcOJu2WW+76pZC9QG7M00dffe9hNnseupFL53r8F7YHSwJWUKP2q+k7RdsxyOB11n0xtOvnW4irMMFNV4H0uqwS5ExsmP9AxbDTc9JwgneAT5vTiUSm1E7BSflSt3bfa1tv8Di3R8n3Af7MNWzs49hmauE2wP+ttrq+AsWpFG2awvsuOqbipWHgtuvuaAE+A1Z/7gC9hesnr+7wqCwG8c5yAg3AL1fm8T9AZtp/bbJGwl1pNrE7RuOX7PeMRUERVaPpEs+yqeoSmuOlokqw49pgomjLeh7icHNlG19yjs6XXOMedYm5xH2YxpV2tc0Ro2jJfxC50ApuxGob7lMsxfTbeUv07TyYxpeLucEH1gNd4IKH2LAg5TdVhlCafZvpskfncCfx8pOhJzd76bJWeYFnFciwcYfubRc12Ip/ppIhA1/mSZ/RxjFDrJC5xifFjJpY2Xl5zXdguFqYyTR1zSp1Y9p+tktDYYSNflcxI0iyO4TPBdlRcpeqjK/piF5bklq77VSEaA+z8qmJTFzIWiitbnzR794USKBUaT0NTEsVjZqLaFVqJoPN9ODG70IPbfBHKK+/q/AWR0tJzYHRULOa4MP+W/HfGadZUbfw177G7j/OGbIs8TahLyynl4X4RinF793Oz+BU0saXtUHrVBFT/DnA3ctNPoGbs4hRIjTok8i+algT1lTHi4SxFvONKNrgQFAq2/gFnWMXgwffgYMJpiKYkmW3tTg3ZQ9Jq+f8XN+A5eeUKHWvJWJ2sgJ1Sop+wwhqFVijqWaJhwtD8MNlSBeWNNWTa5Z5kPZw5+LbVT99wqTdx29lMUH4OIG/D86ruKEauBjvH5xy6um/Sfj7ei6UUVk4AIl3MyD4MSSTOFgSwsH/QJWaQ5as7ZcmgBZkzjjU1UrQ74ci1gWBCSGHtuV1H2mhSnO3Wp/3fEV5a+4wz
        }
    </style>
</head>
<body>
    <div class="noise-overlay"></div>
    <div class="grid-overlay"></div>
    
    <div class="cursor-follower"></div>
    <div class="cursor-dot"></div>
    
    <header class="main-header">
        <div class="container header-container">
            <div class="logo-container">
                <a href="home.php" class="logo">
                    <span class="logo-text">CLINIC<span class="highlight">OF</span>AI</span>
                </a>
            </div>
            
            <nav class="main-nav">
                <ul class="nav-list">
                    <li class="nav-item dropdown">
                        <a href="#" class="nav-link" data-text="">Learn AI/ML</a>
                        <div class="dropdown-menu">
                            <a href="#" class="dropdown-item">AI For Executives</a>
                            <a href="#" class="dropdown-item">10x AI Engineer</a>
                            <a href="#" class="dropdown-item">DevOpsSec AI</a>
                            <a href="#" class="dropdown-item">GenAI Fundamentals</a>
                            <a href="#" class="dropdown-item">Custom Team Training</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a href="#" class="nav-link" data-text="">GenAI & ML Solutions</a>
                        <div class="dropdown-menu">
                            <a href="#" class="dropdown-item">Our Products</a>
                            <a href="#" class="dropdown-item">Custom AI Development</a>
                            <a href="#" class="dropdown-item">Strategic AI Consulting</a>
                            <a href="#" class="dropdown-item">Industry Solutions</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a href="#" class="nav-link" data-text="">Talent Hub</a>
                        <div class="dropdown-menu">
                            <a href="#" class="dropdown-item">Hire GenAI Talent</a>
                            <a href="#" class="dropdown-item">Join Our Talent Network</a>
                            <a href="#" class="dropdown-item">Career Development</a>
                        </div>
                    </li>
                    <li class="nav-item"><a href="#why" class="nav-link" data-text="">Why ClinicOfAI?</a></li>
                    <li class="nav-item dropdown">
                        <a href="#" class="nav-link" data-text="Resources">Resources</a>
                        <div class="dropdown-menu">
                            <a href="#" class="dropdown-item">Videos</a>
                            <a href="#" class="dropdown-item">Events</a>
                            <a href="#" class="dropdown-item">Community Portal - Discord</a>
                        </div>
                    </li>
                    <li class="nav-item"><a href="#pricing" class="nav-link" data-text="Pricing">Pricing</a></li>
                </ul>
            </nav>
            
            <div class="header-actions">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="btn btn-primary">Dashboard</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline">Login</a>
                    <a href="register.php" class="btn btn-primary">Sign Up</a>
                    <a href="#start" class="btn btn-cta">Start Your AI Journey</a>
                <?php endif; ?>
            </div>
            
            <button class="menu-toggle" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>
    
    <main>
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-header">
                    <h1>Forgot Password</h1>
                    <p>Enter your email address to reset your password</p>
                </div>
                
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <p>If your email is registered, you will receive a password reset link shortly.</p>
                        <p>Please check your email and follow the instructions to reset your password.</p>
                        <p><a href="login.php">Return to Login</a></p>
                    </div>
                <?php else: ?>
                    <form method="POST" action="forgot-password.php" class="auth-form">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                        
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required autofocus>
                        </div>
                        
                        <?php if (defined('RECAPTCHA_SITE_KEY') && !empty(RECAPTCHA_SITE_KEY)): ?>
                            <div class="form-group recaptcha">
                                <div class="g-recaptcha" data-sitekey="<?php echo RECAPTCHA_SITE_KEY; ?>"></div>
                            </div>
                            <?php endif; ?>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-block">
                                <span>Reset Password</span>
                                <i class="fas fa-key"></i>
                            </button>
                        </div>
                        
                        <div class="auth-links">
                            <a href="login.php">Back to Login</a>
                            <span class="separator">|</span>
                            <a href="register.php">Create Account</a>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </main>
    
    <script>

        document.addEventListener('DOMContentLoaded', function() {
            const cursor = document.querySelector('.cursor-dot');
            const follower = document.querySelector('.cursor-follower');
            
            document.addEventListener('mousemove', function(e) {
                cursor.style.left = e.clientX + 'px';
                cursor.style.top = e.clientY + 'px';
                
                follower.style.left = e.clientX + 'px';
                follower.style.top = e.clientY + 'px';
            });
            

            const header = document.querySelector('.main-header');
            const menuToggle = document.querySelector('.menu-toggle');
            const navList = document.querySelector('.nav-list');
            
            window.addEventListener('scroll', function() {
                if (window.scrollY > 50) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
            });
            

            menuToggle.addEventListener('click', function() {
                navList.classList.toggle('active');
                menuToggle.classList.toggle('active');
            });
        });
    </script>
</body>
</html>

<?php

if (defined('RECAPTCHA_SITE_KEY') && !empty(RECAPTCHA_SITE_KEY)):
?>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<?php endif; ?>
