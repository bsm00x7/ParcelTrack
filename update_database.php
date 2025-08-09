<?php
require_once('db_connect.php');

function columnExists($conn, $table, $column) {
    $result = $conn->query("SHOW COLUMNS FROM `$table` LIKE '$column'");
    return $result && $result->num_rows > 0;
}

$alterQueries = [
    ["sender_city", "ALTER TABLE parcels ADD COLUMN sender_city VARCHAR(100) AFTER sender_address"],
    ["sender_state", "ALTER TABLE parcels ADD COLUMN sender_state VARCHAR(100) AFTER sender_city"],
    ["recipient_city", "ALTER TABLE parcels ADD COLUMN recipient_city VARCHAR(100) AFTER recipient_address"],
    ["recipient_state", "ALTER TABLE parcels ADD COLUMN recipient_state VARCHAR(100) AFTER recipient_city"],
    ["parcel_type", "ALTER TABLE parcels ADD COLUMN parcel_type VARCHAR(50) AFTER type"],
    ["priority", "ALTER TABLE parcels ADD COLUMN priority VARCHAR(20)"],
    ["special_instructions", "ALTER TABLE parcels ADD COLUMN special_instructions TEXT"]
];

echo "<h2>Database Update Process</h2>";

$success = true;
foreach ($alterQueries as $queryInfo) {
    $column = $queryInfo[0];
    $query = $queryInfo[1];
    
    if (!columnExists($conn, 'parcels', $column)) {
        if ($conn->query($query)) {
            echo "<p style='color:green'>✅ Success: Added column $column</p>";
        } else {
            echo "<p style='color:red'>❌ Error adding $column: " . $conn->error . "</p>";
            $success = false;
        }
    } else {
        echo "<p style='color:blue'>ℹ️ Column $column already exists - skipping</p>";
    }
}

if ($success) {
    echo "<p style='color:green'><strong>All database updates completed successfully!</strong></p>";
    echo "<p>You can now delete this file.</p>";
} else {
    echo "<p style='color:red'><strong>Some updates failed. Please check the errors above.</strong></p>";
}

// Clean up
$conn->close();
?>