<?php
// Database setup verification script
// Run this first to ensure your database is set up correctly

require_once 'config.php';

echo "<h1>Campus Portal Database Setup Verification</h1>";
echo "<style>body{font-family:Arial;margin:20px;} .success{color:green;} .error{color:red;} .info{color:blue;}</style>";

try {
    // Check database connection
    echo "<h2>1. Database Connection</h2>";
    echo "<p class='success'>✓ Database connection successful!</p>";
    
    // Check if tables exist
    echo "<h2>2. Table Structure</h2>";
    $tables = ['Users', 'Announcements', 'LostFoundItems', 'Events', 'EventRSVPs', 'LendBorrowItems', 'Platforms', 'UserPlatformProfiles', 'AggregatedStats'];
    
    foreach ($tables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "<p class='success'>✓ Table '$table' exists</p>";
        } else {
            echo "<p class='error'>✗ Table '$table' missing</p>";
        }
    }
    
    // Check Users table structure
    echo "<h2>3. Users Table Structure</h2>";
    $stmt = $pdo->query("DESCRIBE Users");
    $columns = $stmt->fetchAll();
    foreach ($columns as $column) {
        echo "<p class='info'>- {$column['Field']} ({$column['Type']})</p>";
    }
    
    // Count existing data
    echo "<h2>4. Current Data</h2>";
    $user_count = $pdo->query("SELECT COUNT(*) FROM Users")->fetchColumn();
    $announcement_count = $pdo->query("SELECT COUNT(*) FROM Announcements")->fetchColumn();
    $event_count = $pdo->query("SELECT COUNT(*) FROM Events")->fetchColumn();
    
    echo "<p class='info'>Users: $user_count</p>";
    echo "<p class='info'>Announcements: $announcement_count</p>";
    echo "<p class='info'>Events: $event_count</p>";
    
    if ($user_count == 0) {
        echo "<h2>5. Quick Setup</h2>";
        echo "<p class='info'>No users found. You can:</p>";
        echo "<p>1. <a href='register.php'>Register a new account</a></p>";
        echo "<p>2. Go to <a href='index.php'>Campus Portal</a></p>";
    } else {
        echo "<h2>5. Status</h2>";
        echo "<p class='success'>✓ Setup appears complete! <a href='index.php'>Go to Campus Portal</a></p>";
    }

} catch (Exception $e) {
    echo "<h2>Database Error</h2>";
    echo "<p class='error'>Error: " . $e->getMessage() . "</p>";
    echo "<p class='info'>Please make sure:</p>";
    echo "<ul>";
    echo "<li>XAMPP is running (Apache + MySQL)</li>";
    echo "<li>You've imported the database_schema.sql file in phpMyAdmin</li>";
    echo "<li>Database 'campus_portal' exists</li>";
    echo "</ul>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Database Setup Check</title>
</head>
<body>
    <hr>
    <p><strong>Next Steps:</strong></p>
    <ol>
        <li>If all checks pass, <a href="index.php">access the Campus Portal</a></li>
        <li>If you see errors, import the database_schema.sql in phpMyAdmin</li>
        <li>If you need to create an account, <a href="register.php">register here</a></li>
    </ol>
</body>
</html>