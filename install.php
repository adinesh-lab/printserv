<?php
/**
 * Database Schema & Installation Helper
 * Jaiwin Offset - Digital Print Services
 * 
 * This file can be used to manually verify or recreate the database structure
 */

// Only run this file if accessed directly and INSTALL_ALLOWED is set
// This is for security - prevents accidental execution

if (!defined('INSTALL_MODE') && php_sapi_name() !== 'cli') {
    // Check for installation parameter
    if (!isset($_GET['install']) || $_GET['install'] !== 'true') {
        die('Installation script. Add ?install=true to enable.');
    }
}

echo "<!-- Jaiwin Offset Database Setup -->\n";
echo "Database Installation Started...\n\n";

try {
    // Include database configuration
    require_once 'config/db.php';
    
    echo "✓ Database connection established\n";
    
    // Check if table exists
    $result = $conn->query("SHOW TABLES LIKE 'contact_messages'");
    
    if ($result && $result->num_rows > 0) {
        echo "✓ contact_messages table already exists\n";
        
        // Display table structure
        $structureResult = $conn->query("DESCRIBE contact_messages");
        echo "\nTable Structure:\n";
        while ($row = $structureResult->fetch_assoc()) {
            echo "  - " . $row['Field'] . " (" . $row['Type'] . ")\n";
        }
    } else {
        echo "! contact_messages table does not exist\n";
        echo "Creating table...\n";
        
        $createTableSQL = "CREATE TABLE IF NOT EXISTS contact_messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            phone VARCHAR(20) NOT NULL,
            email VARCHAR(100) NOT NULL,
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            ip_address VARCHAR(45),
            INDEX idx_email (email),
            INDEX idx_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        if ($conn->query($createTableSQL) === TRUE) {
            echo "✓ Table created successfully\n";
        } else {
            throw new Exception("Error creating table: " . $conn->error);
        }
    }
    
    // Display row count
    $countResult = $conn->query("SELECT COUNT(*) as count FROM contact_messages");
    $countRow = $countResult->fetch_assoc();
    echo "\n✓ Current messages in database: " . $countRow['count'] . "\n";
    
    echo "\n✅ Database setup verification complete!\n";
    
} catch (Exception $e) {
    echo "\n❌ Error: " . $e->getMessage() . "\n";
}

?>
