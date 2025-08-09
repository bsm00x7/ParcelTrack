<?php
include 'db_connect.php';
$states = $conn->query("SELECT * FROM states ORDER BY name ASC");

// Check if editing an existing client
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    // Get client data
    $qry = $conn->query("SELECT u.*, cm.* FROM users u LEFT JOIN client_meta cm ON u.id = cm.user_id WHERE u.id = $id");
    if($qry->num_rows > 0){
        foreach($qry->fetch_array() as $k => $v){
            $$k = $v;
        }
    }
    
    // Get client fees
    $qry_fees = $conn->query("SELECT * FROM client_fees WHERE user_id = $id");
    if($qry_fees->num_rows > 0){
        $fees = $qry_fees->fetch_assoc();
        $hd_fee = $fees['hd_fee'];
        $return_hd_fee = $fees['return_hd_fee'];
        $hd_extra_fees = $fees['hd_extra_fees'];
        $pudo_fee = $fees['pudo_fee'];
        $return_pudo_fee = $fees['return_pudo_fee'];
    }
}
?>
<div class="col-lg-12">
	<div class="card">
		<div class="card-body">
			<form action="" id="manage_client">
				<input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
				<div class="row">
					<div class="col-md-6 border-right">
						<h3>User</h3>
						<div class="form-group">
							<label for="username" class="control-label">Username</label>
							<input type="text" name="username" class="form-control form-control-sm" required value="<?php echo isset($username) ? $username : '' ?>">
						</div>
						<div class="form-group">
							<label for="password" class="control-label">Password</label>
							<input type="password" name="password" class="form-control form-control-sm" <?php echo !isset($id) ? "required":'' ?>>
							<small><i><?php echo isset($id) ? "Leave this blank if you don't want to change the password":'' ?></i></small>
						</div>
						<div class="form-group">
							<label class="label control-label">Confirm Password</label>
							<input type="password" name="cpass" class="form-control form-control-sm" <?php echo !isset($id) ? 'required' : '' ?>>
							<small id="pass_match" data-status=''></small>
						</div>
						<div class="form-group">
							<label class="control-label">Email address</label>
							<input type="email" class="form-control form-control-sm" name="email" value="<?php echo isset($email) ? $email : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">First name</label>
							<input type="text" name="firstname" class="form-control form-control-sm" value="<?php echo isset($firstname) ? $firstname : '' ?>">
						</div>						<div class="form-group">
							<label for="" class="control-label">Last name</label>
							<input type="text" name="lastname" class="form-control form-control-sm" value="<?php echo isset($lastname) ? $lastname : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Display name</label>
							<input type="text" name="display_name" class="form-control form-control-sm" value="<?php echo isset($display_name) ? $display_name : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">User Phone Number</label>
							<input type="text" name="contact" class="form-control form-control-sm" value="<?php echo isset($contact) ? $contact : '' ?>">
						</div>
						<div class="form-group">
							<label class="control-label">Address</label>
							<textarea name="address" cols="30" rows="3" class="form-control"><?php echo isset($address) ? $address : '' ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
						<h3>Client</h3>						<div class="form-group">
							<label for="" class="control-label">Company Name</label>
							<input type="text" name="company_name" class="form-control form-control-sm" required value="<?php echo isset($company_name) ? $company_name : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Tax Number</label>
							<input type="text" name="tax_number" class="form-control form-control-sm" value="<?php echo isset($tax_number) ? $tax_number : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Contact Person Name</label>
							<input type="text" name="contact_person" class="form-control form-control-sm" value="<?php echo isset($contact_person) ? $contact_person : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">State</label>
							<select name="state" id="state" class="form-control form-control-sm" required>
								<option value="" selected>---------</option>
								<?php 
								while($row = $states->fetch_assoc()): ?>
								<option value="<?php echo $row['id'] ?>" <?php echo isset($state) && $state == $row['id'] ? 'selected' : '' ?>><?php echo $row['name'] ?></option>
								<?php endwhile; ?>
							</select>
						</div>
						<div class="form-group">
							<label for="" class="control-label">City</label>
							<select name="city" id="city" class="form-control form-control-sm" required>
								<option value="" selected>---------</option>
								<?php if(isset($city)): ?>
								<?php 
								$cities = $conn->query("SELECT * FROM cities WHERE state_id = '$state'");
								while($row = $cities->fetch_assoc()): ?>
								<option value="<?php echo $row['id'] ?>" <?php echo $city == $row['id'] ? 'selected' : '' ?>><?php echo $row['name'] ?></option>
								<?php endwhile; ?>
								<?php endif; ?>
							</select>
						</div>
						<div class="form-group">
							<label for="" class="control-label">Mail</label>
							<input type="email" name="mail" class="form-control form-control-sm" required value="<?php echo isset($mail) ? $mail : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">RIB</label>
							<input type="text" name="rib" class="form-control form-control-sm" value="<?php echo isset($rib) ? $rib : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Bank name</label>
							<input type="text" name="bank_name" class="form-control form-control-sm" value="<?php echo isset($bank_name) ? $bank_name : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Beneficiary name</label>
							<input type="text" name="beneficiary_name" class="form-control form-control-sm" value="<?php echo isset($beneficiary_name) ? $beneficiary_name : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Max weight</label>
							<input type="number" name="max_weight" step="any" class="form-control form-control-sm" required value="<?php echo isset($max_weight) ? $max_weight : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Dashboard type</label>
							<select name="dashboard_type" class="form-control form-control-sm">
								<option value="1" <?php echo isset($dashboard_type) && $dashboard_type == 1 ? 'selected' : '' ?>>Full</option>
								<option value="2" <?php echo isset($dashboard_type) && $dashboard_type == 2 ? 'selected' : '' ?>>Simple</option>
							</select>
						</div>
						<div class="form-group">
							<label for="" class="control-label">Withdraw 3 percent</label>
							<br>
							<div class="custom-control custom-checkbox">
								<input type="checkbox" name="withdraw_3_percent" class="custom-control-input" id="withdraw_3_percent" <?php echo isset($withdraw_3_percent) && $withdraw_3_percent == 1 ? 'checked' : '' ?> value="1">
								<label class="custom-control-label" for="withdraw_3_percent">Yes</label>
							</div>
						</div>
						<div class="form-group">
							<label for="" class="control-label">Preferred payment methods</label>
							<br>
							<div>
								<div class="custom-control custom-checkbox">
									<input type="checkbox" name="preferred_payment_methods[]" value="Espèces" id="payment_method_1" class="custom-control-input" <?php echo isset($preferred_payment_methods) && in_array('Espèces', explode(',', $preferred_payment_methods)) ? 'checked' : '' ?>>
									<label class="custom-control-label" for="payment_method_1">Espèces</label>
								</div>
								<div class="custom-control custom-checkbox">
									<input type="checkbox" name="preferred_payment_methods[]" value="Chèque" id="payment_method_2" class="custom-control-input" <?php echo isset($preferred_payment_methods) && in_array('Chèque', explode(',', $preferred_payment_methods)) ? 'checked' : '' ?>>
									<label class="custom-control-label" for="payment_method_2">Chèque</label>
								</div>
								<div class="custom-control custom-checkbox">
									<input type="checkbox" name="preferred_payment_methods[]" value="Virement" id="payment_method_3" class="custom-control-input" <?php echo isset($preferred_payment_methods) && in_array('Virement', explode(',', $preferred_payment_methods)) ? 'checked' : '' ?>>
									<label class="custom-control-label" for="payment_method_3">Virement</label>
								</div>
							</div>
						</div>
						<div class="form-group">
							<label for="" class="control-label">Delivery check</label>
							<br>
							<div>
								<div class="custom-control custom-checkbox">
									<input type="checkbox" name="delivery_check[]" value="1" id="delivery_day_1" class="custom-control-input" <?php echo isset($delivery_check) && in_array('1', explode(',', $delivery_check)) ? 'checked' : '' ?>>
									<label class="custom-control-label" for="delivery_day_1">Monday</label>
								</div>
								<div class="custom-control custom-checkbox">
									<input type="checkbox" name="delivery_check[]" value="2" id="delivery_day_2" class="custom-control-input" <?php echo isset($delivery_check) && in_array('2', explode(',', $delivery_check)) ? 'checked' : '' ?>>
									<label class="custom-control-label" for="delivery_day_2">Tuesday</label>
								</div>								<div class="custom-control custom-checkbox">
									<input type="checkbox" name="delivery_check[]" value="3" id="delivery_day_3" class="custom-control-input" <?php echo isset($delivery_check) && in_array('3', explode(',', $delivery_check)) ? 'checked' : '' ?>>
									<label class="custom-control-label" for="delivery_day_3">Wednesday</label>
								</div>
								<div class="custom-control custom-checkbox">
									<input type="checkbox" name="delivery_check[]" value="4" id="delivery_day_4" class="custom-control-input" <?php echo isset($delivery_check) && in_array('4', explode(',', $delivery_check)) ? 'checked' : '' ?>>
									<label class="custom-control-label" for="delivery_day_4">Thursday</label>
								</div>
								<div class="custom-control custom-checkbox">
									<input type="checkbox" name="delivery_check[]" value="5" id="delivery_day_5" class="custom-control-input" <?php echo isset($delivery_check) && in_array('5', explode(',', $delivery_check)) ? 'checked' : '' ?>>
									<label class="custom-control-label" for="delivery_day_5">Friday</label>
								</div>
								<div class="custom-control custom-checkbox">
									<input type="checkbox" name="delivery_check[]" value="6" id="delivery_day_6" class="custom-control-input" <?php echo isset($delivery_check) && in_array('6', explode(',', $delivery_check)) ? 'checked' : '' ?>>
									<label class="custom-control-label" for="delivery_day_6">Saturday</label>
								</div>
								<div class="custom-control custom-checkbox">
									<input type="checkbox" name="delivery_check[]" value="7" id="delivery_day_7" class="custom-control-input" <?php echo isset($delivery_check) && in_array('7', explode(',', $delivery_check)) ? 'checked' : '' ?>>
									<label class="custom-control-label" for="delivery_day_7">Sunday</label>
								</div>
							</div>
						</div>
								<?php if(isset($id)): // Only show the delivery report button when editing an existing client ?>
						<div class="form-group">
							<label class="control-label">Delivery Reports</label>
							<div class="dropdown">
								<button type="button" class="btn btn-sm btn-success m-2 dropdown-toggle" id="deliveryButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
									<span class="d-sm-inline-block fw-semibold"><i class="fa fa-download"></i> Delivery Report</span>
								</button>
								<div class="dropdown-menu" aria-labelledby="deliveryButton">
									<a class="dropdown-item" href="modules/reports/delivery_report.php?client_id=<?php echo $id ?>&type=daily" target="_blank">Daily Report</a>
									<a class="dropdown-item" href="modules/reports/delivery_report.php?client_id=<?php echo $id ?>&type=weekly" target="_blank">Weekly Report</a>
									<a class="dropdown-item" href="modules/reports/delivery_report.php?client_id=<?php echo $id ?>&type=monthly" target="_blank">Monthly Report</a>
									<div class="dropdown-divider"></div>
									<a class="dropdown-item" href="#" id="custom-delivery-report">Custom Date Range</a>
								</div>
							</div>
						</div>
						<?php endif; ?>
						
						<div class="form-group">
							<label for="" class="control-label">Allowed Relay points</label>
							<div id="relay_points_container" class="mb-2">
								<?php 
								if(isset($relay_points)): 
									$relay_points_arr = explode(',', $relay_points);
									foreach($relay_points_arr as $rp):
								?>
								<div class="relay-point-item mb-1">
									<div class="input-group">
										<input type="text" name="relay_points[]" class="form-control form-control-sm" value="<?php echo $rp ?>">
										<div class="input-group-append">
											<button type="button" class="btn btn-sm btn-danger remove-relay-point" title="Remove this relay point"><i class="fas fa-trash-alt"></i></button>
										</div>
									</div>
								</div>
								<?php endforeach; ?>
								<?php endif; ?>
								<!-- Template for adding new relay points -->
								<div class="relay-point-item mb-1">
									<div class="input-group">
										<input type="text" name="relay_points[]" class="form-control form-control-sm" placeholder="Enter relay point name">
										<div class="input-group-append">
											<button type="button" class="btn btn-sm btn-danger remove-relay-point" title="Remove this relay point"><i class="fas fa-trash-alt"></i></button>
										</div>
									</div>
								</div>
							</div>
							<div class="mt-2">
								<button type="button" class="btn btn-sm btn-info" id="add_relay_point"><i class="fas fa-plus-circle"></i> Add Relay Point</button>
							</div>
						</div>
					</div>
				</div>

				<hr>
				<h3>Client Fees</h3>
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label for="" class="control-label">Home Delivery Fees</label>
							<input type="number" step="0.001" name="hd_fee" class="form-control form-control-sm" required value="<?php echo isset($hd_fee) ? $hd_fee : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Home Delivery Return Fees</label>
							<input type="number" step="0.001" name="return_hd_fee" class="form-control form-control-sm" required value="<?php echo isset($return_hd_fee) ? $return_hd_fee : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Home Delivery Extra Fees</label>
							<input type="number" step="0.001" name="hd_extra_fees" class="form-control form-control-sm" required value="<?php echo isset($hd_extra_fees) ? $hd_extra_fees : '' ?>">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label for="" class="control-label">P.U.D.O Fees</label>
							<input type="number" step="0.001" name="pudo_fee" class="form-control form-control-sm" required value="<?php echo isset($pudo_fee) ? $pudo_fee : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">P.U.D.O Return Fees</label>
							<input type="number" step="0.001" name="return_pudo_fee" class="form-control form-control-sm" required value="<?php echo isset($return_pudo_fee) ? $return_pudo_fee : '' ?>">
						</div>
					</div>
				</div>
						<hr>
				<div class="col-lg-12 text-right justify-content-center d-flex">
					<button type="submit" class="btn btn-primary mr-2"><i class="fas fa-save"></i> Save Client</button>
					<button class="btn btn-secondary" type="button" onclick="location.href = 'index.php?page=client_list'"><i class="fas fa-times"></i> Cancel</button>
				</div>
				<div id="msg" class="mt-3"></div>
			</form>
		</div>
	</div>
