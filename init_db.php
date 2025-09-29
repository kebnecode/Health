<?php
/**
 * Database Initialization Script
 */

// Include configuration
require_once 'app/config/config.php';

// Get database connection
$conn = getDBConnection();

// Read SQL file
$sql_file = 'database/migrations/001_create_tables.sql';
if (!file_exists($sql_file)) {
    die("SQL file not found: $sql_file");
}

$sql_content = file_get_contents($sql_file);

// Split SQL content into individual statements
$statements = explode(';', $sql_content);

// Execute each statement
foreach ($statements as $statement) {
    $statement = trim($statement);
    if (!empty($statement)) {
        if (!$conn->query($statement)) {
            echo "Error executing statement: " . $conn->error . "\n";
            echo "Statement: $statement\n\n";
        }
    }
}

echo "Database initialization completed successfully!\n";

// Close connection
$conn->close();
?>