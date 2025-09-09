<?php



ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


session_start();


function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}


$default_config = [
    'host' => 'database-5017800504.webspace-host.com',
    'dbname' => 'dbs14204432',
    'username' => 'dbu5502357',
    'password' => 'T3FG9jQ8xK5Lh9J'
];


$config = $default_config;
$error = '';
$success = '';
$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['db_config'])) {

        $config['host'] = sanitize($_POST['host']);
        $config['dbname'] = sanitize($_POST['dbname']);
        $config['username'] = sanitize($_POST['username']);
        $config['password'] = $_POST['password']; 
        

        try {
            $dsn = "mysql:host={$config['host']}";
            $pdo = new PDO($dsn, $config['username'], $config['password']);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            

            $stmt = $pdo->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '{$config['dbname']}'");
            if ($stmt->rowCount() === 0) {
                $pdo->exec("CREATE DATABASE `{$config['dbname']}`");
                $success = "Database '{$config['dbname']}' created successfully.";
            }
            

            $_SESSION['db_config'] = $config;
            

            header('Location: install.php?step=2');
            exit;
        } catch (PDOException $e) {
            $error = "Database connection failed: " . $e->getMessage();
        }
    } elseif (isset($_POST['install_tables'])) {

        if (isset($_SESSION['db_config'])) {
            $config = $_SESSION['db_config'];
            
            try {

                $dsn = "mysql:host={$config['host']};dbname={$config['dbname']}";
                $pdo = new PDO($dsn, $config['username'], $config['password']);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                

                $sql = [

                    "CREATE TABLE IF NOT EXISTS users (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        username VARCHAR(50) NOT NULL UNIQUE,
                        email VARCHAR(100) NOT NULL UNIQUE,
                        password VARCHAR(255) NOT NULL,
                        bio TEXT,
                        avatar VARCHAR(255),
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                    )",
                    

                    "CREATE TABLE IF NOT EXISTS challenges (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        name VARCHAR(100) NOT NULL,
                        description TEXT NOT NULL,
                        category ENUM('web', 'crypto', 'forensics', 'reverse', 'pwn', 'misc') NOT NULL,
                        difficulty ENUM('easy', 'medium', 'hard') NOT NULL,
                        points INT NOT NULL,
                        flag VARCHAR(255) NOT NULL,
                        hints TEXT,
                        files VARCHAR(255),
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                    )",
                    

                    "CREATE TABLE IF NOT EXISTS user_challenges (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        user_id INT NOT NULL,
                        challenge_id INT NOT NULL,
                        completed BOOLEAN DEFAULT 0,
                        completed_at TIMESTAMP NULL,
                        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                        FOREIGN KEY (challenge_id) REFERENCES challenges(id) ON DELETE CASCADE,
                        UNIQUE KEY user_challenge (user_id, challenge_id)
                    )",
                    

                    "CREATE TABLE IF NOT EXISTS achievements (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        name VARCHAR(100) NOT NULL,
                        description TEXT NOT NULL,
                        icon VARCHAR(50) NOT NULL,
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                    )",
                    

                    "CREATE TABLE IF NOT EXISTS user_achievements (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        user_id INT NOT NULL,
                        achievement_id INT NOT NULL,
                        earned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                        FOREIGN KEY (achievement_id) REFERENCES achievements(id) ON DELETE CASCADE,
                        UNIQUE KEY user_achievement (user_id, achievement_id)
                    )"
                ];
                

                foreach ($sql as $query) {
                    $pdo->exec($query);
                }
                

                $sample_data = [

                    "INSERT INTO challenges (name, description, category, difficulty, points, flag, hints, files) VALUES
                    ('Web Basics', 'Find the hidden flag in this simple web application.', 'web', 'easy', 25, 'hacklab{web_basics_completed}', 'Check the source code.\nLook for hidden elements.', 'web_basics.zip'),
                    ('Crypto 101', 'Decrypt the message to find the flag.', 'crypto', 'easy', 30, 'hacklab{crypto_101_solved}', 'This is a classic Caesar cipher.\nThe shift is related to the challenge name.', 'encrypted.txt'),
                    ('Memory Forensics', 'Analyze the memory dump to find the malicious process.', 'forensics', 'medium', 40, 'hacklab{memory_forensics_master}', 'Use Volatility to analyze the dump.\nLook for unusual processes.', 'memory.dump'),
                    ('Binary Exploitation', 'Exploit the buffer overflow vulnerability to get the flag.', 'pwn', 'hard', 60, 'hacklab{buffer_overflow_expert}', 'The program is vulnerable to a buffer overflow.\nTry to overwrite the return address.', 'vuln.c,vuln'),
                    ('Reverse Engineering Challenge', 'Reverse engineer the binary to find the correct input.', 'reverse', 'medium', 45, 'hacklab{reverse_engineering_pro}', 'The program checks for a specific input.\nUse a debugger to analyze the validation routine.', 'reverse_me.exe')",
                    

                    "INSERT INTO achievements (name, description, icon) VALUES
                    ('First Blood', 'Complete your first challenge', 'fa-trophy'),
                    ('Web Master', 'Complete 5 web challenges', 'fa-globe'),
                    ('Crypto Expert', 'Complete all crypto challenges', 'fa-key'),
                    ('Forensics Investigator', 'Complete 3 forensics challenges', 'fa-search'),
                    ('All-Around Hacker', 'Complete at least one challenge in each category', 'fa-star')"
                ];
                

                foreach ($sample_data as $query) {
                    try {
                        $pdo->exec($query);
                    } catch (PDOException $e) {

                        if (!strpos($e->getMessage(), 'Duplicate entry')) {
                            throw $e;
                        }
                    }
                }
                

                $db_config = "<?php

