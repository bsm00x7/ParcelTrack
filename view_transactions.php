<?php 
include_once 'modules/clients/ClientController.php'; 
include 'db_connect.php';

$client_controller = new ClientController($conn);

// Get client info
$id = isset($_GET['id']) ? $_GET['id'] : '';
$client = $client_controller->getClientById($id);

if($client->num_rows <= 0) {
    echo "<div class='alert alert-danger'>Client not found</div>";
    exit;
}
$row = $client->fetch_assoc();
$name = ucwords($row['firstname'].' '.$row['lastname']);
$marker = $row['marker'];
$company = $row['company_name'];
$tax = $row['tax_number'];

// Get client statistics
$stats = $client_controller->getClientStats($id);
?>

<div class="col-lg-12">
    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">Transactions for <?php echo $name; ?></h3>
            <div class="block-options">
                <a href="./index.php?page=client_list" class="btn btn-sm btn-secondary mr-2">
                    <i class="fa fa-arrow-left"></i> Back to Clients
                </a>
                <button class="btn btn-sm btn-primary" onclick="printTransactionList()">
                    <i class="fa fa-print"></i> Print List
                </button>
                <button class="btn btn-sm btn-success" onclick="exportToCSV()">
                    <i class="fa fa-file-csv"></i> Export CSV
                </button>
            </div>
        </div>
        <div class="block-content">
            <div class="client-info mb-4">
                <div class="row">
                    <div class="col-md-6">
                        <div class="block block-rounded">
                            <div class="block-header block-header-default">
                                <h3 class="block-title">Client Information</h3>
                            </div>
                            <div class="block-content">
                                <dl class="row">
                                    <dt class="col-sm-4">Client Name:</dt>
                                    <dd class="col-sm-8"><?php echo $name; ?></dd>
                                    
                                    <dt class="col-sm-4">Marker:</dt>
                                    <dd class="col-sm-8"><?php echo $marker; ?></dd>
                                    
                                    <dt class="col-sm-4">Company:</dt>
                                    <dd class="col-sm-8"><?php echo $company; ?></dd>
                                    
                                    <dt class="col-sm-4">Tax Number:</dt>
                                    <dd class="col-sm-8"><?php echo $tax; ?></dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="block block-rounded">
                            <div class="block-header block-header-default">
                                <h3 class="block-title">Transaction Statistics</h3>
                            </div>
                            <div class="block-content">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="block block-rounded bg-light">
                                            <div class="block-content text-center">
                                                <h5>Total</h5>
                                                <h2><?php echo $stats['total']; ?></h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="block block-rounded bg-warning bg-opacity-25">
                                            <div class="block-content text-center">
                                                <h5>Pending</h5>
                                                <h2><?php echo $stats['pending']; ?></h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="block block-rounded bg-primary bg-opacity-25">
                                            <div class="block-content text-center">
                                                <h5>Processing</h5>
                                                <h2><?php echo $stats['processed']; ?></h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="block block-rounded bg-success bg-opacity-25">
                                            <div class="block-content text-center">
                                                <h5>Completed</h5>
                                                <h2><?php echo $stats['completed']; ?></h2>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="block block-rounded">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Transaction List</h3>
                </div>
                <div class="block-content">
                    <div class="transaction-filters mb-3">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Date From:</label>
                                    <input type="date" class="form-control form-control-sm" id="date_from">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Date To:</label>
                                    <input type="date" class="form-control form-control-sm" id="date_to">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Status:</label>
                                    <select class="form-control form-control-sm" id="status_filter">
                                        <option value="">All</option>
                                        <option value="0">Pending</option>
                                        <option value="1">Processed</option>
                                        <option value="2">Completed</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <button class="btn btn-primary btn-sm btn-block" id="filter_btn">Apply Filters</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-bordered" id="transaction-list">
                            <thead>
                                <tr>
                                    <th>Ref #</th>
                                    <th>Sender</th>
                                    <th>Recipient</th>
                                    <th>From State</th>
                                    <th>To State</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Date Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $transactions = $client_controller->getClientTransactions($id);
                                
                                while($trow = $transactions->fetch_assoc()):
                                    $type = $trow['is_home_delivery'] == 1 ? 'Home Delivery' : 'Relay Point';
                                    $status_badge = '';
                                    $status_text = '';
                                    
                                    switch($trow['status']) {
                                        case 0:
                                            $status_badge = 'badge-warning';
                                            $status_text = 'Pending';
                                            break;
                                        case 1:
                                            $status_badge = 'badge-primary';
                                            $status_text = 'Processed';
                                            break;
                                        case 2:
                                            $status_badge = 'badge-success';
                                            $status_text = 'Completed';
                                            break;
                                    }
                                ?>
                                <tr>
                                    <td><?php echo $trow['reference_number']; ?></td>
                                    <td><?php echo $trow['sender_name']; ?></td>
                                    <td><?php echo $trow['receiver_name']; ?></td>
                                    <td><?php echo $trow['sender_state']; ?></td>
                                    <td><?php echo $trow['receiver_state']; ?></td>
                                    <td><?php echo $type; ?></td>
                                    <td><span class="badge <?php echo $status_badge; ?>"><?php echo $status_text; ?></span></td>
                                    <td><?php echo date('M d, Y h:i A', strtotime($trow['date_created'])); ?></td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="./index.php?page=view_transaction&id=<?php echo $trow['id']; ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if($_SESSION['login_type'] == 1): ?>
                                            <a href="./index.php?page=edit_transaction&id=<?php echo $trow['id']; ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php endif; ?>
                                            <button type="button" class="btn btn-sm btn-default print_transaction" data-id="<?php echo $trow['id']; ?>">
                                                <i class="fas fa-print"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                                <?php if($transactions->num_rows <= 0): ?>
                                <tr>
                                    <td colspan="9" class="text-center">No transactions found</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    // Initialize DataTable
    var table = $('#transaction-list').DataTable({
        "responsive": true,
        "lengthChange": true,
        "autoWidth": false,
        "buttons": ["copy", "csv", "excel", "pdf", "print"],
        "pageLength": 25
    });
    
    // Filter button click event
    $('#filter_btn').click(function(){
        table.draw();
    });
    
    // Custom filtering function
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
        var dateFrom = $('#date_from').val();
        var dateTo = $('#date_to').val();
        var status = $('#status_filter').val();
        
        var date = new Date(data[7]); // Date is in column 7
        
        // Convert to comparable format
        if(dateFrom) {
            var fromDate = new Date(dateFrom);
            if(date < fromDate) return false;
        }
        
        if(dateTo) {
            var toDate = new Date(dateTo);
            if(date > toDate) return false;
        }
        
        if(status && !data[6].includes(status)) return false;
        
        return true;
    });
    
    // Print transaction
    $('.print_transaction').click(function(){
        var id = $(this).attr('data-id');
        var printWindow = window.open('modules/transactions/print_transaction.php?id=' + id, '_blank');
        printWindow.onload = function() {
            printWindow.print();
        };
    });
});

// Print function
function printTransactionList() {
    window.print();
}

// Export to CSV
function exportToCSV() {
    $('#transaction-list').DataTable().button('.buttons-csv').trigger();
}
</script>
