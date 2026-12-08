<?php
require_once __DIR__ . '/database.php';

// Initialize database connection
$db = new Database();

// Auto-initialize database schema if needed
function autoInitializeDatabase() {
    global $db;
    
    try {
        // Check if admin table exists
        $db->query("SHOW TABLES LIKE 'admin'");
        $result = $db->single();
        
        if (!$result) {
            // Tables don't exist, create them
            $schemaFile = __DIR__ . '/../../database/database_schema.sql';
            if (file_exists($schemaFile)) {
                $sql = file_get_contents($schemaFile);
                
                // Remove comments
                $sql = preg_replace('/--.*$/m', '', $sql);
                
                // Parse SQL statements properly
                $statements = parseSQLStatements($sql);
                error_log("Parsed " . count($statements) . " SQL statements");
                
                foreach ($statements as $index => $statement) {
                    $statement = trim($statement);
                    if (empty($statement)) continue;
                    
                    try {
                        // Use direct PDO execution for better handling of complex statements
                        $pdo = $db->getPDO(); // Get the PDO instance
                        $result = $pdo->exec($statement);
                        error_log("Successfully executed statement: " . substr($statement, 0, 50) . "... (affected rows: " . $result . ")");
                    } catch (Exception $e) {
                        error_log("SQL execution error: " . $e->getMessage() . " for statement: " . substr($statement, 0, 100));
                        // Continue with other statements even if one fails
                    }
                }
                
                // Set success message
                setFlashMessage('success', 'Database initialized successfully! Welcome to ' . SITE_NAME);
                return true; // Schema initialized
            }
        }
        
        return false; // Tables already exist
    } catch (Exception $e) {
        error_log("Auto-initialization error: " . $e->getMessage());
        return false;
    }
}

// Parse SQL statements properly handling multi-line statements
function parseSQLStatements($sql) {
    $statements = [];
    $currentStatement = '';
    $inString = false;
    $stringChar = '';
    $lines = explode("\n", $sql);
    
    foreach ($lines as $line) {
        $line = rtrim($line);
        
        // Skip empty lines
        if (empty($line)) continue;
        
        $currentStatement .= $line . "\n";
        
        // Check for string literals
        for ($i = 0; $i < strlen($line); $i++) {
            $char = $line[$i];
            
            if (!$inString && ($char === "'" || $char === '"')) {
                $inString = true;
                $stringChar = $char;
            } elseif ($inString && $char === $stringChar && $line[$i-1] !== '\\') {
                $inString = false;
            }
        }
        
        // If we're not in a string and the line ends with semicolon, it's a complete statement
        if (!$inString && substr(trim($line), -1) === ';') {
            $statements[] = trim($currentStatement);
            $currentStatement = '';
        }
    }
    
    // Add any remaining statement
    if (!empty(trim($currentStatement))) {
        $statements[] = trim($currentStatement);
    }
    
    return $statements;
}

// Run auto-initialization
autoInitializeDatabase();

// Sanitize input data
function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Hash password
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Verify password (plain text comparison for demo purposes)
function verifyPassword($password, $hash) {
    // For demo purposes, use plain text comparison
    // In production, you should use password_verify($password, $hash)
    return $password === $hash;
}

// Check if user is logged in
function isLoggedIn($userType = 'developer') {
    return isset($_SESSION[$userType . '_id']) && !empty($_SESSION[$userType . '_id']);
}

// Redirect function
function redirect($url) {
    header("Location: " . $url);
    exit();
}

// Generate CSRF token
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verify CSRF token
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Format date
function formatDate($date) {
    return date('M d, Y', strtotime($date));
}

// Truncate text
function truncateText($text, $length = 100) {
    if (strlen($text) > $length) {
        return substr($text, 0, $length) . '...';
    }
    return $text;
}

// Escape output for HTML
function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Flash message system
function setFlashMessage($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
}

function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

