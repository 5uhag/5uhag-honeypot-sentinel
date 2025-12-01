-- 5uhag Threat Intelligence Schema

CREATE TABLE IF NOT EXISTS threat_captures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT,
    username_attempt VARCHAR(255),
    password_attempt VARCHAR(255),
    attack_signature VARCHAR(100), -- e.g., SQLi, XSS, Brute Force
    captured_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
