<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'code_templates_db');

// Application Configuration
define('SITE_URL', 'http://localhost/code-templates-website');
define('SITE_NAME', 'Code Templates Manager');

// Session Configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); 

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

