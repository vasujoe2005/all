<?php
// Database configuration
$host = 'localhost';
$dbname = 'hospital_queue';
$username = 'root';
$password = '';

// Establish database connection
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database Connection Error: " . $e->getMessage());
}

// Function to generate token number (format: YYMMDD-XXX)
function generateTokenNumber() {
    global $conn;
    $prefix = date('ymd');
    
    $stmt = $conn->prepare("SELECT MAX(SUBSTRING_INDEX(token_number, '-', -1)) as max_num FROM tokens WHERE token_number LIKE :prefix");
    $stmt->bindValue(':prefix', $prefix . '-%');
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $number = (int)($result['max_num'] ?? 0) + 1;
    return $prefix . '-' . sprintf('%03d', $number);
}

// Initialize database tables if they don't exist
function initializeDatabase() {
    global $conn;
    
    try {
        // Create tokens table
        $conn->exec("CREATE TABLE IF NOT EXISTS tokens (
            token_id INT AUTO_INCREMENT PRIMARY KEY,
            token_number VARCHAR(20) NOT NULL,
            patient_name VARCHAR(100) NOT NULL,
            patient_age INT,
            patient_dob DATE,
            patient_phone VARCHAR(20),
            patient_email VARCHAR(100),
            problem TEXT,
            is_emergency BOOLEAN DEFAULT FALSE,
            status ENUM('waiting', 'current', 'completed', 'cancelled') DEFAULT 'waiting',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        
        // Create admin users table
        $conn->exec("CREATE TABLE IF NOT EXISTS admins (
            admin_id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            name VARCHAR(100),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        
        // Insert default admin if not exists
        $stmt = $conn->prepare("SELECT COUNT(*) FROM admins WHERE username = :username");
        $stmt->bindValue(':username', 'admin');
        $stmt->execute();
        
        if ($stmt->fetchColumn() == 0) {
            $password = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO admins (username, password, name) VALUES (:username, :password, :name)");
            $stmt->bindValue(':username', 'admin');
            $stmt->bindValue(':password', $password);
            $stmt->bindValue(':name', 'System Administrator');
            $stmt->execute();
        }
        
    } catch(PDOException $e) {
        die("Database Initialization Error: " . $e->getMessage());
    }
}

// Initialize database
initializeDatabase();