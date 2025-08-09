<?php include 'db_connect.php' ?>
<?php
if(isset($_GET['id'])){
	$qry = $conn->query("SELECT v.*, CONCAT(u.firstname, ' ', u.lastname) as driver_name FROM vehicles v LEFT JOIN users u ON v.driver_id = u.id WHERE v.id = ".$_GET['id']);
	
	if($qry && $qry->num_rows > 0) {
		$qry = $qry->fetch_array();
		foreach($qry as $k => $v){
			$$k = $v;
		}
	} else {
		echo "<div class='alert alert-danger'>Vehicle not found or database error occurred.</div>";
		exit;
	}
}
?>
<div class="container-fluid">
	<div class="col-lg-12">
		<div class="row">
			<div class="col-md-12">
				<div class="callout callout-info">
					<dl>
						<dt>Reference Number:</dt>
						<dd><?php echo $reference_number ?></dd>
						<dt>Vehicle Type:</dt>
						<dd><?php echo $vehicle_type ?></dd>
						<dt>Vehicle Model:</dt>
						<dd><?php echo $vehicle_model ?></dd>
						<dt>Plate Number:</dt>
						<dd><?php echo $plate_number ?></dd>
						<dt>Assigned Driver:</dt>
						<dd><?php echo isset($driver_name) && $driver_name ? $driver_name : 'No driver assigned' ?></dd>
						<dt>Status:</dt>
						<dd>
							<?php if($status == 1): ?>
								<span class="badge badge-success">Active</span>
							<?php else: ?>
								<span class="badge badge-danger">Inactive</span>
							<?php endif; ?>
						</dd>
					</dl>
				</div>
			</div>
		</div>
	</div>
</div>