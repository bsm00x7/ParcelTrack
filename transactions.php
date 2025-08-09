<?php include 'db_connect.php'; ?>
<style>
    #filter-section h4 {
        color: #6c757d;
        border-bottom: 2px solid #dee2e6;
        padding-bottom: 0.5rem;
        margin-bottom: 1.5rem;
    }
</style>

<div class="col-lg-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">Show All Transactions</h3>
        </div>
        <div class="card-body">
            <!-- Filter Section -->
            <div id="filter-section">
                <h4 class="mb-3">Filter Transactions</h4>
                <div class="row mb-3">
                    <div class="col-md-2">
                        <input type="text" class="form-control filter-input" id="filter-id" placeholder="ID">
                    </div>
                    <div class="col-md-2">
                        <select class="form-control filter-input" id="filter-status">
                            <option value="">All Status</option>
                            <?php foreach($status_arr as $key => $status): ?>
                            <option value="<?php echo $key ?>"><?php echo $status ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" class="form-control filter-input" id="filter-start-date">
                    </div>
                    <div class="col-md-2">
                        <input type="date" class="form-control filter-input" id="filter-end-date">
                    </div>
                    <div class="col-md-2">
                        <select class="form-control filter-input" id="filter-branch">
                            <option value="">All Agencies</option>
                            <?php 
                            $branches = $conn->query("SELECT * FROM branches ORDER BY branch_code");
                            while($row = $branches->fetch_assoc()):
                            ?>
                            <option value="<?php echo $row['id'] ?>"><?php echo $row['branch_code'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="text" class="form-control filter-input" id="filter-receiver" placeholder="Receiver">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-2">
                        <input type="text" class="form-control filter-input" id="filter-number" placeholder="Reference Number">
                    </div>
                    <div class="col-md-2">
                        <input type="text" class="form-control filter-input" id="filter-city" placeholder="City">
                    </div>
                    <div class="col-md-2">
                        <input type="text" class="form-control filter-input" id="filter-client" placeholder="Client">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-primary" id="apply-filters">Apply Filters</button>
                    </div>
                </div>
            </div>
            <!-- Table -->
            <table class="table table-bordered table-hover" id="transaction-list">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Reference Number</th>
                        <th>Delivery Type</th>
                        <th>Date Created</th>
                        <th>Start Point</th>
                        <th>Destination</th>
                        <th>Receiver</th>
                        <th>Status</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $status_arr = array("Item Accepted by Courier","Collected","Shipped","In-Transit","Arrived At Destination","Out for Delivery","Ready to Pickup","Delivered","Picked-up","Unsuccessful Delivery Attempt");
                    
                    $sql = "SELECT p.*, b.branch_code as start_point, b2.branch_code as destination 
                           FROM parcels p 
                           LEFT JOIN branches b ON b.id = CAST(NULLIF(p.from_branch_id, '') AS SIGNED)
                           LEFT JOIN branches b2 ON b2.id = CAST(NULLIF(p.to_branch_id, '') AS SIGNED)
                           ORDER BY p.date_created DESC";
                    
                    $query = $conn->query($sql);
                    if($query === false) {
                        echo "Error in query: " . $conn->error;
                    } else {
                        while($row = $query->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?php echo $row['id'] ?></td>
                        <td><?php echo $row['reference_number'] ?></td>
                        <td><?php echo $row['type'] == 1 ? "Pickup" : "Deliver" ?></td>
                        <td><?php echo date("Y-m-d H:i", strtotime($row['date_created'])) ?></td>
                        <td><?php echo $row['start_point'] ?></td>
                        <td><?php echo $row['destination'] ?></td>
                        <td><?php echo $row['recipient_name'] ?></td>
                        <td>
                            <?php 
                            if(isset($status_arr[$row['status']])):
                                $status = $status_arr[$row['status']];
                                $status_badge = $row['status'] == 7 ? "success" : 
                                             ($row['status'] == 9 ? "danger" : 
                                             ($row['status'] == 3 ? "info" : "primary"));
                            ?>
                            <span class="badge badge-<?php echo $status_badge ?>"><?php echo $status ?></span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo number_format($row['price'], 2) ?></td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="./index.php?page=view_parcel&id=<?php echo $row['id'] ?>" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <?php if($_SESSION['login_type'] == 1): ?>
                                <a href="./index.php?page=edit_parcel&id=<?php echo $row['id'] ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-danger delete_parcel" data-id="<?php echo $row['id'] ?>">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <?php endif; ?>
                                <a href="javascript:void(0)" onclick="downloadTransaction(<?php echo $row['id'] ?>)" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-download"></i>
                                </a>
                                <a href="javascript:void(0)" onclick="printTransaction(<?php echo $row['id'] ?>)" class="btn btn-sm btn-default">
                                    <i class="fas fa-print"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php 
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
    var table = $('#transaction-list').DataTable({
        "responsive": false, // Change to false to prevent responsive behavior
        "lengthChange": true,
        "autoWidth": false,
        "scrollX": true, // Enable horizontal scrolling if needed
        "buttons": [
            {
                extend: 'copy',
                text: '<i class="fas fa-copy"></i> Copy'
            },
            {
                extend: 'csv',
                text: '<i class="fas fa-file-csv"></i> CSV'
            },
            {
                extend: 'excel',
                text: '<i class="fas fa-file-excel"></i> Excel'
            },
            {
                extend: 'pdf',
                text: '<i class="fas fa-file-pdf"></i> PDF'
            },
            {
                extend: 'print',
                text: '<i class="fas fa-print"></i> Print'
            }
        ],
        initComplete: function () {
            // Custom filtering function
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                var id = $('#filter-id').val();
                var status = $('#filter-status').val();
                var startDate = $('#filter-start-date').val();
                var endDate = $('#filter-end-date').val();
                var branch = $('#filter-branch').val();
                var receiver = $('#filter-receiver').val().toLowerCase();
                var number = $('#filter-number').val().toLowerCase();
                var city = $('#filter-city').val().toLowerCase();
                var client = $('#filter-client').val().toLowerCase();

                // Check ID
                if (id && data[0] !== id) return false;

                // Check Status
                if (status && !data[7].includes('value="' + status + '"')) return false;

                // Check Date Range
                if (startDate || endDate) {
                    var date = new Date(data[3]);
                    if (startDate && date < new Date(startDate)) return false;
                    if (endDate && date > new Date(endDate)) return false;
                }

                // Check Branch (both start point and destination)
                if (branch && !data[4].includes(branch) && !data[5].includes(branch)) return false;

                // Check Receiver
                if (receiver && !data[6].toLowerCase().includes(receiver)) return false;

                // Check Reference Number
                if (number && !data[1].toLowerCase().includes(number)) return false;

                // Check City (in both start point and destination)
                if (city && !data[4].toLowerCase().includes(city) && !data[5].toLowerCase().includes(city)) return false;

                // Check Client Name (sender name would be in the details not visible in the table)
                if (client && !data[6].toLowerCase().includes(client)) return false;

                return true;
            });
        }
    }).buttons().container().appendTo('#transaction-list_wrapper .col-md-6:eq(0)');

    // Add click handler for Apply Filters button
    $('#apply-filters').click(function() {
        table.draw();
    });

    $('.delete_parcel').click(function(){
        _conf("Are you sure to delete this parcel?","delete_parcel",[$(this).attr('data-id')])
    })
});

function delete_parcel($id){
    start_load()
    $.ajax({
        url:'ajax.php?action=delete_parcel',
        method:'POST',
        data:{id:$id},
        success:function(resp){
            if(resp==1){
                alert_toast("Data successfully deleted",'success')
                setTimeout(function(){
                    location.reload()
                },1500)
            }
        }
    })
}

function downloadTransaction(id) {
    window.location.href = 'print_pdets.php?id=' + id + '&download=1';
}

function printTransaction(id) {
    var printWindow = window.open('print_pdets.php?id=' + id, '_blank');
    printWindow.onload = function() {
        printWindow.print();
    };
}
</script>