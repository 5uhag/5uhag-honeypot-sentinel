<?php
// This script captures attack vectors and stores them for analysis

include 'db_connect.php';

// 1. Capture Network Data
$attacker_ip = $_SERVER['REMOTE_ADDR'];
$user_agent = $_SERVER['HTTP_USER_AGENT'];
$request_method = $_SERVER['REQUEST_METHOD'];
$timestamp = date("Y-m-d H:i:s");

// 2. Capture Payload (The "Hack")
$username = isset($_POST['username']) ? $_POST['username'] : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

// 3. Analyze Threat Type
$threat_level = "Low";
$attack_type = "Failed Login";

// Check for SQL Injection patterns
$sqli_signatures = ["'", "OR 1=1", "UNION SELECT", "--", "#", "admin'"];
foreach ($sqli_signatures as $sig) {
    if (stripos($username, $sig) !== false || stripos($password, $sig) !== false) {
        $threat_level = "Critical";
        $attack_type = "SQL Injection Attempt";
        break;
    }
}

// 4. Log to Database (Mock logic for GitHub display)
// In a live environment, this inserts into the 'threat_logs' table
$log_entry = "[$timestamp] IP: $attacker_ip | Type: $attack_type | User: $username | Pass: $password";
// file_put_contents('honeypot.log', $log_entry . PHP_EOL, FILE_APPEND);

// 5. Deception Response
// Delay execution to slow down Brute Force tools (Hydra/Burp)
sleep(2);
// Redirect back to login with a generic error
header("Location: admin.php?error=access_denied");
exit();
?>