\$host = '{$config['host']}';
\$dbname = '{$config['dbname']}';
\$username = '{$config['username']}';
\$password = '{$config['password']}';

try {
    \$pdo = new PDO(\"mysql:host=\$host;dbname=\$dbname\", \$username, \$password);
    \$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException \$e) {
    die(\"Database connection failed: \" . \$e->getMessage());
}
";
                

                if (!is_dir('includes')) {
                    mkdir('includes', 0755, true);
                }
                

                file_put_contents('includes/db.php', $db_config);
                

                if (!is_dir('uploads')) {
                    mkdir('uploads', 0755, true);
                }
                
                $success = "Installation completed successfully! Tables created and sample data inserted.";
                

                header('Location: install.php?step=3');
                exit;
            } catch (PDOException $e) {
                $error = "Error creating tables: " . $e->getMessage();
            } catch (Exception $e) {
                $error = "Error: " . $e->getMessage();
            }
        } else {
            $error = "Database configuration not found. Please go back to step 1.";
        }
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HackLab Installation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        :root {
            --primary: #ff6b01;
            --secondary: #1a1a1a;
            --dark: #121212;
            --gray: #2a2a2a;
            --light: #f5f5f5;
            --success: #00c853;
            --error: #f44336;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--dark);
            color: var(--light);
            line-height: 1.6;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
            padding-top: 40px;
        }
        
        .header h1 {
            color: var(--primary);
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .header p {
            font-size: 1.2rem;
            color: #999;
        }
        
        .install-card {
            background-color: var(--gray);
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        
        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
            position: relative;
        }
        
        .step:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 25px;
            right: -50%;
            width: 100%;
            height: 2px;
            background-color: var(--gray);
            z-index: 1;
        }
        
        .step-number {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: var(--gray);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-bottom: 10px;
            position: relative;
            z-index: 2;
        }
        
        .step.active .step-number {
            background-color: var(--primary);
            color: white;
        }
        
        .step.completed .step-number {
            background-color: var(--success);
            color: white;
        }
        
        .step-label {
            font-size: 0.9rem;
            color: #999;
        }
        
        .step.active .step-label {
            color: var(--primary);
        }
        
        .step.completed .step-label {
            color: var(--success);
        }
        
        .form-title {
            margin-bottom: 20px;
        }
        
        .form-title h2 {
            color: var(--primary);
            margin-bottom: 10px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .form-control {
            width: 100%;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            background-color: var(--secondary);
            color: var(--light);
            font-size: 1rem;
        }
        
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s;
            text-decoration: none;
        }
        
        .btn:hover {
            background-color: #e05a00;
        }
        
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .alert-success {
            background-color: rgba(0, 200, 83, 0.2);
            border: 1px solid var(--success);
            color: var(--success);
        }
        
        .alert-danger {
            background-color: rgba(244, 67, 54, 0.2);
            border: 1px solid var(--error);
            color: var(--error);
        }
        
        .text-center {
            text-align: center;
        }
        
        .mt-4 {
            margin-top: 20px;
        }
        
        .success-icon {
            font-size: 4rem;
            color: var(--success);
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
    <div class="header">
            <h1>HackLab Installation</h1>
            <p>Follow the steps below to install HackLab</p>
        </div>
        
        <div class="steps">
            <div class="step <?php echo $step >= 1 ? 'active' : ''; ?> <?php echo $step > 1 ? 'completed' : ''; ?>">
                <div class="step-number">
                    <?php echo $step > 1 ? '<i class="fas fa-check"></i>' : '1'; ?>
                </div>
                <div class="step-label">Database Setup</div>
            </div>
            <div class="step <?php echo $step >= 2 ? 'active' : ''; ?> <?php echo $step > 2 ? 'completed' : ''; ?>">
                <div class="step-number">
                    <?php echo $step > 2 ? '<i class="fas fa-check"></i>' : '2'; ?>
                </div>
                <div class="step-label">Install Tables</div>
            </div>
            <div class="step <?php echo $step >= 3 ? 'active' : ''; ?>">
                <div class="step-number">
                    <?php echo $step > 3 ? '<i class="fas fa-check"></i>' : '3'; ?>
                </div>
                <div class="step-label">Complete</div>
            </div>
        </div>
        
        <div class="install-card">
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($step === 1): ?>
                <div class="form-title">
                    <h2>Database Configuration</h2>
                    <p>Enter your database connection details below.</p>
                </div>
                
                <form method="post" action="install.php">
                    <div class="form-group">
                        <label for="host">Database Host</label>
                        <input type="text" id="host" name="host" class="form-control" value="<?php echo $config['host']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="dbname">Database Name</label>
                        <input type="text" id="dbname" name="dbname" class="form-control" value="<?php echo $config['dbname']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="username">Database Username</label>
                        <input type="text" id="username" name="username" class="form-control" value="<?php echo $config['username']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Database Password</label>
                        <input type="password" id="password" name="password" class="form-control" value="<?php echo $config['password']; ?>">
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" name="db_config" class="btn">Test Connection & Continue</button>
                    </div>
                </form>
            <?php elseif ($step === 2): ?>
                <div class="form-title">
                    <h2>Install Database Tables</h2>
                    <p>Click the button below to create the necessary tables and insert sample data.</p>
                </div>
                
                <form method="post" action="install.php?step=2">
                    <div class="form-group">
                        <p>The following tables will be created:</p>
                        <ul>
                            <li>users - Store user accounts and profiles</li>
                            <li>challenges - Store all cybersecurity challenges</li>
                            <li>user_challenges - Track user progress on challenges</li>
                            <li>achievements - Store available achievements</li>
                            <li>user_achievements - Track user earned achievements</li>
                        </ul>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" name="install_tables" class="btn">Install Tables</button>
                    </div>
                </form>
            <?php elseif ($step === 3): ?>
                <div class="text-center">
                    <div class="success-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h2>Installation Complete!</h2>
                    <p>HackLab has been successfully installed on your server.</p>
                    
                    <div class="mt-4">
                        <a href="index.php" class="btn">Go to Homepage</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center">
            <p>HackLab - Cybersecurity Training Platform</p>
        </div>
    </div>
    
    <script>

        document.addEventListener('DOMContentLoaded', function() {
            const passwordField = document.getElementById('password');
            if (passwordField) {
                const toggleBtn = document.createElement('button');
                toggleBtn.type = 'button';
                toggleBtn.textContent = 'Show';
                toggleBtn.style.marginLeft = '10px';
                toggleBtn.style.padding = '5px 10px';
                toggleBtn.style.backgroundColor = 'var(--secondary)';
                toggleBtn.style.border = 'none';
                toggleBtn.style.borderRadius = '3px';
                toggleBtn.style.color = 'var(--light)';
                toggleBtn.style.cursor = 'pointer';
                
                toggleBtn.addEventListener('click', function() {
                    if (passwordField.type === 'password') {
                        passwordField.type = 'text';
                        this.textContent = 'Hide';
                    } else {
                        passwordField.type = 'password';
                        this.textContent = 'Show';
                    }
                });
                
                passwordField.parentNode.appendChild(toggleBtn);
            }
        });
    </script>
</body>
</html>