</div>
<script>
	// Load cities based on selected state
	$('#state').change(function(){
		var state_id = $(this).val();
		if(state_id != ''){
			$.ajax({
				url:'ajax.php?action=load_cities',
				method:'POST',
				data:{state_id: state_id},
				success:function(resp){
					if(resp){
						$('#city').html(resp);
					}
				}
			})
		}
	});

	// Handle password matching
	$('[name="password"],[name="cpass"]').keyup(function(){
		var pass = $('[name="password"]').val();
		var cpass = $('[name="cpass"]').val();
		if(cpass == '' || pass == ''){
			$('#pass_match').attr('data-status','');
		}else{
			if(cpass == pass){
				$('#pass_match').attr('data-status','1').html('<i class="text-success">Password Matched.</i>');
			}else{
				$('#pass_match').attr('data-status','2').html('<i class="text-danger">Password does not match.</i>');
			}
		}
	});

	// Add and remove relay points
	$('#add_relay_point').click(function(){
		var template = `<div class="relay-point-item mb-1">
			<div class="input-group">
				<input type="text" name="relay_points[]" class="form-control form-control-sm">
				<div class="input-group-append">
					<button type="button" class="btn btn-sm btn-danger remove-relay-point"><i class="fa fa-times"></i></button>
				</div>
			</div>
		</div>`;
		$('#relay_points_container').append(template);
	});

	$(document).on('click', '.remove-relay-point', function(){
		$(this).closest('.relay-point-item').remove();
	});
	// Form submission
	$('#manage_client').submit(function(e){
		e.preventDefault();
		$('input').removeClass("border-danger");
		start_load();
		$('#msg').html('');
		
		if($('[name="password"]').val() != '' && $('[name="cpass"]').val() != ''){
			if($('#pass_match').attr('data-status') != 1){
				if($("[name='password']").val() !=''){
					$('[name="password"],[name="cpass"]').addClass("border-danger");
					end_load();
					return false;
				}
			}
		}

		// Convert array checkboxes to comma-separated string
		var payment_methods = [];
		$('input[name="preferred_payment_methods[]"]:checked').each(function(){
			payment_methods.push($(this).val());
		});
		if(payment_methods.length > 0)
			$('<input>').attr({
				type: 'hidden',
				name: 'preferred_payment_methods',
				value: payment_methods.join(',')
			}).appendTo($(this));

		var delivery_days = [];
		$('input[name="delivery_check[]"]:checked').each(function(){
			delivery_days.push($(this).val());
		});
		if(delivery_days.length > 0)
			$('<input>').attr({
				type: 'hidden',
				name: 'delivery_check',
				value: delivery_days.join(',')
			}).appendTo($(this));
		
		// Process relay points
		var relay_points = [];
		$('input[name="relay_points[]"]').each(function(){
			if($(this).val().trim() !== '') {
				relay_points.push($(this).val().trim());
			}
		});
		if(relay_points.length > 0) {
			$('<input>').attr({
				type: 'hidden',
				name: 'relay_points',
				value: relay_points.join(',')
			}).appendTo($(this));
		}

		$.ajax({
			url:'ajax.php?action=save_client',
			data: new FormData($(this)[0]),
			cache: false,
			contentType: false,
			processData: false,
			method: 'POST',
			type: 'POST',
			success:function(resp){
				if(resp == 1){
					alert_toast('Data successfully saved.',"success");
					setTimeout(function(){
						location.replace('index.php?page=client_list');
					},750);
				}else if(resp == 2){
					$('#msg').html("<div class='alert alert-danger'>Email already exists.</div>");
					$('[name="email"]').addClass("border-danger");
					end_load();
				}else{
					$('#msg').html("<div class='alert alert-danger'>"+resp+"</div>");
					end_load();
				}
			}
		});	});
	
	// Handle custom delivery report date range
	$('#custom-delivery-report').click(function(e){
		e.preventDefault();
		
		// Create the date picker modal if it doesn't exist
		if($('#dateRangeModal').length === 0) {
			var modal = `
			<div class="modal fade" id="dateRangeModal" tabindex="-1" role="dialog" aria-labelledby="dateRangeModalLabel" aria-hidden="true">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="dateRangeModalLabel">Select Date Range for Report</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						<div class="modal-body">
							<form id="dateRangeForm">
								<div class="form-group">
									<label for="start_date">Start Date</label>
									<input type="date" class="form-control" id="start_date" name="start_date" required>
								</div>
								<div class="form-group">
									<label for="end_date">End Date</label>
									<input type="date" class="form-control" id="end_date" name="end_date" required>
								</div>
							</form>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
							<button type="button" class="btn btn-primary" id="generateReport">Generate Report</button>
						</div>
					</div>
				</div>
			</div>`;
			$('body').append(modal);
			
			// Set default dates (today and 7 days ago)
			var today = new Date();
			var weekAgo = new Date();
			weekAgo.setDate(weekAgo.getDate() - 7);
			
			$('#start_date').val(weekAgo.toISOString().split('T')[0]);
			$('#end_date').val(today.toISOString().split('T')[0]);
			
			// Generate report button handler
			$('#generateReport').click(function(){
				var startDate = $('#start_date').val();
				var endDate = $('#end_date').val();
				
				if(startDate && endDate) {
					// Validate dates
					if(new Date(startDate) > new Date(endDate)) {
						alert('Start date cannot be later than end date.');
						return;
					}
					
					var clientId = <?php echo isset($id) ? $id : '0' ?>;
					var reportUrl = 'modules/reports/delivery_report.php?client_id=' + clientId + 
									'&type=custom&start_date=' + startDate + '&end_date=' + endDate;
					
					// Open in new tab
					window.open(reportUrl, '_blank');
					
					// Close the modal
					$('#dateRangeModal').modal('hide');
				} else {
					alert('Please select both start and end dates.');
				}
			});
		}
		
		// Show the modal
		$('#dateRangeModal').modal('show');
	});
</script>
