<?php
// Check Database Structure
echo "<h2>Checking Database Structure</h2>";

// Connect to database
$conn = new mysqli('localhost', 'root', '', 'fisherman_db');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<p style='color: green;'>✓ Connected to fisherman_db</p>";

// Check if users table exists
$sql = "SHOW TABLES LIKE 'users'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<p style='color: green;'>✓ Users table exists</p>";
    
    // Show users table structure
    echo "<h3>Users Table Structure:</h3>";
    echo "<table border='1' style='border-collapse: collapse; margin: 20px 0;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    
    $sql = "DESCRIBE users";
    $result = $conn->query($sql);
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Check if full_name column exists
    $sql = "SHOW COLUMNS FROM users LIKE 'full_name'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        echo "<p style='color: green;'>✓ full_name column exists</p>";
    } else {
        echo "<p style='color: red;'>✗ full_name column is missing</p>";
        echo "<p>Adding full_name column...</p>";
        
        $sql = "ALTER TABLE users ADD COLUMN full_name VARCHAR(100) NOT NULL AFTER password";
        if ($conn->query($sql) === TRUE) {
            echo "<p style='color: green;'>✓ full_name column added successfully</p>";
        } else {
            echo "<p style='color: red;'>✗ Error adding full_name column: " . $conn->error . "</p>";
        }
    }
    
} else {
    echo "<p style='color: red;'>✗ Users table does not exist</p>";
}

// Check if publications table exists
$sql = "SHOW TABLES LIKE 'publications'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<p style='color: green;'>✓ Publications table exists</p>";
} else {
    echo "<p style='color: red;'>✗ Publications table does not exist</p>";
}

// Show existing users
echo "<h3>Existing Users:</h3>";
$sql = "SELECT id, username, email, full_name, role FROM users";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1' style='border-collapse: collapse; margin: 20px 0;'>";
    echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Full Name</th><th>Role</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['username'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>" . ($row['name'] ?? 'NULL') . "</td>";
        echo "<td>" . $row['role'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: orange;'>ℹ No users found in database</p>";
}

echo "<hr>";
echo "<h3>Next Steps:</h3>";
echo "<ul>";
echo "<li><a href='register.php'>Try Registration Again</a></li>";
echo "<li><a href='login.php'>Test Login</a></li>";
echo "<li><a href='index.php'>Go to Homepage</a></li>";
echo "</ul>";

$conn->close();
?>
