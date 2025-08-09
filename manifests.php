<?php 
include 'db_connect.php';

// Increase group_concat_max_len if needed
$conn->query("SET SESSION group_concat_max_len = 1000000");
?>

<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title">Client Manifests</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered" id="manifest-list">
                <thead>
                    <tr>
                        <th class="text-center">#</th>
                        <th>Client Name</th>
                        <th>Transactions</th>
                        <th>Total Parcels</th>
                        <th class="text-right">Before Tax</th>
                        <th class="text-right">Tax (15%)</th>
                        <th class="text-right">After Tax</th>
                        <th>Latest Transaction</th>
                        <th>Print</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    // First get all unique sender names
                    $senders = $conn->query("SELECT DISTINCT sender_name FROM parcels WHERE sender_name IS NOT NULL ORDER BY sender_name");
                    if ($senders === false) {
                        echo "Error: " . $conn->error;
                    } else {
                        while($sender = $senders->fetch_assoc()):
                            // For each sender, get their details and reference numbers
                            $sender_name = $conn->real_escape_string($sender['sender_name']);
                            $qry = $conn->query("SELECT 
                                COUNT(*) as total_parcels,
                                SUM(price) as total_amount,
                                MAX(date_created) as latest_transaction,
                                GROUP_CONCAT(reference_number) as ref_numbers
                                FROM (
                                    SELECT *
                                    FROM parcels 
                                    WHERE sender_name = '$sender_name'
                                    ORDER BY date_created DESC
                                ) as sorted_parcels
                                GROUP BY sender_name");

                            if ($qry === false) {
                                echo "Error: " . $conn->error;
                                continue;
                            }

                            $row = $qry->fetch_assoc();
                            if ($row) {
                                // Split references into array and take first 5
                                $refs = $row['ref_numbers'] ? explode(',', $row['ref_numbers']) : array();
                                $display_refs = array_slice($refs, 0, 5);
                                $remaining = count($refs) - 5;
                                
                                // Calculate tax amounts - now subtracting tax from before_tax
                                $before_tax = $row['total_amount'];
                                $tax_amount = $before_tax * 0.15;
                                $after_tax = $before_tax - $tax_amount;
                            ?>
                            <tr>
                                <td class="text-center"><?php echo $i++; ?></td>
                                <td><?php echo ucwords($sender_name) ?></td>
                                <td>
                                    <?php 
                                    if (!empty($display_refs)) {
                                        echo implode('<br>', $display_refs);
                                        if ($remaining > 0) {
                                            echo "<br><small class='text-muted'>+$remaining more...</small>";
                                        }
                                    }
                                    ?>
                                </td>
                                <td class="text-right"><?php echo number_format($row['total_parcels']) ?></td>
                                <td class="text-right">$<?php echo number_format($before_tax, 2) ?></td>
                                <td class="text-right">$<?php echo number_format($tax_amount, 2) ?></td>
                                <td class="text-right">$<?php echo number_format($after_tax, 2) ?></td>
                                <td><?php echo date("M d, Y h:i A", strtotime($row['latest_transaction'])) ?></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-primary btn-sm btn-flat print_manifest" data-sender="<?php echo $sender_name ?>">
                                        <i class="fas fa-print"></i> Print
                                    </button>
                                </td>
                            </tr>
                            <?php 
                            }
                        endwhile;
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    $('#manifest-list').DataTable({
        "order": [[ 7, "desc" ]], // Sort by Latest Transaction by default (column index updated)
        "pageLength": 25 // Show more entries per page
    });

    $('.print_manifest').click(function(){
        var sender = $(this).attr('data-sender');
        window.open('print_manifest.php?sender=' + encodeURIComponent(sender), '_blank');
    });
});
</script>