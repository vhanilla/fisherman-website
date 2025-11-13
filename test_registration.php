<?php
require_once 'config.php';
require_once 'functions.php';

echo "<h2>Testing Registration with Updated Database</h2>";

// Test registration
$username = 'testuser';
$email = 'test@example.com';
$password = 'test123';
$name = 'Test User';

echo "<h3>Attempting Registration...</h3>";
echo "<p><strong>Username:</strong> $username</p>";
echo "<p><strong>Email:</strong> $email</p>";
echo "<p><strong>Name:</strong> $name</p>";

$result = register_user($username, $email, $password, $name);

if ($result['success']) {
    echo "<p style='color: green;'>✓ Registration successful! User ID: " . $result['user_id'] . "</p>";
    
    // Test login
    echo "<h3>Testing Login...</h3>";
    $login_result = login_user($username, $password);
    
    if ($login_result['success']) {
        echo "<p style='color: green;'>✓ Login successful!</p>";
        echo "<p><strong>Session Data:</strong></p>";
        echo "<ul>";
        echo "<li>User ID: " . $_SESSION['user_id'] . "</li>";
        echo "<li>Username: " . $_SESSION['username'] . "</li>";
        echo "<li>Name: " . $_SESSION['name'] . "</li>";
        echo "<li>Role: " . $_SESSION['user_role'] . "</li>";
        echo "</ul>";
    } else {
        echo "<p style='color: red;'>✗ Login failed: " . $login_result['message'] . "</p>";
    }
    
    // Test publication submission
    echo "<h3>Testing Publication Submission...</h3>";
    $pub_result = submit_publication(
        'Test Publication',
        'This is a test publication description',
        'magazine',
        'https://example.com/test-link',
        'test-cover.jpg',
        $result['user_id']
    );
    
    if ($pub_result['success']) {
        echo "<p style='color: green;'>✓ Publication submitted! Publication ID: " . $pub_result['publication_id'] . "</p>";
    } else {
        echo "<p style='color: red;'>✗ Publication submission failed: " . $pub_result['message'] . "</p>";
    }
    
} else {
    echo "<p style='color: red;'>✗ Registration failed: " . $result['message'] . "</p>";
}

echo "<hr>";
echo "<h3>Next Steps:</h3>";
echo "<ul>";
echo "<li><a href='register.php'>Try Manual Registration</a></li>";
echo "<li><a href='login.php'>Try Manual Login</a></li>";
echo "<li><a href='dashboard.php'>Test Dashboard</a></li>";
echo "<li><a href='index.php'>Go to Homepage</a></li>";
echo "</ul>";

// Clean up session
session_destroy();
?>
