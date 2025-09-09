<?php include 'includes/header.php'; ?>
<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<section class="hero">
    <div class="hero-content">
        <h1>Welcome to <span class="highlight">HackLab</span></h1>
        <p class="terminal-text" data-text="Are you ready to test your hacking skills?"></p>
        <p>Master cybersecurity through real-world challenges and hands-on learning.</p>
        <div class="hero-buttons">
            <a href="register.php" class="btn">Get Started</a>
            <a href="challenges.php" class="btn btn-outline">View Challenges</a>
        </div>
    </div>
    <div class="hero-overlay"></div>
</section>

<section class="features">
    <div class="container">
        <div class="section-title">
            <h2>Why Choose HackLab?</h2>
            <p>Learn cybersecurity through practical challenges in a safe environment</p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <i class="fas fa-shield-alt"></i>
                <h3>Real-World Scenarios</h3>
                <p>Practice on challenges modeled after real-world vulnerabilities and attack vectors.</p>
            </div>
            
            <div class="feature-card">
                <i class="fas fa-graduation-cap"></i>
                <h3>Learn By Doing</h3>
                <p>Hands-on approach to learning cybersecurity concepts and techniques.</p>
            </div>
            
            <div class="feature-card">
                <i class="fas fa-users"></i>
                <h3>Community Driven</h3>
                <p>Join a community of security enthusiasts and professionals.</p>
            </div>
        </div>
    </div>
</section>

<section class="challenges-preview">
    <div class="container">
        <div class="section-title">
            <h2>Featured Challenges</h2>
            <p>Test your skills with our most popular challenges</p>
        </div>
        
        <div class="challenges-grid">
            <div class="challenge-card">
                <div class="challenge-img">
                    <i class="fas fa-bug"></i>
                </div>
                <div class="challenge-content">
                    <h3>Web Exploitation</h3>
                    <p>Discover and exploit vulnerabilities in web applications.</p>
                    <div class="challenge-meta">
                        <span class="difficulty easy" data-tooltip="Beginner friendly">Easy</span>
                        <span class="points">25 points</span>
                    </div>
                </div>
            </div>
            
            <div class="challenge-card">
                <div class="challenge-img">
                    <i class="fas fa-network-wired"></i>
                </div>
                <div class="challenge-content">
                    <h3>Network Penetration</h3>
                    <p>Infiltrate a secured network and gain unauthorized access.</p>
                    <div class="challenge-meta">
                        <span class="difficulty medium" data-tooltip="Intermediate level">Medium</span>
                        <span class="points">40 points</span>
                    </div>
                </div>
            </div>
            
            <div class="challenge-card">
                <div class="challenge-img">
                    <i class="fas fa-file-code"></i>
                </div>
                <div class="challenge-content">
                    <h3>Reverse Engineering</h3>
                    <p>Analyze and understand compiled code to find hidden secrets.</p>
                    <div class="challenge-meta">
                        <span class="difficulty hard" data-tooltip="Advanced challenge">Hard</span>
                        <span class="points">60 points</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-5">
            <a href="challenges.php" class="btn">View All Challenges</a>
        </div>
    </div>
</section>

<section class="cta">
    <div class="container">
        <h2>Ready to Start Your Hacking Journey?</h2>
        <p>Join thousands of security enthusiasts and professionals on HackLab.</p>
        <a href="register.php" class="btn btn-lg">Sign Up Now</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>