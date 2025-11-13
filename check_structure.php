<?php
// Check Exact Database Structure
echo "<h2>Checking Exact Database Structure</h2>";

// Connect to database
$conn = new mysqli('localhost', 'root', '', 'fisherman_db');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<p style='color: green;'>✓ Connected to fisherman_db</p>";

// Show all tables
echo "<h3>All Tables in Database:</h3>";
$sql = "SHOW TABLES";
$result = $conn->query($sql);

echo "<table border='1' style='border-collapse: collapse; margin: 20px 0;'>";
echo "<tr><th>Table Name</th></tr>";

while ($row = $result->fetch_assoc()) {
    $table_name = array_values($row)[0];
    echo "<tr><td><strong>" . $table_name . "</strong></td></tr>";
    
    // Show columns for each table
    echo "<tr><td>";
    echo "<h4>Columns in '$table_name':</h4>";
    
    $col_sql = "SHOW COLUMNS FROM `$table_name`";
    $col_result = $conn->query($col_sql);
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>Column</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    
    while ($col_row = $col_result->fetch_assoc()) {
        echo "<tr>";
        echo "<td><strong>" . $col_row['Field'] . "</strong></td>";
        echo "<td>" . $col_row['Type'] . "</td>";
        echo "<td>" . $col_row['Null'] . "</td>";
        echo "<td>" . $col_row['Key'] . "</td>";
        echo "<td>" . $col_row['Default'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "</td></tr>";
}
echo "</table>";

// Show existing data in users table
echo "<h3>Existing Data in Users Table:</h3>";
$sql = "SELECT * FROM users LIMIT 5";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1' style='border-collapse: collapse; margin: 20px 0;'>";
    
    // Show column headers
    $first_row = $result->fetch_assoc();
    echo "<tr>";
    foreach ($first_row as $key => $value) {
        echo "<th><strong>" . $key . "</strong></th>";
    }
    echo "</tr>";
    
    // Show first row
    echo "<tr>";
    foreach ($first_row as $key => $value) {
        echo "<td>" . $value . "</td>";
    }
    echo "</tr>";
    
    // Show remaining rows
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        foreach ($row as $key => $value) {
            echo "<td>" . $value . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: orange;'>ℹ No data found in users table</p>";
}

echo "<hr>";
echo "<h3>Registration Function Requirements:</h3>";
echo "<p>The register_user() function in functions.php expects these columns:</p>";
echo "<ul>";
echo "<li>username</li>";
echo "<li>email</li>";
echo "<li>password</li>";
echo "<li>full_name</li>";
echo "<li>role</li>";
echo "</ul>";

echo "<p><strong>Next Steps:</strong></p>";
echo "<ul>";
echo "<li>Compare your table structure with the requirements</li>";
echo "<li>I will update functions.php to match your actual columns</li>";
echo "</ul>";

$conn->close();
?>