// Admin authentication functions
function loginAdmin($email, $password) {
    global $db;
    
    $db->query('SELECT * FROM admin WHERE email = :email');
    $db->bind(':email', $email);
    $admin = $db->single();
    
    if ($admin && verifyPassword($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_email'] = $admin['email'];
        $_SESSION['admin_first_name'] = $admin['first_name'];
        $_SESSION['admin_last_name'] = $admin['last_name'];
        return true;
    }
    return false;
}

function logoutAdmin() {
    unset($_SESSION['admin_id']);
    unset($_SESSION['admin_email']);
    unset($_SESSION['admin_first_name']);
    unset($_SESSION['admin_last_name']);
    session_destroy();
}

// Developer authentication functions
function loginDeveloper($email, $password) {
    global $db;
    
    $db->query('SELECT * FROM developer WHERE email = :email');
    $db->bind(':email', $email);
    $developer = $db->single();
    
    if ($developer && verifyPassword($password, $developer['password'])) {
        $_SESSION['developer_id'] = $developer['id'];
        $_SESSION['developer_first_name'] = $developer['first_name'];
        $_SESSION['developer_last_name'] = $developer['last_name'];
        $_SESSION['developer_email'] = $developer['email'];
        return true;
    }
    return false;
}

function registerDeveloper($first_name, $last_name, $email, $password, $mobile = '') {
    global $db;
    
    // Check if email already exists
    $db->query('SELECT id FROM developer WHERE email = :email');
    $db->bind(':email', $email);
    if ($db->single()) {
        return false; // Email already exists
    }
    
    // Insert new developer
    $db->query('INSERT INTO developer (first_name, last_name, email, password, mobile) VALUES (:first_name, :last_name, :email, :password, :mobile)');
    $db->bind(':first_name', $first_name);
    $db->bind(':last_name', $last_name);
    $db->bind(':email', $email);
    $db->bind(':password', $password); // Store password as plain text for demo
    $db->bind(':mobile', $mobile);
    
    return $db->execute();
}

function logoutDeveloper() {
    unset($_SESSION['developer_id']);
    unset($_SESSION['developer_first_name']);
    unset($_SESSION['developer_last_name']);
    unset($_SESSION['developer_email']);
    session_destroy();
}

// Get user's full name
function getUserFullName($userType = 'developer') {
    if ($userType === 'admin') {
        if (isset($_SESSION['admin_first_name']) && isset($_SESSION['admin_last_name'])) {
            return $_SESSION['admin_first_name'] . ' ' . $_SESSION['admin_last_name'];
        }
    } else {
        if (isset($_SESSION['developer_first_name']) && isset($_SESSION['developer_last_name'])) {
            return $_SESSION['developer_first_name'] . ' ' . $_SESSION['developer_last_name'];
        }
    }
    return 'User';
}

// Get all programming languages
function getProgrammingLanguages() {
    global $db;
    $db->query('SELECT * FROM programming_language ORDER BY name');
    return $db->resultset();
}

// Get all categories
function getCategories() {
    global $db;
    $db->query('SELECT * FROM category ORDER BY name');
    return $db->resultset();
}

// Get codes with filters
function getCodes($language_id = null, $category_id = null, $search = null, $limit = null) {
    global $db;
    
    $sql = 'SELECT c.*, pl.name as language_name, cat.name as category_name, 
                   CONCAT(d.first_name, " ", d.last_name) as developer_name 
            FROM code c 
            LEFT JOIN programming_language pl ON c.language_id = pl.id 
            LEFT JOIN category cat ON c.category_id = cat.id 
            LEFT JOIN developer d ON c.developer_id = d.id 
            WHERE 1=1';
    
    if ($language_id) {
        $sql .= ' AND c.language_id = :language_id';
    }
    
    if ($category_id) {
        $sql .= ' AND c.category_id = :category_id';
    }
    
    if ($search) {
        $sql .= ' AND (c.title LIKE :search OR c.description LIKE :search OR c.code LIKE :search)';
    }
    
    $sql .= ' ORDER BY c.created_at DESC';
    
    if ($limit) {
        $sql .= ' LIMIT :limit';
    }
    
    $db->query($sql);
    
    if ($language_id) {
        $db->bind(':language_id', $language_id);
    }
    
    if ($category_id) {
        $db->bind(':category_id', $category_id);
    }
    
    if ($search) {
        $db->bind(':search', '%' . $search . '%');
    }
    
    if ($limit) {
        $db->bind(':limit', $limit, PDO::PARAM_INT);
    }
    
    return $db->resultset();
}

// Get single code by ID
function getCodeById($id) {
    global $db;
    
    $db->query('SELECT c.*, pl.name as language_name, cat.name as category_name, 
                       CONCAT(d.first_name, " ", d.last_name) as developer_name 
                FROM code c 
                LEFT JOIN programming_language pl ON c.language_id = pl.id 
                LEFT JOIN category cat ON c.category_id = cat.id 
                LEFT JOIN developer d ON c.developer_id = d.id 
                WHERE c.id = :id');
    $db->bind(':id', $id);
    return $db->single();
}

// Check if database needs initialization (simplified version)
function checkDatabaseInitialization() {
    // This function is kept for backward compatibility
    // The actual initialization is now handled automatically in autoInitializeDatabase()
    return;
}

// Get statistics functions
function getProgrammingLanguagesCount() {
    global $db;
    $db->query('SELECT COUNT(*) as count FROM programming_language');
    $result = $db->single();
    return $result['count'];
}

function getDevelopersCount() {
    global $db;
    $db->query('SELECT COUNT(*) as count FROM developer');
    $result = $db->single();
    return $result['count'];
}

function getCodesCount() {
    global $db;
    $db->query('SELECT COUNT(*) as count FROM code');
    $result = $db->single();
    return $result['count'];
}

function getCategoriesCount() {
    global $db;
    $db->query('SELECT COUNT(*) as count FROM category');
    $result = $db->single();
    return $result['count'];
}

// Get all statistics in one function for efficiency
function getStatistics() {
    global $db;
    
    $stats = [];
    
    // Get programming languages count
    $db->query('SELECT COUNT(*) as count FROM programming_language');
    $result = $db->single();
    $stats['programming_languages'] = $result['count'];
    
    // Get developers count
    $db->query('SELECT COUNT(*) as count FROM developer');
    $result = $db->single();
    $stats['developers'] = $result['count'];
    
    // Get codes count
    $db->query('SELECT COUNT(*) as count FROM code');
    $result = $db->single();
    $stats['codes'] = $result['count'];
    
    // Get categories count
    $db->query('SELECT COUNT(*) as count FROM category');
    $result = $db->single();
    $stats['categories'] = $result['count'];
    
    return $stats;
}
?>

