<?php if(!isset($conn)) include 'db_connect.php'; ?>
<div class="col-lg-12">
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h5 class="card-title">Add New Transaction</h5>
        </div>
        <div class="card-body">
            <form action="" id="transaction-form">
                <div class="row">
                    <!-- Client Selection Panel -->
                    <div class="col-md-12">
                        <div class="card card-info">
                            <div class="card-header">Client Information</div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Select Client</label>
                                    <select name="client_id" id="client_id" class="form-control select2" required>                                        <option value="">Select Client</option>
                                        <?php
                                        $clients = $conn->query("SELECT u.*, cm.company_name FROM users u LEFT JOIN client_meta cm ON u.id = cm.user_id WHERE u.type = 2 ORDER BY u.firstname ASC");
                                        while($row = $clients->fetch_assoc()):
                                        $display_name = !empty($row['company_name']) ? $row['company_name'] : ucwords($row['firstname'].' '.$row['lastname']);
                                        ?>
                                        <option value="<?php echo $row['id'] ?>"><?php echo $display_name ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Parcel Information Panel -->
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="card-header">Parcel Information</div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Reference Number</label>
                                            <input type="text" name="reference_number" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Parcel Type</label>
                                            <select name="parcel_type" class="form-control" required>
                                                <option value="">Select Type</option>
                                                <option value="Documents">Documents</option>
                                                <option value="Package">Package</option>
                                                <option value="Fragile">Fragile</option>
                                                <option value="Electronics">Electronics</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Delivery Priority</label>
                                            <select name="priority" class="form-control" required>
                                                <option value="">Select Priority</option>
                                                <option value="Standard">Standard</option>
                                                <option value="Express">Express</option>
                                                <option value="Priority">Priority</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Weight (kg)</label>
                                            <input type="number" step="0.01" name="weight" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Price</label>
                                            <input type="number" step="0.01" name="price" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Special Instructions</label>
                                            <textarea name="special_instructions" class="form-control" rows="3"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Sender Information Panel -->
                    <div class="col-md-6">
                        <div class="card card-success">
                            <div class="card-header">Sender Information (Expéditeur)</div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Sender Name</label>
                                    <input type="text" name="sender_name" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Address</label>
                                    <textarea name="sender_address" class="form-control" rows="2" required></textarea>
                                </div>                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>State</label>
                                            <select name="sender_state_id" id="sender_state_id" class="form-control select2" required>
                                                <option value="">Select State</option>
                                                <?php
                                                $states = $conn->query("SELECT * FROM states ORDER BY name ASC");
                                                while($row = $states->fetch_assoc()):
                                                ?>
                                                <option value="<?php echo $row['id'] ?>"><?php echo $row['name'] ?></option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>City</label>
                                            <select name="sender_city_id" id="sender_city_id" class="form-control select2" required>
                                                <option value="">Select City</option>
                                                <!-- Cities will be loaded via AJAX -->
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Contact</label>
                                    <input type="text" name="sender_contact" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="sender_email" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Receiver Information Panel -->
                    <div class="col-md-6">
                        <div class="card card-warning">
                            <div class="card-header">Receiver Information (Destinataire)</div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Receiver Name</label>
                                    <input type="text" name="receiver_name" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Address</label>
                                    <textarea name="receiver_address" class="form-control" rows="2" required></textarea>
                                </div>                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>State</label>
                                            <select name="receiver_state_id" id="receiver_state_id" class="form-control select2" required>
                                                <option value="">Select State</option>
                                                <?php
                                                $states = $conn->query("SELECT * FROM states ORDER BY name ASC");
                                                while($row = $states->fetch_assoc()):
                                                ?>
                                                <option value="<?php echo $row['id'] ?>"><?php echo $row['name'] ?></option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>City</label>
                                            <select name="receiver_city_id" id="receiver_city_id" class="form-control select2" required>
                                                <option value="">Select City</option>
                                                <!-- Cities will be loaded via AJAX -->
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Contact</label>
                                    <input type="text" name="receiver_contact" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="receiver_email" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <button type="submit" class="btn btn-primary">Save Transaction</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
$(document).ready(function(){
    $('.select2').select2({
        placeholder: "Please select here",
        width: "100%"
    });
    
    // Function to load cities based on selected state
    function loadCities(stateId, targetSelector) {
        if(stateId == '') {
            $(targetSelector).html('<option value="">Select City</option>');
            $(targetSelector).trigger('change');
            return;
        }
        
        $.ajax({
            url: 'ajax.php?action=get_cities',
            method: 'POST',
            data: {state_id: stateId},
            dataType: 'json',
            success: function(response) {
                var options = '<option value="">Select City</option>';
                if(response.length > 0) {
                    $.each(response, function(index, city) {
                        options += '<option value="' + city.id + '">' + city.name + '</option>';
                    });
                }
                $(targetSelector).html(options);
                $(targetSelector).trigger('change');
            },
            error: function(xhr, status, error) {
                console.error("Error loading cities:", error);
                $(targetSelector).html('<option value="">Error loading cities</option>');
            }
        });
    }
    
    // Sender state change event
    $('#sender_state_id').change(function() {
        var stateId = $(this).val();
        loadCities(stateId, '#sender_city_id');
    });
    
    // Receiver state change event
    $('#receiver_state_id').change(function() {
        var stateId = $(this).val();
        loadCities(stateId, '#receiver_city_id');
    });
      $('#transaction-form').submit(function(e){
        e.preventDefault();
        start_load();
        $.ajax({
            url:'ajax.php?action=save_transaction',
            data: new FormData($(this)[0]),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            type: 'POST',
            success:function(resp){
                if(resp == 1){
                    alert_toast("Transaction successfully saved",'success');
                    setTimeout(function(){
                        location.href = 'index.php?page=transactions';
                    },2000);
                } else {
                    end_load();
                    alert_toast("Error: " + resp, 'error');
                    console.error("Server response:", resp);
                }
            },
            error: function(xhr, status, error) {
                end_load();
                alert_toast("Error saving transaction: " + error, 'error');
                console.error("AJAX error:", status, error);
            }
        });
    });
});
</script>