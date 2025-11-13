<?php
// Database Setup Script for The FISHERMAN

echo "<h2>The FISHERMAN - Database Setup</h2>";

// Connect to MySQL without specifying database first
$host = "localhost";
$db_user = "root";
$db_pass = "";

$conn = new mysqli($host, $db_user, $db_pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<p style='color: green;'>✓ Connected to MySQL server</p>";

// Create database if it doesn't exist
$db_name = "fisherman_db";
$sql = "CREATE DATABASE IF NOT EXISTS $db_name";

if ($conn->query($sql) === TRUE) {
    echo "<p style='color: green;'>✓ Database '$db_name' created or already exists</p>";
} else {
    echo "<p style='color: red;'>✗ Error creating database: " . $conn->error . "</p>";
    exit();
}

// Select the database
$conn->select_db($db_name);

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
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
    echo "<p style='color: green;'>✓ Users table created</p>";
} else {
    echo "<p style='color: red;'>✗ Error creating users table: " . $conn->error . "</p>";
}

// Create publications table
$sql = "CREATE TABLE IF NOT EXISTS publications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    type ENUM('magazine', 'tabloid', 'newsletter', 'literary_piece') NOT NULL,
    publication_link VARCHAR(500) NOT NULL,
    cover_image VARCHAR(255),
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    submitted_by INT NOT NULL,
    approved_by INT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    approved_at TIMESTAMP NULL,
    featured BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (submitted_by) REFERENCES users(id),
    FOREIGN KEY (approved_by) REFERENCES users(id)
)";

if ($conn->query($sql) === TRUE) {
    echo "<p style='color: green;'>✓ Publications table created</p>";
} else {
    echo "<p style='color: red;'>✗ Error creating publications table: " . $conn->error . "</p>";
}

// Create indexes
$indexes = [
    "CREATE INDEX IF NOT EXISTS idx_publications_status ON publications(status)",
    "CREATE INDEX IF NOT EXISTS idx_publications_type ON publications(type)",
    "CREATE INDEX IF NOT EXISTS idx_publications_featured ON publications(featured)",
    "CREATE INDEX IF NOT EXISTS idx_users_role ON users(role)"
];

foreach ($indexes as $index_sql) {
    $conn->query($index_sql);
}

echo "<p style='color: green;'>✓ Database indexes created</p>";

// Check if admin user exists
$check_admin = "SELECT id FROM users WHERE username = 'admin'";
$result = $conn->query($check_admin);

if ($result->num_rows == 0) {
    // Insert default admin user
    $admin_password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'; // admin123
    $sql = "INSERT INTO users (username, email, password, full_name, role) VALUES 
            ('admin', 'admin@fisherman.batstate.edu.ph', '$admin_password', 'System Administrator', 'admin')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: green;'>✓ Default admin user created (username: admin, password: admin123)</p>";
    } else {
        echo "<p style='color: red;'>✗ Error creating admin user: " . $conn->error . "</p>";
    }
} else {
    echo "<p style='color: blue;'>ℹ Admin user already exists</p>";
}

// Check if sample publication exists
$check_pub = "SELECT id FROM publications WHERE title = 'Ang Lambat'";
$result = $conn->query($check_pub);

if ($result->num_rows == 0) {
    // Get admin user ID
    $admin_result = $conn->query("SELECT id FROM users WHERE username = 'admin'");
    $admin_row = $admin_result->fetch_assoc();
    $admin_id = $admin_row['id'];
    
    // Insert sample publication
    $sql = "INSERT INTO publications (title, description, type, publication_link, cover_image, status, submitted_by, approved_by, approved_at, featured) VALUES 
            ('Ang Lambat', 'The official magazine of The FISHERMAN student publication featuring latest news, literary works, and campus updates.', 'magazine', 'https://heyzine.com/flip-book/sample', 'ang-lambat.jpg', 'approved', $admin_id, $admin_id, NOW(), TRUE)";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: green;'>✓ Sample publication 'Ang Lambat' created</p>";
    } else {
        echo "<p style='color: red;'>✗ Error creating sample publication: " . $conn->error . "</p>";
    }
} else {
    echo "<p style='color: blue;'>ℹ Sample publication already exists</p>";
}

echo "<hr>";
echo "<h3 style='color: green;'>✓ Setup Complete!</h3>";
echo "<p><strong>Next Steps:</strong></p>";
echo "<ul>";
echo "<li><a href='test.php'>Test Database Connection</a></li>";
echo "<li><a href='index.php'>Go to The FISHERMAN Website</a></li>";
echo "<li><a href='login.php'>Login as Admin</a> (username: admin, password: admin123)</li>";
echo "</ul>";

$conn->close();
?>
