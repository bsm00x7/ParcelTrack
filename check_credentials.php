<?php
// This file is temporary and should be deleted after diagnosis
require_once('db_connect.php');

// For security, we're only showing if users exist, not showing passwords
$email = 'admin@admin.com';
$password = 'admin123';
$md5_password = md5($password);

echo "<h2>Credential Checker (Delete this file after use)</h2>";
echo "<p>Checking for user with email: " . htmlspecialchars($email) . "</p>";
echo "<p>MD5 hash of password 'admin123': " . $md5_password . "</p>";

// Check if user exists with this email
$query = $conn->query("SELECT id, email, password FROM users WHERE email = '$email'");

if($query->num_rows > 0) {
    $user = $query->fetch_assoc();
    echo "<p style='color:green'>✅ User exists with this email</p>";
    
    // Check if the password matches
    if($user['password'] == $md5_password) {
        echo "<p style='color:green'>✅ Password hash matches</p>";
    } else {
        echo "<p style='color:red'>❌ Password hash doesn't match</p>";
        echo "<p>Database has password hash: " . $user['password'] . "</p>";
    }
} else {
    echo "<p style='color:red'>❌ No user found with email: " . htmlspecialchars($email) . "</p>";
}

// Check db connection
echo "<h3>Database connection test:</h3>";
if($conn->ping()) {
    echo "<p style='color:green'>✅ Database connection is working</p>";
} else {
    echo "<p style='color:red'>❌ Database connection issue: " . $conn->error . "</p>";
}
?>