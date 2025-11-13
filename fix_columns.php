<?php
// Fix Column Names Script
echo "<h2>Fixing Database Column Names</h2>";

// Connect to database
$conn = new mysqli('localhost', 'root', '', 'fisherman_db');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<p style='color: green;'>✓ Connected to fisherman_db</p>";

// Check if users table exists
$sql = "SHOW TABLES LIKE 'users'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "<p style='color: red;'>✗ Users table does not exist. Creating it...</p>";
    
    // Create users table with correct structure
    $sql = "CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100) NOT NULL,
        role ENUM('staff', 'admin') DEFAULT 'staff',
        status ENUM('active', 'inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: green;'>✓ Users table created with full_name column</p>";
    } else {
        echo "<p style='color: red;'>✗ Error creating users table: " . $conn->error . "</p>";
    }
} else {
    echo "<p style='color: green;'>✓ Users table exists</p>";
    
    // Show all columns in users table
    echo "<h3>Current columns in users table:</h3>";
    $sql = "SHOW COLUMNS FROM users";
    $result = $conn->query($sql);
    
    echo "<table border='1' style='border-collapse: collapse; margin: 20px 0;'>";
    echo "<tr><th>Column Name</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td><strong>" . $row['Field'] . "</strong></td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Check if full_name column exists
    $sql = "SHOW COLUMNS FROM users LIKE 'full_name'";
    $result = $conn->query($sql);
    
    if ($result->num_rows == 0) {
        echo "<p style='color: red;'>✗ full_name column is missing</p>";
        
        // Check if name column exists (to rename)
        $sql = "SHOW COLUMNS FROM users LIKE 'name'";
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0) {
            echo "<p>ℹ Found 'name' column. Renaming to 'full_name'...</p>";
            $sql = "ALTER TABLE users CHANGE name full_name VARCHAR(100) NOT NULL";
            if ($conn->query($sql) === TRUE) {
                echo "<p style='color: green;'>✓ Column renamed from 'name' to 'full_name'</p>";
            } else {
                echo "<p style='color: red;'>✗ Error renaming column: " . $conn->error . "</p>";
            }
        } else {
            echo "<p>ℹ Adding full_name column...</p>";
            $sql = "ALTER TABLE users ADD COLUMN full_name VARCHAR(100) NOT NULL AFTER password";
            if ($conn->query($sql) === TRUE) {
                echo "<p style='color: green;'>✓ full_name column added</p>";
            } else {
                echo "<p style='color: red;'>✗ Error adding full_name column: " . $conn->error . "</p>";
            }
        }
    } else {
        echo "<p style='color: green;'>✓ full_name column exists</p>";
    }
    
    // Check for other required columns
    $required_columns = ['id', 'username', 'email', 'password', 'role', 'status'];
    foreach ($required_columns as $column) {
        $sql = "SHOW COLUMNS FROM users LIKE '$column'";
        $result = $conn->query($sql);
        
        if ($result->num_rows == 0) {
            echo "<p style='color: orange;'>⚠ $column column is missing</p>";
        } else {
            echo "<p style='color: green;'>✓ $column column exists</p>";
        }
    }
}

// Insert admin user if not exists
$admin_password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'; // admin123
$sql = "INSERT IGNORE INTO users (username, email, password, full_name, role) VALUES 
        ('admin', 'admin@fisherman.batstate.edu.ph', '$admin_password', 'System Administrator', 'admin')";

if ($conn->query($sql) === TRUE) {
    echo "<p style='color: green;'>✓ Admin user created</p>";
} else {
    echo "<p style='color: blue;'>ℹ Admin user already exists</p>";
}

echo "<hr>";
echo "<h3 style='color: green;'>✓ Database Fix Complete!</h3>";
echo "<p><strong>Next Steps:</strong></p>";
echo "<ul>";
echo "<li><a href='register.php'>Try Registration Again</a></li>";
echo "<li><a href='login.php'>Test Login (admin/admin123)</a></li>";
echo "<li><a href='index.php'>Go to Homepage</a></li>";
echo "</ul>";

$conn->close();
?>
