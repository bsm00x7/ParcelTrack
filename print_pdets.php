<?php
include 'db_connect.php';

// Handle both single id and multiple ids
$id = isset($_GET['id']) ? $_GET['id'] : '';
$ids = isset($_GET['ids']) ? $_GET['ids'] : $id;

// Handle download request
$download = isset($_GET['download']) && $_GET['download'] == '1';
if ($download) {
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="parcel_' . $ids . '.pdf"');
}

$parcels = $conn->query("SELECT * FROM parcels where id in ($ids) ");
$branch = array();
$branches = $conn->query("SELECT *,concat(street,', ',city,', ',state,', ',zip_code,', ',country) as address FROM branches where id in (SELECT from_branch_id FROM parcels where id in ($ids) ) or id in (SELECT to_branch_id FROM parcels where id in ($ids) ) ");
while($row = $branches->fetch_assoc()):
    $branch[$row['id']] = $row['address'];
endwhile;

// Status mapping
$status_arr = array(
    "0" => "Item Accepted",
    "1" => "Collected",
    "2" => "Shipped",
    "3" => "In-Transit",
    "4" => "Arrived At Destination",
    "5" => "Out for Delivery",
    "6" => "Ready to Pickup",
    "7" => "Delivered",
    "8" => "Picked-up",
    "9" => "Unsuccessful Delivery"
);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Flash Express - Parcel Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #4361ee;
            padding-bottom: 10px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #4361ee;
        }
        .tracking-number {
            font-size: 18px;
            margin: 15px 0;
            color: #4361ee;
        }
        .section {
            margin-bottom: 25px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .section-title {
            font-weight: bold;
            color: #4361ee;
            margin-bottom: 10px;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            background: #4361ee;
            color: white;
            font-size: 14px;
        }
        .details-row {
            display: flex;
            margin-bottom: 8px;
        }
        .details-label {
            font-weight: bold;
            width: 150px;
        }
        .qr-code {
            position: absolute;
            top: 20px;
            right: 20px;
        }
        @media print {
            body {
                padding: 0;
                margin: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php while($row = $parcels->fetch_assoc()): ?>
            <div class="header">
                <div class="logo">Flash Express</div>
                <div class="tracking-number">
                    Tracking Number: <strong><?php echo $row['reference_number'] ?></strong>
                </div>
                <?php 
                    $qr_data = array(
                        'tracking' => $row['reference_number'],
                        'sender' => $row['sender_name'],
                        'recipient' => $row['recipient_name'],
                        'status' => isset($status_arr[$row['status']]) ? $status_arr[$row['status']] : 'Unknown'
                    );
                ?>
                <img class="qr-code" src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=<?php echo urlencode(json_encode($qr_data)); ?>" width="100" height="100">
            </div>

            <div class="info-grid">
                <div class="section">
                    <div class="section-title">Sender Information</div>
                    <div class="details-row">
                        <div class="details-label">Name:</div>
                        <div><?php echo ucwords($row['sender_name']) ?></div>
                    </div>
                    <div class="details-row">
                        <div class="details-label">Address:</div>
                        <div><?php echo ucwords($row['sender_address']) ?></div>
                    </div>
                    <div class="details-row">
                        <div class="details-label">Contact:</div>
                        <div><?php echo $row['sender_contact'] ?></div>
                    </div>
                </div>

                <div class="section">
                    <div class="section-title">Recipient Information</div>
                    <div class="details-row">
                        <div class="details-label">Name:</div>
                        <div><?php echo ucwords($row['recipient_name']) ?></div>
                    </div>
                    <div class="details-row">
                        <div class="details-label">Address:</div>
                        <div><?php echo ucwords($row['recipient_address']) ?></div>
                    </div>
                    <div class="details-row">
                        <div class="details-label">Contact:</div>
                        <div><?php echo $row['recipient_contact'] ?></div>
                    </div>
                </div>
            </div>

            <div class="section">
                <div class="section-title">Parcel Details</div>
                <div class="info-grid">
                    <div>
                        <div class="details-row">
                            <div class="details-label">Weight:</div>
                            <div><?php echo $row['weight'] ?></div>
                        </div>
                        <div class="details-row">
                            <div class="details-label">Dimensions:</div>
                            <div><?php echo $row['height'] ?> × <?php echo $row['width'] ?> × <?php echo $row['length'] ?></div>
                        </div>
                        <div class="details-row">
                            <div class="details-label">Price:</div>
                            <div><?php echo number_format($row['price'], 2) ?></div>
                        </div>
                    </div>
                    <div>
                        <div class="details-row">
                            <div class="details-label">Type:</div>
                            <div><?php echo $row['type'] == 1 ? "Deliver to Recipient" : "Pickup" ?></div>
                        </div>
                        <div class="details-row">
                            <div class="details-label">Status:</div>
                            <div class="status-badge">
                                <?php echo isset($status_arr[$row['status']]) ? $status_arr[$row['status']] : 'Unknown' ?>
                            </div>
                        </div>
                        <div class="details-row">
                            <div class="details-label">Date Created:</div>
                            <div><?php echo date("M d, Y h:i A", strtotime($row['date_created'])) ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section">
                <div class="section-title">Branch Information</div>
                <div class="details-row">
                    <div class="details-label">Accepted at:</div>
                    <div><?php echo ucwords($branch[$row['from_branch_id']]) ?></div>
                </div>
                <?php if($row['type'] == 2): ?>
                <div class="details-row">
                    <div class="details-label">Pickup Branch:</div>
                    <div><?php echo ucwords($branch[$row['to_branch_id']]) ?></div>
                </div>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>

        <div class="no-print" style="text-align: center; margin-top: 20px;">
            <button onclick="window.print()" style="padding: 10px 20px; background: #4361ee; color: white; border: none; border-radius: 5px; cursor: pointer;">
                <i class="fa fa-print"></i> Imprimer
            </button>
        </div>
    </div>
    <script>
        window.onload = function() {
            if (window.opener && window.opener !== window) {
                setTimeout(function() {
                    window.print();
                }, 1000);
            }
        }
    </script>
</body>
</html>

