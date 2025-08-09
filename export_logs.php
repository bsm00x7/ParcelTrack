<?php
include 'db_connect.php';

// Get parameters from the URL
$log_type = isset($_GET['log_type']) ? $_GET['log_type'] : 'all';
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : date('Y-m-d', strtotime('-7 days'));
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : date('Y-m-d');

// Build SQL condition based on parameters
$conditions = "";
if($log_type != 'all'){
    $conditions .= " AND log_type='$log_type' ";
}

if(!empty($date_from) && !empty($date_to)){
    $conditions .= " AND DATE(log_timestamp) BETWEEN '$date_from' AND '$date_to' ";
}

// Query to get logs
$logs = $conn->query("SELECT l.*, CONCAT(u.firstname, ' ', u.lastname) as name FROM logs l LEFT JOIN users u ON l.user_id = u.id WHERE 1=1 $conditions ORDER BY l.log_timestamp DESC");

// Set headers to force download as CSV
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="system_logs_' . date('Y-m-d') . '.csv"');

// Open output stream
$output = fopen('php://output', 'w');

// Add CSV headers
fputcsv($output, array('ID', 'Timestamp', 'Log Type', 'User', 'Action', 'Details'));

// Add log data
if($logs->num_rows > 0){
    while($row = $logs->fetch_assoc()){
        fputcsv($output, array(
            $row['id'],
            date("Y-m-d H:i:s", strtotime($row['log_timestamp'])),
            ucfirst($row['log_type']),
            $row['name'],
            $row['log_action'],
            $row['log_details']
        ));
    }
}

fclose($output);
exit;
?>