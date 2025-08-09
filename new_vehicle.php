<?php
include('db_connect.php');
if(isset($_POST['save'])){
	$reference_number = $_POST['reference_number'];
	$vehicle_type = $_POST['vehicle_type'];
	$vehicle_model = $_POST['vehicle_model'];
	$plate_number = $_POST['plate_number'];
	$status = $_POST['status'];
	$driver_id = $_POST['driver_id'] ? $_POST['driver_id'] : 0;

	$data = " reference_number = '$reference_number' ";
	$data .= ", vehicle_type = '$vehicle_type' ";
	$data .= ", vehicle_model = '$vehicle_model' ";
	$data .= ", plate_number = '$plate_number' ";
	$data .= ", status = '$status' ";
	$data .= ", driver_id = '$driver_id' ";
	
	if(empty($_POST['id'])){
		$save = $conn->query("INSERT INTO vehicles SET ".$data);
	}else{
		$save = $conn->query("UPDATE vehicles SET ".$data." WHERE id = ".$_POST['id']);
	}
	if($save){
		echo "<script>alert('Vehicle successfully saved!')</script>";
		echo "<script>window.location = 'index.php?page=vehicle_list'</script>";
	} else {
		echo "<script>alert('Error: " . $conn->error . "')</script>";
	}
}

if(isset($_GET['id'])){
	$qry = $conn->query("SELECT * FROM vehicles WHERE id = ".$_GET['id'])->fetch_array();
	foreach($qry as $k => $v){
		$$k = $v;
	}
}
?>
<div class="container-fluid">
	<div class="card">
		<div class="card-header">
			<h4><b><?php echo isset($id) ? 'Edit Vehicle' : 'Add New Vehicle' ?></b></h4>
		</div>
		<div class="card-body">
			<form action="" id="manage-vehicle">
				<input type="hidden" name="id" value="<?php echo isset($id) ? $id :'' ?>">
				<div class="form-group">
					<label for="reference_number">Reference Number</label>
					<input type="text" name="reference_number" id="reference_number" class="form-control" value="<?php echo isset($reference_number) ? $reference_number : 'VEH-'.substr(str_shuffle(str_repeat("0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ", 5)), 0, 10) ?>" required readonly>
				</div>
				<div class="form-group">
					<label for="vehicle_type">Vehicle Type</label>
					<input type="text" name="vehicle_type" id="vehicle_type" class="form-control" value="<?php echo isset($vehicle_type) ? $vehicle_type : '' ?>" required>
				</div>
				<div class="form-group">
					<label for="vehicle_model">Vehicle Model</label>
					<input type="text" name="vehicle_model" id="vehicle_model" class="form-control" value="<?php echo isset($vehicle_model) ? $vehicle_model : '' ?>" required>
				</div>
				<div class="form-group">
					<label for="plate_number">Plate Number</label>
					<input type="text" name="plate_number" id="plate_number" class="form-control" value="<?php echo isset($plate_number) ? $plate_number : '' ?>" required>
				</div>
				<div class="form-group">
					<label for="status">Status</label>
					<select name="status" id="status" class="form-control" required>
						<option value="1" <?php echo isset($status) && $status == 1 ? 'selected' : '' ?>>Active</option>
						<option value="0" <?php echo isset($status) && $status == 0 ? 'selected' : '' ?>>Inactive</option>
					</select>
				</div>
				<div class="form-group">
					<label for="driver_id">Assigned Driver</label>
					<select name="driver_id" id="driver_id" class="form-control">
						<option value="">Select Driver</option>
						<?php 
						$driver = $conn->query("SELECT * FROM users WHERE type=2 ORDER BY firstname ASC");
						while($row = $driver->fetch_assoc()):
						?>
						<option value="<?php echo $row['id'] ?>" <?php echo isset($driver_id) && $driver_id == $row['id'] ? 'selected' : '' ?>><?php echo ucwords($row['firstname'].' '.$row['lastname']) ?></option>
						<?php endwhile; ?>
					</select>
				</div>
			</form>
		</div>
		<div class="card-footer">
			<div class="row">
				<div class="col-md-12">
					<button class="btn btn-primary btn-sm btn-block" form="manage-vehicle" id="submit-btn">Save</button>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	$(document).ready(function(){
		$('#manage-vehicle').submit(function(e){
			e.preventDefault();
			start_load();
			
			$.ajax({
				url: 'ajax.php?action=save_vehicle',
				method: 'POST',
				data: $(this).serialize(),
				success: function(resp){
					if(resp == 1){
						alert_toast("Data successfully saved", 'success');
						setTimeout(function(){
							location.href = "index.php?page=vehicle_list";
						}, 1500);
					} else {
						end_load();
						alert_toast("An error occurred", 'danger');
					}
				},
				error: function(xhr, status, error){
					end_load();
					alert_toast("An error occurred: " + error, 'danger');
				}
			});
		});

		$('#submit-btn').click(function(){
			$('#manage-vehicle').submit();
		});
	});
</script>