<?php
// This is a one-time use file to reset the admin password
// DELETE THIS FILE after you've successfully reset the password

require_once('db_connect.php');

$email = 'admin@admin.com';
$new_password = 'admin123';
$hashed_password = md5($new_password);

echo "<h2>Admin Password Reset Tool</h2>";

// Update the password for the admin user
$update = $conn->query("UPDATE users SET password = '$hashed_password' WHERE email = '$email'");

if($update) {
    echo "<p style='color:green'>✅ Password has been successfully reset for $email</p>";
    echo "<p>You can now log in with:</p>";
    echo "<ul>";
    echo "<li>Email: $email</li>";
    echo "<li>Password: $new_password</li>";
    echo "</ul>";
    echo "<p>Please <strong>delete this file</strong> after you've logged in successfully.</p>";
    echo "<p><a href='login.php'>Go to login page</a></p>";
} else {
    echo "<p style='color:red'>❌ Error resetting password: " . $conn->error . "</p>";
}
?>