<?php
// install.php - Database setup script for komucollege-fieldmanagment

$host = "localhost";
$user = "root";
$password = "";
$database = "komucollege-fieldmanagment";

echo "<!DOCTYPE html>
<html>
<head>
    <title>Database Installation - Komu College</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #333; border-bottom: 2px solid #667eea; padding-bottom: 10px; }
        .success { color: #28a745; padding: 10px; background: #d4edda; border-radius: 5px; margin: 5px 0; }
        .error { color: #dc3545; padding: 10px; background: #f8d7da; border-radius: 5px; margin: 5px 0; }
        .info { color: #17a2b8; padding: 10px; background: #d1ecf1; border-radius: 5px; margin: 5px 0; }
        .btn { display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; margin-top: 10px; }
        .btn:hover { background: #5a6fd6; }
        .credentials { background: #fff3cd; padding: 15px; border-radius: 5px; border-left: 4px solid #ffc107; margin: 20px 0; }
    </style>
</head>
<body>
    <div class='container'>
        <h2>🔧 Database Installation</h2>";

// Create connection without database
$conn = mysqli_connect($host, $user, $password);

if (!$conn) {
    die("<div class='error'>❌ Connection failed: " . mysqli_connect_error() . "</div></div></body></html>");
}

echo "<div class='success'>✅ Connected to MySQL server.</div>";

// Check if database exists
$db_check = mysqli_select_db($conn, $database);
if ($db_check) {
    echo "<div class='info'>ℹ️ Database '$database' already exists.</div>";
} else {
    // Create database
    if (mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `$database`")) {
        echo "<div class='success'>✅ Database '$database' created successfully.</div>";
    } else {
        echo "<div class='error'>❌ Error creating database: " . mysqli_error($conn) . "</div>";
    }
    mysqli_select_db($conn, $database);
}

// Execute SQL file
echo "<br><h3>📋 Creating tables and inserting data...</h3>";

$sql_file = file_get_contents('db.sql');
if ($sql_file === false) {
    echo "<div class='error'>❌ Could not read db.sql file. Make sure it exists in the same directory.</div>";
} else {
    // Split by semicolon
    $queries = explode(';', $sql_file);
    $success_count = 0;
    $error_count = 0;
    
    foreach ($queries as $query) {
        $query = trim($query);
        if (!empty($query)) {
            if (mysqli_multi_query($conn, $query)) {
                do {
                    // Store results if any
                    if ($result = mysqli_store_result($conn)) {
                        mysqli_free_result($result);
                    }
                } while (mysqli_more_results($conn) && mysqli_next_result($conn));
                $success_count++;
            } else {
                $error_count++;
                // Only show first few errors
                if ($error_count <= 3) {
                    echo "<div class='error'>⚠️ Query error: " . mysqli_error($conn) . "</div>";
                }
            }
        }
    }
    
    echo "<div class='success'>✅ Executed $success_count queries successfully.</div>";
    if ($error_count > 0) {
        echo "<div class='info'>ℹ️ $error_count queries had errors (may be normal if tables already exist).</div>";
    }
}

// Verify tables
echo "<br><h3>📊 Verifying tables...</h3>";
$tables = ['users', 'students', 'attendance', 'daily_logs', 'placement_sites', 'lecturer_students'];
$missing = [];

foreach ($tables as $table) {
    $result = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if (mysqli_num_rows($result) > 0) {
        // Get row count
        $count_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM $table");
        $count = mysqli_fetch_assoc($count_result)['count'];
        echo "<div class='success'>✅ Table '$table' exists ($count records).</div>";
    } else {
        echo "<div class='error'>❌ Table '$table' is missing.</div>";
        $missing[] = $table;
    }
}

mysqli_close($conn);

if (empty($missing)) {
    echo "<br><div class='success' style='font-size: 18px;'>🎉 <strong>Installation completed successfully!</strong></div>";
} else {
    echo "<br><div class='error'>⚠️ Some tables are missing. Please check the errors above.</div>";
}

echo "
    <div class='credentials'>
        <h4>🔑 Login Credentials</h4>
        <p><strong>Admin:</strong> admin@komu.ac.tz / admin123</p>
        <p><strong>Lecturer:</strong> john.mwangi@komu.ac.tz / lecturer123</p>
        <p><strong>Student:</strong> alice.mwamba@student.komu.ac.tz / student123</p>
    </div>
    
    <div style='display: flex; gap: 10px; flex-wrap: wrap;'>
        <a href='index.php' class='btn'>📋 View Students</a>
        <a href='login.php' class='btn' style='background: #28a745;'>🔑 Login</a>
        <a href='home.php' class='btn' style='background: #17a2b8;'>🏠 Home</a>
    </div>
";

echo "</div></body></html>";
?>