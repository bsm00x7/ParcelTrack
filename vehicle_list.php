<?php include 'db_connect.php' ?>
<div class="container-fluid">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-header">
				<large class="card-title">
					<b>Vehicle List</b>
				</large>
				<button class="btn btn-primary btn-block btn-sm col-sm-2 float-right" type="button" id="new_vehicle"><i class="fa fa-plus"></i> Add New</button>
			</div>
			<div class="card-body">
				<table class="table table-bordered table-hover" id="vehicle-list">
					<colgroup>
						<col width="5%">
						<col width="15%">
						<col width="15%">
						<col width="15%">
						<col width="15%">
						<col width="15%">
						<col width="15%">
					</colgroup>
					<thead>
						<tr>
							<th class="text-center">#</th>
							<th class="text-center">Reference Number</th>
							<th class="text-center">Vehicle Type</th>
							<th class="text-center">Vehicle Model</th>
							<th class="text-center">Plate Number</th>
							<th class="text-center">Driver</th>
							<th class="text-center">Status</th>
							<th class="text-center">Action</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$i = 1;
						$qry = $conn->query("SELECT v.*, CONCAT(u.firstname, ' ', u.lastname) as driver_name FROM vehicles v LEFT JOIN users u ON v.driver_id = u.id ORDER BY v.id DESC");
						if($qry) {
							while($row = $qry->fetch_assoc()):
							?>
							<tr>
								<td class="text-center"><?php echo $i++ ?></td>
								<td><?php echo $row['reference_number'] ?></td>
								<td><?php echo $row['vehicle_type'] ?></td>
								<td><?php echo $row['vehicle_model'] ?></td>
								<td><?php echo $row['plate_number'] ?></td>
								<td><?php echo $row['driver_name'] ? $row['driver_name'] : 'No driver assigned' ?></td>
								<td class="text-center">
									<?php if($row['status'] == 1): ?>
										<span class="badge badge-success">Active</span>
									<?php else: ?>
										<span class="badge badge-danger">Inactive</span>
									<?php endif; ?>
								</td>
								<td class="text-center">
									<div class="btn-group">
										<button type="button" class="btn btn-info btn-sm view_vehicle" data-id="<?php echo $row['id'] ?>">
											<i class="fa fa-eye"></i>
										</button>
										<button type="button" class="btn btn-primary btn-sm edit_vehicle" data-id="<?php echo $row['id'] ?>">
											<i class="fa fa-edit"></i>
										</button>
										<button type="button" class="btn btn-danger btn-sm delete_vehicle" data-id="<?php echo $row['id'] ?>">
											<i class="fa fa-trash"></i>
										</button>
									</div>
								</td>
							</tr>
							<?php endwhile; 
						} else {
							echo "<tr><td colspan='8' class='text-center'>No vehicles found or database error occurred.</td></tr>";
						}
						?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
<style>
	td p {
		margin:unset;
	}
	td img {
		width: 8vw;
		height: 12vh;
	}
	td{
		vertical-align: middle !important;
	}
</style>
<script>
	$(document).ready(function(){
		$('#vehicle-list').dataTable()
		$('#new_vehicle').click(function(){
			location.href = "index.php?page=new_vehicle"
		})
		$('.edit_vehicle').click(function(){
			location.href = "index.php?page=new_vehicle&id="+$(this).attr('data-id')
		})
		$('.delete_vehicle').click(function(){
			_conf("Are you sure to delete this vehicle?","delete_vehicle",[$(this).attr('data-id')])
		})
		$('.view_vehicle').click(function(){
			uni_modal("Vehicle Details","view_vehicle.php?id="+$(this).attr('data-id'),"large")
		})
	})
	function delete_vehicle($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_vehicle',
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
</script>