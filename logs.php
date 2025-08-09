<?php include 'db_connect.php' ?>

<div class="container-fluid">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-header">
				<large class="card-title">
					<b>System Logs</b>
				</large>
				<div class="card-tools">
					<button class="btn btn-success btn-sm" id="export_logs"><i class="fa fa-file-excel"></i> Export</button>
				</div>
			</div>
			<div class="card-body">
				<div class="row">
					<div class="col-md-4">
						<div class="form-group">
							<label for="log_type">Filter by Log Type</label>
							<select name="log_type" id="log_type" class="form-control custom-select">
								<option value="all" selected>All Logs</option>
								<option value="login">Login Activity</option>
								<option value="parcel">Parcel Operations</option>
								<option value="branch">Branch Operations</option>
								<option value="staff">Staff Operations</option>
								<option value="vehicle">Vehicle Operations</option>
							</select>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label for="date_from">Date From</label>
							<input type="date" name="date_from" id="date_from" class="form-control" value="<?php echo date('Y-m-d', strtotime('-7 days')) ?>">
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label for="date_to">Date To</label>
							<input type="date" name="date_to" id="date_to" class="form-control" value="<?php echo date('Y-m-d') ?>">
						</div>
					</div>
				</div>
				<hr>
				<div class="row">
					<div class="col-md-12">
						<table class="table table-bordered table-hover" id="log-list">
							<thead>
								<tr>
									<th class="text-center">#</th>
									<th>Timestamp</th>
									<th>Log Type</th>
									<th>User</th>
									<th>Activity</th>
									<th>Details</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i = 1;
								$logs = $conn->query("SELECT l.*, CONCAT(u.firstname, ' ', u.lastname) as name FROM logs l LEFT JOIN users u ON l.user_id = u.id ORDER BY l.log_timestamp DESC LIMIT 100");
								
								if($logs && $logs->num_rows > 0):
									while($row = $logs->fetch_assoc()):
									?>
									<tr>
										<td class="text-center"><?php echo $i++; ?></td>
										<td><?php echo date("M d, Y h:i A", strtotime($row['log_timestamp'])) ?></td>
										<td><?php echo ucfirst($row['log_type']) ?></td>
										<td><?php echo $row['name'] ?></td>
										<td><?php echo $row['log_action'] ?></td>
										<td><?php echo $row['log_details'] ?></td>
									</tr>
									<?php endwhile; 
								else:
									echo "<tr><td colspan='6' class='text-center'>No logs found</td></tr>";
								endif;
								?>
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
	// Initialize the datatable with proper configuration
	var logTable = $('#log-list').DataTable({
		"responsive": true,
		"lengthChange": true, 
		"autoWidth": false,
		"pageLength": 25,
		"columnDefs": [
			{ "orderable": false, "targets": [5] } // Disable sorting on Details column
		]
	});
	
	// Handle filter changes with a slight delay to prevent multiple rapid calls
	var filterTimeout;
	$('#log_type, #date_from, #date_to').change(function(){
		clearTimeout(filterTimeout);
		filterTimeout = setTimeout(function() {
			filter_logs();
		}, 300);
	});
	
	// Apply filter button for manual triggering
	$('.card-header').append('<button class="btn btn-primary btn-sm ml-2" id="apply_filter"><i class="fa fa-filter"></i> Apply Filter</button>');
	$('#apply_filter').click(function(){
		filter_logs();
	});
	
	function filter_logs(){
		var log_type = $('#log_type').val();
		var date_from = $('#date_from').val();
		var date_to = $('#date_to').val();
		
		start_load();
		$.ajax({
			url: 'ajax.php?action=get_logs',
			method: 'POST',
			data: {log_type: log_type, date_from: date_from, date_to: date_to},
			success: function(resp){
				if(resp) {
					// Destroy existing datatable 
					if($.fn.DataTable.isDataTable('#log-list')){
						$('#log-list').DataTable().destroy();
					}
					
					// Replace the tbody with new filtered data
					$('#log-list tbody').html(resp);
					
					// Reinitialize the datatable
					logTable = $('#log-list').DataTable({
						"responsive": true,
						"lengthChange": true, 
						"autoWidth": false,
						"pageLength": 25,
						"columnDefs": [
							{ "orderable": false, "targets": [5] }
						]
					});
				}
				end_load();
			},
			error: function(xhr, status, error){
				console.log(error);
				alert_toast("An error occurred while filtering logs", "error");
				end_load();
			}
		});
	}
	
	$('#export_logs').click(function(){
		var log_type = $('#log_type').val();
		var date_from = $('#date_from').val();
		var date_to = $('#date_to').val();
		
		window.location.href = 'export_logs.php?log_type='+log_type+'&date_from='+date_from+'&date_to='+date_to;
	});
});
</script>