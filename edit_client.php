<?php
// Check if ID is provided
if(!isset($_GET['id']) || empty($_GET['id'])){
    echo "<script>alert('Client ID is required'); location.replace('index.php?page=client_list');</script>";
    exit;
}

$id = $_GET['id'];

// Include the new_client.php file which handles both adding and editing
include 'new_client.php';
?>
