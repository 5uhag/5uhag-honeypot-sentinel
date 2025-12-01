<?php
// Database Configuration
// WARNING: Do not commit real credentials to GitHub!

$db_host = getenv('DB_HOST'); // Load from environment variables for security
$db_user = getenv('DB_USER');
$db_pass = getenv('DB_PASS');
$db_name = "honeypot_logs";

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    // Return a generic error to avoid leaking server info
    die("Service Temporarily Unavailable");
}
?>
