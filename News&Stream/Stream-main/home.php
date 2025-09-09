<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClinicOfAI - Advanced AI & GenAI Training Platform</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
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
                        <a href="#" class="nav-link" data-text="">Solutions</a>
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
                        <a href="#" class="nav-link" data-text="">Resources</a>
                        <div class="dropdown-menu">
                            <a href="#" class="dropdown-item">Videos</a>
                            <a href="#" class="dropdown-item">Events</a>
                            <a href="#" class="dropdown-item">Community Portal - Discord</a>
                        </div>
                    </li>
                    <li class="nav-item"><a href="#pricing" class="nav-link" data-text="">Pricing</a></li>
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
        
        <section class="hero-section">
            <div class="container">
                <div class="hero-content">
                    <h1 class="glitch-text" data-text="MASTER THE ART OF AI & GENAI">
                        MASTER THE ART OF AI & GENAI
                    </h1>
                    <p class="hero-subtitle">Train with real-world AI applications. Learn. Implement. Transform.</p>
                    <div class="hero-actions">
                        <a href="register.php" class="btn btn-primary btn-lg">
                            <span>Start Your AI Journey</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                        <a href="#features" class="btn btn-outline btn-lg">
                            <span>Explore Features</span>
                        </a>
                    </div>
                    
                    <div class="hero-stats">
                        <div class="stat-item">
                            <div class="stat-value" data-count="150">6</div>
                            <div class="stat-label">AI Solutions</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value" data-count="25000">1</div>
                            <div class="stat-label">Users</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value" data-count="99">98</div>
                            <div class="stat-label">Success Rate</div>
                            <span class="percent">%</span>
                        </div>
                    </div>
                </div>
                
                <div class="hero-visual">
                    <div class="cyber-sphere">
                        <div class="sphere-container">
                            <div class="sphere"></div>
                            <div class="sphere-shadow"></div>
                        </div>
                        <div class="orbit">
                            <div class="orbit-circle"></div>
                            <div class="satellite"></div>
                        </div>
                        <div class="orbit orbit-2">
                            <div class="orbit-circle"></div>
                            <div class="satellite satellite-2"></div>
                        </div>
                        <div class="orbit orbit-3">
                            <div class="orbit-circle"></div>
                            <div class="satellite satellite-3"></div>
                        </div>
                        <div class="data-points">
                            <?php for ($i = 0; $i < 20; $i++): ?>
                                <div class="data-point" style="--delay: <?php echo $i * 0.1; ?>s"></div>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <div class="code-rain">
                        <canvas id="codeRainCanvas"></canvas>
                    </div>
                </div>
            </div>
            
            <div class="scroll-indicator">
                <div class="mouse">
                    <div class="wheel"></div>
                </div>
                <div class="arrows">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </section>
        
        <section id="clinic" class="section clinic-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">What You Stand to Gain</h2>
                    <p class="section-subtitle">Our framework uses tried-and-tested GenAI technologies so SMEs and small business owners can benefit from the same AI gains at lower costs and risks.</p>
                </div>
                
                <div class="clinic-grid">
                    <div class="clinic-card" data-tilt>
                        <div class="card-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h3>Transparent partnership</h3>
                        <p>We believe in complete transparency in our partnerships, ensuring you understand every step of the AI implementation process.</p>
                    </div>
                    
                    <div class="clinic-card" data-tilt>
                        <div class="card-icon">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <h3>No hidden fees</h3>
                        <p>Our pricing is straightforward with no surprises. You'll know exactly what you're paying for from the start.</p>
                    </div>
                    
                    <div class="clinic-card" data-tilt>
                        <div class="card-icon">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <h3>Pragmatic approach</h3>
                        <p>We focus on practical, implementable AI solutions that deliver real business value rather than theoretical concepts.</p>
                    </div>
                    
                    <div class="clinic-card" data-tilt>
                        <div class="card-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h3>Results guaranteed in 15 days</h3>
                        <p>We commit to delivering measurable results within just 15 days of implementation, proving the value of our AI solutions.</p>
                    </div>
                </div>
                
                <div class="clinic-message">
                    <p>To harness the full potential of AI & GenAI you need a partner who can put it to work.</p>
                    <p>Whether is enabling new business capabilities or technological landscape efficiencies, our full-stack AI & GenAI offering covers the entirety of an enterprise value chain, putting AI to work where you need it here and now.</p>
                    <div class="clinic-cta">
                        <a href="#contact" class="btn btn-primary">Book a call</a>
                    </div>
                </div>
            </div>
        </section>
        
        <section id="solutions" class="section solutions-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">AI-Enterprise Engine</h2>
                    <p class="section-subtitle">Comprehensive AI solutions for every business need</p>
                </div>
                
                <div class="solutions-tabs">
                    <div class="tabs-nav">
                        <button class="tab-btn active" data-tab="growth">Growth OS</button>
                        <button class="tab-btn" data-tab="solo">Solo-Entrepreneur</button>
                        <button class="tab-btn" data-tab="enterprise">AI-Enterprise Engine</button>
                        <div class="tab-indicator"></div>
                    </div>
                    
                    <div class="tabs-content">
                        <div class="tab-panel active" id="growth-tab">
                            <div class="solution-content">
                                <div class="solution-info">
                                    <h3>Growth OS</h3>
                                    <p>Accelerate your business growth with our AI-powered operating system designed to optimize every aspect of your operations.</p>
                                    
                                    <ul class="solution-features">
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>AI-powered marketing campaigns</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Customer acquisition optimization</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Sales process automation</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Performance analytics</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Growth strategy development</span>
                                        </li>
                                    </ul>
                                    
                                    <a href="#" class="btn btn-primary">Request Demo</a>
                                </div>
                                
                                <div class="solution-visual">
                                    <div class="hexagon-grid">
                                        <?php for ($i = 0; $i < 20; $i++): ?>
                                            <div class="hexagon" style="--delay: <?php echo $i * 0.1; ?>s"></div>
                                        <?php endfor; ?>
                                    </div>
                                    <div class="solution-image">
                                        <img src="images/growth-os.png" alt="Growth OS" class="parallax-image">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="tab-panel" id="solo-tab">
                            <div class="solution-content">
                                <div class="solution-info">
                                    <h3>Solo-Entrepreneur AI-Enterprise Engine</h3>
                                    <p>Empower your solo business with enterprise-level AI capabilities that multiply your productivity and effectiveness.</p>
                                    
                                    <ul class="solution-features">
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>AI personal assistant</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Automated content creation</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Client management system</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Task automation</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Business analytics dashboard</span>
                                        </li>
                                    </ul>
                                    
                                    <a href="#" class="btn btn-primary">Request Consultation</a>
                                </div>
                                
                                <div class="solution-visual">
                                    <div class="hexagon-grid">
                                        <?php for ($i = 0; $i < 20; $i++): ?>
                                            <div class="hexagon" style="--delay: <?php echo $i * 0.1; ?>s"></div>
                                        <?php endfor; ?>
                                    </div>
                                    <div class="solution-image">
                                        <img src="images/solo-entrepreneur.png" alt="Solo-Entrepreneur" class="parallax-image">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="tab-panel" id="enterprise-tab">
                            <div class="solution-content">
                                <div class="solution-info">
                                    <h3>AI-Enterprise Engine</h3>
                                    <p>Transform your enterprise with our comprehensive AI solutions designed to optimize operations, enhance customer experiences, and drive innovation.</p>
                                    
                                    <ul class="solution-features">
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>AI-powered CRM</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>AI customer voice assistant</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Full infrastructure audit and automation</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Machine Learning prediction models</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Supply chain management optimization</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>AI-powered marketing campaigns</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Autonomous agent groups</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Predictive maintenance systems</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Human-AI collaboration tools</span>
                                        </li>
                                    </ul>
                                    
                                    <a href="#" class="btn btn-primary">Request Enterprise Demo</a>
                                </div>
                                
                                <div class="solution-visual">
                                    <div class="hexagon-grid">
                                        <?php for ($i = 0; $i < 20; $i++): ?>
                                            <div class="hexagon" style="--delay: <?php echo $i * 0.1; ?>s"></div>
                                        <?php endfor; ?>
                                    </div>
                                    <div class="solution-image">
                                        <img src="images/enterprise-ai.png" alt="Enterprise AI" class="parallax-image">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <section id="lab" class="section lab-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">The Lab</h2>
                    <p class="section-subtitle">Where AI skills are forged through practical applications</p>
                </div>
                
                <div class="lab-showcase">
                    <div class="lab-visual">
                        <div class="terminal-window">
                            <div class="terminal-header">
                                <div class="terminal-buttons">
                                    <span class="terminal-button close"></span>
                                    <span class="terminal-button minimize"></span>
                                    <span class="terminal-button maximize"></span>
                                </div>
                                <div class="terminal-title">clinicofai@terminal:~</div>
                            </div>
                            <div class="terminal-body">
                                <div class="terminal-content" id="terminalContent">
                                    <div class="line">$ <span class="command">./clinicofai</span></div>
                                    <div class="line">Initializing AI environment...</div>
                                    <div class="line">Loading AI models database... <span class="success">Done</span></div>
                                    <div class="line">Setting up virtual machines... <span class="success">Done</span></div>
                                    <div class="line">Establishing secure connections... <span class="success">Done</span></div>
                                    <div class="line">Welcome to ClinicOfAI! Choose your AI path:</div>
                                    <div class="line">1. GenAI Development</div>
                                    <div class="line">2. Machine Learning</div>
                                    <div class="line">3. AI Strategy</div>
                                    <div class="line">4. Enterprise AI</div>
                                    <div class="line">$ <span class="cursor"></span></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="lab-3d-model">
                            <div class="model-container">
                                <div class="cube">
                                    <div class="cube-face front"></div>
                                    <div class="cube-face back"></div>
                                    <div class="cube-face right"></div>
                                    <div class="cube-face left"></div>
                                    <div class="cube-face top"></div>
                                    <div class="cube-face bottom"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="lab-features">
                        <div class="lab-feature-card" data-tilt>
                            <div class="feature-icon">
                                <i class="fas fa-server"></i>
                            </div>
                            <h3>Real-world AI Applications</h3>
                            <p>Practice with AI systems that simulate real-world business challenges and solutions.</p>
                        </div>
                        
                        <div class="lab-feature-card" data-tilt>
                            <div class="feature-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <h3>Guided Learning</h3>
                            <p>Step-by-step tutorials and expert guidance to help you develop your AI skills.</p>
                        </div>
                        
                        <div class="lab-feature-card" data-tilt>
                            <div class="feature-icon">
                                <i class="fas fa-trophy"></i>
                            </div>
                            <h3>Practical Projects</h3>
                            <p>Build real AI solutions that you can implement in your business immediately.</p>
                        </div>
                        
                        <div class="lab-feature-card" data-tilt>
                            <div class="feature-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <h3>Community Support</h3>
                            <p>Connect with other AI enthusiasts and professionals to learn and grow together.</p>
                        </div>
                    </div>
                    
                    <div class="lab-cta">
                        <a href="challenges.php" class="btn btn-primary btn-lg">
                            <span>Enter The Lab</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>
        
        <section id="investors" class="section investors-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Investors </h2>
                    <p class="section-subtitle">Backed by leading AI and technology investors (all placeholders grabbed random stuff from google)</p>
                </div>
                
                <div class="investors-grid">
                    <div class="investor-card">
                        <div class="investor-logo">
                            <img src="images/investor1.png" alt="AI Ventures">
                        </div>
                        <h3>AI Ventures</h3>
                        <p>Leading the way in AI investments since 2010.</p>
                    </div>
                    
                    <div class="investor-card">
                        <div class="investor-logo">
                            <img src="images/investor2.png" alt="TechFuture Capital">
                        </div>
                        <h3>TechFuture Capital</h3>
                        <p>Focused on innovative AI solutions for the digital age.</p>
                    </div>
                    
                    <div class="investor-card">
                        <div class="investor-logo">
                            <img src="images/investor3.png" alt="Digital Innovation Fund">
                        </div>
                        <h3>Digital Innovation Fund</h3>
                        <p>Investing in the future of AI technology and applications.</p>
                    </div>
                    
                    <div class="investor-card">
                        <div class="investor-logo">
                            <img src="images/investor4.png" alt="AI Nexus Partners">
                        </div>
                        <h3>AI Nexus Partners</h3>
                        <p>Building connections between AI startups and enterprise.</p>
                    </div>
                </div>
                
                <div class="investor-metrics">
                    <div class="metric">
                        <div class="metric-value" data-count="12">0</div>
                        <div class="metric-label">Million in Funding</div>
                    </div>
                    
                    <div class="metric">
                        <div class="metric-value" data-count="4">0</div>
                        <div class="metric-label">Funding Rounds</div>
                    </div>
                    
                    <div class="metric">
                        <div class="metric-value" data-count="8">0</div>
                        <div class="metric-label">Strategic Partners</div>
                    </div>
                </div>
                
                <div class="investor-cta">
                    <h3>Interested in investing?</h3>
                    <p>Join us in our mission to make AI implementation accessible to businesses of all sizes.</p>
                    <a href="#contact" class="btn btn-outline">Contact Our Team</a>
                </div>
            </div>
        </section>
        
        <section id="talent" class="section talent-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Talent</h2>
                    <p class="section-subtitle">Join our team of AI experts</p>
                </div>
                
                <div class="talent-content">
                    <div class="talent-info">
                        <h3>Why Work With Us</h3>
                        <p>At ClinicOfAI, we're building the future of AI implementation. Join our team of passionate AI experts and help shape the next generation of business transformation.</p>
                        
                        <div class="talent-benefits">
                            <div class="benefit">
                                <div class="benefit-icon">
                                    <i class="fas fa-rocket"></i>
                                </div>
                                <div class="benefit-content">
                                    <h4>Innovation</h4>
                                    <p>Work on cutting-edge AI technologies and solutions.</p>
                                </div>
                            </div>
                            
                            <div class="benefit">
                                <div class="benefit-icon">
                                    <i class="fas fa-brain"></i>
                                </div>
                                <div class="benefit-content">
                                    <h4>Continuous Learning</h4>
                                    <p>Develop your skills with our learning resources and workshops.</p>
                                </div>
                            </div>
                            
                            <div class="benefit">
                                <div class="benefit-icon">
                                    <i class="fas fa-globe"></i>
                                </div>
                                <div class="benefit-content">
                                    <h4>Remote-First</h4>
                                    <p>Work from anywhere with our distributed team.</p>
                                </div>
                            </div>
                            
                            <div class="benefit">
                                <div class="benefit-icon">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div class="benefit-content">
                                    <h4>Growth</h4>
                                    <p>Be part of a rapidly growing company in the AI space.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="open-positions">
                        <h3>Open Positions</h3>
                        
                        <div class="positions-list">
                            <div class="position-card">
                                <h4>AI Research Scientist</h4>
                                <div class="position-meta">
                                    <span><i class="fas fa-map-marker-alt"></i> Remote</span>
                                    <span><i class="fas fa-clock"></i> Full-time</span>
                                </div>
                                <p>Research and develop new AI models and applications for our platform.</p>
                                <a href="#" class="btn btn-sm">Apply Now</a>
                            </div>
                            
                            <div class="position-card">
                                <h4>AI Solutions Architect</h4>
                                <div class="position-meta">
                                    <span><i class="fas fa-map-marker-alt"></i> Remote</span>
                                    <span><i class="fas fa-clock"></i> Full-time</span>
                                </div>
                                <p>Design and implement AI solutions for enterprise clients.</p>
                                <a href="#" class="btn btn-sm">Apply Now</a>
                            </div>
                            
                            <div class="position-card">
                                <h4>GenAI Developer</h4>
                                <div class="position-meta">
                                    <span><i class="fas fa-map-marker-alt"></i> Remote</span>
                                    <span><i class="fas fa-clock"></i> Full-time</span>
                                </div>
                                <p>Build and optimize generative AI applications for various business needs.</p>
                                <a href="#" class="btn btn-sm">Apply Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <section id="contact" class="section contact-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Contact</h2>
                    <p class="section-subtitle">Get in touch with our team</p>
                </div>
                
                <div class="contact-form-container">
                        <form class="contact-form" id="contactForm">
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text" id="name" name="name" class="form-control" required>
                                <div class="form-highlight"></div>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" class="form-control" required>
                                <div class="form-highlight"></div>
                            </div>
                            
                            <div class="form-group">
                                <label for="subject">Subject</label>
                                <select id="subject" name="subject" class="form-control" required>
                                    <option value="">Select a subject</option>
                                    <option value="general">General Inquiry</option>
                                    <option value="support">Technical Support</option>
                                    <option value="business">Business Partnership</option>
                                    <option value="investor">Investor Relations</option>
                                </select>
                                <div class="form-highlight"></div>
                            </div>
                            
                            <div class="form-group">
                                <label for="message">Message</label>
                                <textarea id="message" name="message" class="form-control" rows="5" required></textarea>
                                <div class="form-highlight"></div>
                            </div>
                            
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary btn-block">
                                    <span>Send Message</span>
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <div class="contact-info">
                        <div class="contact-card">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-details">
                                <h3>Location</h3>
                                <p>Kreuzstrasse 24, 8008 Zürich, Switzerland</p>
                            </div>
                        </div>
                        
                        <div class="contact-card">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-details">
                                <h3>Email</h3>
                                <p>info@clinicofai.com<br>support@clinicofai.com</p>
                            </div>
                        </div>
                        
                        <div class="contact-card">
                            <div class="contact-icon">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="contact-details">
                                <h3>Phone</h3>
                                <p>+41 79 960 84 77</p>
                            </div>
                        </div>
                        
                        <div class="social-links">
                            <a href="#" class="social-link" aria-label="Twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="social-link" aria-label="LinkedIn">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="social-link" aria-label="GitHub">
                                <i class="fab fa-github"></i>
                            </a>
                            <a href="#" class="social-link" aria-label="Discord">
                                <i class="fab fa-discord"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="world-map">
                <div class="map-container">
                    <div class="map-bg"></div>
                    <div class="map-points">
                        <div class="map-point" style="top: 30%; left: 20%;">
                            <div class="point-pulse"></div>
                        </div>
                        <div class="map-point" style="top: 40%; left: 45%;">
                            <div class="point-pulse"></div>
                        </div>
                        <div class="map-point" style="top: 25%; left: 70%;">
                            <div class="point-pulse"></div>
                        </div>
                        <div class="map-point" style="top: 60%; left: 80%;">
                            <div class="point-pulse"></div>
                        </div>
                        <div class="map-point" style="top: 70%; left: 30%;">
                            <div class="point-pulse"></div>
                        </div>
                    </div>
                    <div class="map-connections"></div>
                </div>
            </div>
        </section>
        
        <section id="about" class="section about-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">About Me</h2>
                    <p class="section-subtitle">The mind behind ClinicOfAI</p>
                </div>
                
                <div class="about-content">
                    <div class="about-image">
                        <div class="image-container">
                            <img src="images/founder.jpg" alt="Founder" class="founder-image">
                            <div class="image-glitch"></div>
                        </div>
                        
                        <div class="about-badges">
                            <div class="badge">
                                <i class="fas fa-brain"></i>
                                <span>AI Expert (Placeholder)</span>
                            </div>
                            <div class="badge">
                                <i class="fas fa-graduation-cap"></i>
                                <span>Ph.D.(Placeholder) </span>
                            </div>
                            <div class="badge">
                                <i class="fas fa-code"></i>
                                <span>Developer(Placeholder)</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="about-bio">
                        <h3>Philippe Kung</h3>
                        <div class="founder-title">Founder</div>
                        
                        <div class="bio-content">
                            
                            <p> (Placeholder)<p>
                            <p>As soon as we uncover the full extent of your workflow, we aim to eliminate all bottlenecks holding you back and work towards building a comprehensive system that can incrementally enhance your value chain from start to finish.</p>
                            <p> (Placeholder)<p>
                            
                        </div>
                        
                        <div class="founder-stats">
                            <div class="stat">
                                <div class="stat-value">123+</div>
                                <div class="stat-label">AI Implementations</div>
                            </div>
                            <div class="stat">
                                <div class="stat-value">123+</div>
                                <div class="stat-label">Research Papers</div>
                            </div>
                            <div class="stat">
                                <div class="stat-value">123+</div>
                                <div class="stat-label">Businesses Helped</div>
                            </div>
                        </div>
                        
                        <div class="founder-cta">
                            <a href="https://twitter.com/Philippe Kung" class="btn btn-outline btn-sm">
                                <i class="fab fa-twitter"></i>
                                <span>Follow on Twitter</span>
                            </a>
                            <a href="https://linkedin.com/in/Philippe Kung" class="btn btn-outline btn-sm">
                                <i class="fab fa-linkedin-in"></i>
                                <span>Connect on LinkedIn</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="cta-section">
            <div class="container">
                <div class="cta-content">
                    <h2>Ready to Transform Your Business with AI?</h2>
                    <p>Join thousands of businesses that have accelerated their growth with ClinicOfAI. Start your AI journey today.</p>
                    <div class="cta-actions">
                        <a href="register.php" class="btn btn-primary btn-lg">
                            <span>Get Started</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                        <a href="#features" class="btn btn-outline btn-lg">
                            <span>Learn More</span>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="cta-particles">
                <canvas id="particlesCanvas"></canvas>
            </div>
        </section>
    </main>
    
    <footer class="main-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <a href="home.php" class="footer-logo">
                        <span class="logo-text">CLINIC<span class="highlight">OF</span>AI</span>
                    </a>
                    <p class="footer-tagline">Train. Implement. Transform.</p>
                    <div class="footer-social">
                        <a href="#" class="social-link" aria-label="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="GitHub">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Discord">
                            <i class="fab fa-discord"></i>
                        </a>
                    </div>
                </div>
                
                <div class="footer-links">
                    <div class="footer-links-column">
                        <h3>Platform</h3>
                        <ul>
                            <li><a href="#">AI Solutions</a></li>
                            <li><a href="#">GenAI Tools</a></li>
                            <li><a href="#">Resources</a></li>
                            <li><a href="#">API</a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-links-column">
                        <h3>Company</h3>
                        <ul>
                            <li><a href="#about">About Us</a></li>
                            <li><a href="#investors">Investors</a></li>
                            <li><a href="#talent">Careers</a></li>
                            <li><a href="#">Blog</a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-links-column">
                        <h3>Support</h3>
                        <ul>
                            <li><a href="#">Help Center</a></li>
                            <li><a href="#">Documentation</a></li>
                            <li><a href="#contact">Contact Us</a></li>
                            <li><a href="#">Status</a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-links-column">
                        <h3>Legal</h3>
                        <ul>
                            <li><a href="#">Terms of Service</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Cookie Policy</a></li>
                            <li><a href="#">Security</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="copyright">
                    &copy; <?php echo date('Y'); ?> ClinicOfAI. All rights reserved.
                </div>
                <div class="footer-extra-links">
                    <a href="#">Sitemap</a>
                    <a href="#">Accessibility</a>
                    <a href="#">Responsible AI</a>
                </div>
            </div>
        </div>
    </footer>
    
    <div class="notification-container" id="notificationContainer"></div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.7.0/vanilla-tilt.min.js"></script>
    <script src="js/home.js"></script>
</body>
</html>