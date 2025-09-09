-- Create database
CREATE DATABASE IF NOT EXISTS hacklab;
USE hacklab;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    bio TEXT,
    avatar VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Challenges table
CREATE TABLE IF NOT EXISTS challenges (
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
);

-- User challenges table
CREATE TABLE IF NOT EXISTS user_challenges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    challenge_id INT NOT NULL,
    completed BOOLEAN DEFAULT 0,
    completed_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (challenge_id) REFERENCES challenges(id) ON DELETE CASCADE,
    UNIQUE KEY user_challenge (user_id, challenge_id)
);

-- Achievements table
CREATE TABLE IF NOT EXISTS achievements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    icon VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- User achievements table
CREATE TABLE IF NOT EXISTS user_achievements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    achievement_id INT NOT NULL,
    earned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (achievement_id) REFERENCES achievements(id) ON DELETE CASCADE,
    UNIQUE KEY user_achievement (user_id, achievement_id)
);

-- Sample data for challenges
INSERT INTO challenges (name, description, category, difficulty, points, flag, hints, files) VALUES
('Web Basics', 'Find the hidden flag in this simple web application.', 'web', 'easy', 25, 'hacklab{web_basics_completed}', 'Check the source code.\nLook for hidden elements.', 'web_basics.zip'),
('Crypto 101', 'Decrypt the message to find the flag.', 'crypto', 'easy', 30, 'hacklab{crypto_101_solved}', 'This is a classic Caesar cipher.\nThe shift is related to the challenge name.', 'encrypted.txt'),
('Memory Forensics', 'Analyze the memory dump to find the malicious process.', 'forensics', 'medium', 40, 'hacklab{memory_forensics_master}', 'Use Volatility to analyze the dump.\nLook for unusual processes.', 'memory.dump'),
('Binary Exploitation', 'Exploit the buffer overflow vulnerability to get the flag.', 'pwn', 'hard', 60, 'hacklab{buffer_overflow_expert}', 'The program is vulnerable to a buffer overflow.\nTry to overwrite the return address.', 'vuln.c,vuln'),
('Reverse Engineering Challenge', 'Reverse engineer the binary to find the correct input.', 'reverse', 'medium', 45, 'hacklab{reverse_engineering_pro}', 'The program checks for a specific input.\nUse a debugger to analyze the validation routine.', 'reverse_me.exe');

-- Sample data for achievements
INSERT INTO achievements (name, description, icon) VALUES
('First Blood', 'Complete your first challenge', 'fa-trophy'),
('Web Master', 'Complete 5 web challenges', 'fa-globe'),
('Crypto Expert', 'Complete all crypto challenges', 'fa-key'),
('Forensics Investigator', 'Complete 3 forensics challenges', 'fa-search'),
('All-Around Hacker', 'Complete at least one challenge in each category', 'fa-star');