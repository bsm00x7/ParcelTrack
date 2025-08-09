<?php
include 'db_connect.php';
$sender = isset($_GET['sender']) ? $_GET['sender'] : '';

if(empty($sender)) {
    die("No client specified");
}

// Get client's transactions
$sender_name = $conn->real_escape_string($sender);
$qry = $conn->query("SELECT p.*, 
    CONCAT(b1.street, ', ', b1.city, ', ', b1.state, ', ', b1.zip_code, ', ', b1.country) as from_address,
    CONCAT(b2.street, ', ', b2.city, ', ', b2.state, ', ', b2.zip_code, ', ', b2.country) as to_address
    FROM parcels p 
    LEFT JOIN branches b1 ON b1.id = p.from_branch_id
    LEFT JOIN branches b2 ON b2.id = p.to_branch_id
    WHERE p.sender_name = '$sender_name' 
    ORDER BY p.date_created DESC");

$status_arr = array("Item Accepted","Collected","Shipped","In-Transit","Arrived At Destination","Out for Delivery","Ready to Pickup","Delivered","Picked-up","Unsuccessful Delivery");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Client Manifest - <?php echo ucwords($sender) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
        .print-footer {
            text-align: center;
            margin-top: 30px;
            font-size: 10px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Client Manifest</h2>
        <h3><?php echo ucwords($sender) ?></h3>
        <p>Date: <?php echo date('F d, Y') ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Reference Number</th>
                <th>Status</th>
                <th>Recipient</th>
                <th>From</th>
                <th>To</th>
                <th>Before Tax</th>
                <th>Tax (15%)</th>
                <th>After Tax</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $i = 1;
            $total_before_tax = 0;
            $total_tax = 0;
            $total_after_tax = 0;
            while($row = $qry->fetch_assoc()):
                $before_tax = $row['price'];
                $tax = $before_tax * 0.15;
                $after_tax = $before_tax - $tax;
                
                $total_before_tax += $before_tax;
                $total_tax += $tax;
                $total_after_tax += $after_tax;
            ?>
            <tr>
                <td><?php echo $i++ ?></td>
                <td><?php echo $row['reference_number'] ?></td>
                <td>
                    <?php 
                    if(isset($status_arr[$row['status']])){
                        echo $status_arr[$row['status']];
                    }
                    ?>
                </td>
                <td><?php echo ucwords($row['recipient_name']) ?></td>
                <td><?php echo $row['from_address'] ?></td>
                <td><?php echo $row['to_address'] ?></td>
                <td>$<?php echo number_format($before_tax, 2) ?></td>
                <td>$<?php echo number_format($tax, 2) ?></td>
                <td>$<?php echo number_format($after_tax, 2) ?></td>
                <td><?php echo date("M d, Y", strtotime($row['date_created'])) ?></td>
            </tr>
            <?php endwhile; ?>
            <tr>
                <td colspan="6" style="text-align: right;"><strong>Totals:</strong></td>
                <td><strong>$<?php echo number_format($total_before_tax, 2) ?></strong></td>
                <td><strong>$<?php echo number_format($total_tax, 2) ?></strong></td>
                <td><strong>$<?php echo number_format($total_after_tax, 2) ?></strong></td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <div class="print-footer">
        Printed on <?php echo date('F d, Y h:i A') ?>
    </div>

    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()">Print</button>
        <button onclick="window.close()">Close</button>
    </div>

    <script>
        // Automatically open print dialog when the page loads
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>