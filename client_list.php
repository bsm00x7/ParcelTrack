<?php include 'db_connect.php'; ?>

<div class="col-lg-12">
	<div class="block block-rounded">
		<div class="block-header block-header-default">
			<h3 class="block-title">Client List
				<div class="dropdown d-inline-block">
					<button type="button" class="btn btn-light text-info ms-3" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					  <span class="d-sm-inline-block fw-semibold"><i class="fa-solid fa-magnifying-glass"></i></span>
					</button>
					<div class="dropdown-menu dropdown-menu-end" aria-labelledby="page-header-user-dropdown">
					  <form id="search-form">
					  <div class="w-100 justify-content-center">
						<input type="text" class="form-control form-control-sm mb-2" id="search-name" placeholder="Name">
						<input type="text" class="form-control form-control-sm mb-2" id="search-marker" placeholder="Marker">
						<input type="text" class="form-control form-control-sm mb-2" id="search-tax" placeholder="Tax">
						<input type="text" class="form-control form-control-sm mb-2" id="search-number" placeholder="Number">
						<button class="btn btn-info w-100 mt-2" type="button" onclick="filterClients()" id="button-addon2"><i class="fa-solid fa-magnifying-glass"></i></button>
					  </div>
					</form>
					</div>
				  </div>
			</h3>

			<div class="block-options" style="display: flex;">

			<form id="printform" class="form me-1" action="/export-csv/" method="post" style="display: flex;">
				<input type="hidden" name="csrfmiddlewaretoken" value="wmgxRZR141BIW8LyhjoEpZklsHc4GqkppAgiDKeFsqEhOwTUtYjxwSS8dw2EOCDW">
				<input type="hidden" name="type" value="clients">
				<button type="submit" class="btn btn-lg btn-alt-warning">
					Download Clients List <i class="fa-solid fa-file-csv"></i>
				</button>
			</form>

			<div class="dropdown d-inline-block">
				<button type="button" class="btn btn-lg btn-alt-warning" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				  <span class="d-sm-inline-block fw-semibold">Download Transactions list <i class="fa-solid fa-file-csv"></i></span>
				</button>
				<div class="dropdown-menu dropdown-menu-end" aria-labelledby="page-header-user-dropdown">
				  <form action="/export-csv/" method="post" id="printform">
					<input type="hidden" name="csrfmiddlewaretoken" value="wmgxRZR141BIW8LyhjoEpZklsHc4GqkppAgiDKeFsqEhOwTUtYjxwSS8dw2EOCDW">
				  <div class="w-100 justify-content-center">
					<label class="mt-1" for="startdate">Start:</label>
					<input class="form-control" type="date" name="startdate" value="2000-01-01">

					<label class="mt-1" for="enddate">End:</label>
					<input class="form-control mt-1" type="date" name="enddate" value="<?php echo date('Y-m-d'); ?>">

					<label class="me-2" for="type2">Client:</label>
						<select class=" me-2 form-select" name="selected_client" id="selected_client">
							<option value="all">All</option>
							<?php
							$clients = $conn->query("SELECT id, CONCAT(firstname, ' ', lastname) as name FROM users WHERE type = 2 ORDER BY name");
							while($row = $clients->fetch_assoc()):
							?>
							<option value="<?php echo $row['id'] ?>"><?php echo $row['name'] ?></option>
							<?php endwhile; ?>
						</select>

						<label class="me-2" for="type2">Type:</label>
						
						<select class="form-select me-2" name="type2" id="type2">
							<option value="all">All</option>
							<option value="delivered">Delivered</option>
							<option value="returned">Returned</option>
							<option value="exchange">Exchange</option>
							<option value="home delivery">Home Delivery</option>
							<option value="pudo">P.U.D.O</option>
						</select>
						<input type="hidden" name="type" value="trans">
					<button class="btn btn-warning w-100 mt-2" type="submit" id="button-addon2"><i class="fa-solid fa-file-csv"></i></button>
				  </div>
				</form>
				</div>
			  </div>
		</div>
		</div>
		<div class="block-content block-content-full">
		  <div class="table-responsive">
			<div class="d-flex align-items-end">
						<div>
							<button type="submit" formaction="/TCWRs/" formtarget="_blank" class="btn btn-sm btn-warning m-2 js-bs-tooltip-enabled" data-bs-toggle="tooltip" data-bs-placement="top" id="printButton" disabled="" data-bs-original-title="Print Manifest">
								<i class="fa-solid fa-download"></i> Unpaid Report
							</button>
						</div>

						<div class="dropdown d-inline-block">
							<button type="button" class="btn btn-sm btn-success m-2" id="deliveryButton" disabled="" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
							  <span class="d-sm-inline-block fw-semibold"><i class="fa-solid fa-download"></i> Delivery Report</span>
							</button>
							<div class="dropdown-menu dropdown-menu-end" aria-labelledby="page-header-user-dropdown">

							  <div class="w-100 justify-content-center">
								<label for="startdate">Start:</label>
								<input class="form-control" type="date" name="startdate" value="2000-01-01">
								
								<label for="enddate">End:</label>
								<input class="form-control" type="date" name="enddate" value="<?php echo date('Y-m-d'); ?>">
								<button formaction="/delivery/" formtarget="_blank" class="btn btn-sm btn-success w-100 mt-2" type="submit"><i class="fa-solid fa-download"></i></button>
							  </div>
							</div>
						  </div>
					</div>
					
				<table class="table table-borderless table-hover table-striped table-vcenter mb-0 table-mobile-responsive table-mobile-sided">
			  <thead>
				<tr>
				<th><input type="checkbox" name="selectAll" id="selectAllCheckbox"></th>
				<th class="text-center">Name</th>
				<th class="text-center">Marker</th>
				<th class="text-center">Contact</th>
				<th class="text-center">Address</th>
				<th class="text-center">Company Name</th>
				<th class="text-center">Tax Number</th>
				<th class="text-center">Created At</th>
				<th class="text-center">Allowed Relay Points</th>
				<th class="text-center">Actions</th>
				</tr>
			  </thead>
			  <tbody>
				<form method="post">
					<input type="hidden" name="csrfmiddlewaretoken" value="wmgxRZR141BIW8LyhjoEpZklsHc4GqkppAgiDKeFsqEhOwTUtYjxwSS8dw2EOCDW">
					
				<?php 
				$clients = $conn->query("SELECT u.*, cm.marker, cm.company_name, cm.tax_number, cm.contact_person, cm.state, cm.city, cm.mail, cm.relay_points 
										 FROM users u 
										 LEFT JOIN client_meta cm ON u.id = cm.user_id
										 WHERE u.type = 2 ORDER BY u.firstname");
				while($row = $clients->fetch_assoc()):
					$address = "";
					$address .= !empty($row['address']) ? $row['address'] : "";
					$address .= !empty($row['city']) ? ", " . $row['city'] : "";
					$address .= !empty($row['state']) ? ", " . $row['state'] : "";
					
					$relay_points = !empty($row['relay_points']) ? explode(',', $row['relay_points']) : [];
				?>
				<tr class="client-item" data-name="<?php echo $row['firstname'].' '.$row['lastname'] ?>" data-number="<?php echo $row['contact'] ?>" data-marker="<?php echo $row['marker'] ?>" data-tax="<?php echo $row['tax_number'] ?>">
					<td><input type="checkbox" value="<?php echo $row['id'] ?>" name="ToPrint"></td>
					<td data-content="Name" class="text-center"><strong><?php echo $row['firstname'].' '.$row['lastname'] ?></strong></td>
					<td data-content="Marquer" class="text-center"><strong><?php echo $row['marker'] ?></strong></td>
					<td data-content="Contact" class="text-center"><strong><?php echo $row['contact_person'] ?><br><?php echo $row['contact'] ?><br><?php echo $row['mail'] ?></strong></td>
					<td data-content="Address" class="text-center"><strong><?php echo $address ?></strong></td>
					<td data-content="Company Name" class="text-center"><strong><?php echo $row['company_name'] ?></strong></td>
					<td data-content="Tax Number" class="text-center"><strong><?php echo $row['tax_number'] ?></strong></td>
					<td data-content="Creation date" class="text-center"><strong><?php echo date('d/m/Y, H:i:s', strtotime($row['date_created'])) ?></strong></td>
					<td data-content="allowed Realy points" class="text-center"> 
						<?php if(count($relay_points) > 0): ?>
							<?php foreach($relay_points as $point): ?>
							<span class="badge bg-primary"><?php echo $point ?></span>
							<?php endforeach; ?>
						<?php else: ?>
							<h6 class="text-danger">No Relay Points Allowed For This Client.</h6> 
						<?php endif; ?>
					</td>
					<td data-content="Actions" class="text-center">
						<div class="btn-group">
						  <a class="btn btn-sm btn-secondary" title="Edit Client" href="./index.php?page=edit_client&id=<?php echo $row['id'] ?>">
							<i class="fa-solid fa-pen"></i>
						  </a>
						  <a class="btn btn-sm btn-warning" href="./index.php?page=view_client_transactions&id=<?php echo $row['id'] ?>" title="View Transactions">
							  <i class="fas fa-print"></i>
							</a>
							<?php if($_SESSION['login_type'] == 1): ?>
							<button type="button" class="btn btn-sm btn-danger delete_client" data-id="<?php echo $row['id'] ?>">
							  <i class="fa fa-times"></i>
							</button>
							<?php endif; ?>
						</div>
					</td>
				</tr>
				<?php endwhile; ?>
				</form>
			  </tbody>
			</table>
		  </div>
		</div>
	</div>
</div>

<script>
$(document).ready(function(){
	// Select All checkbox functionality
	$("#selectAllCheckbox").change(function(){
		$("input[name='ToPrint']").prop('checked', $(this).prop('checked'));
		updateButtonStatus();
	});
	
	// Individual checkbox change
	$("input[name='ToPrint']").change(function(){
		updateButtonStatus();
	});
	
	// Update button status based on checkbox selection
	function updateButtonStatus() {
		var anyChecked = $("input[name='ToPrint']:checked").length > 0;
		$("#printButton, #deliveryButton").prop('disabled', !anyChecked);
	}
	
	// Delete client function
	$('.delete_client').click(function(){
		_conf("Are you sure you want to delete this client?", "delete_client", [$(this).attr('data-id')])
	});
});

// Filter clients function
function filterClients() {
	var name = $("#search-name").val().toLowerCase();
	var marker = $("#search-marker").val().toLowerCase();
	var tax = $("#search-tax").val().toLowerCase();
	var number = $("#search-number").val().toLowerCase();
	
	$(".client-item").each(function(){
		var rowName = $(this).data("name").toLowerCase();
		var rowMarker = $(this).data("marker").toString().toLowerCase();
		var rowTax = $(this).data("tax").toString().toLowerCase();
		var rowNumber = $(this).data("number").toString().toLowerCase();
		
		var showRow = true;
		
		if(name && !rowName.includes(name)) showRow = false;
		if(marker && !rowMarker.includes(marker)) showRow = false;
		if(tax && !rowTax.includes(tax)) showRow = false;
		if(number && !rowNumber.includes(number)) showRow = false;
		
		$(this).toggle(showRow);
	});
}

function delete_client(id){
	start_load()
	$.ajax({
		url:'ajax.php?action=delete_client',
		method:'POST',
		data:{id:id},
		success:function(resp){
			if(resp==1){
				alert_toast("Client data successfully deleted",'success')
				setTimeout(function(){
					location.reload()
				},1500)
			}
		}
	})
}
</script>
