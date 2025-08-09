<?php
// Include necessary files
include('db_connect.php');
?>

<div class="col-lg-12">
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">Cancel Return</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-xs-12 col-md-4">
                    <div id="ScanSection">
                        <div id="reader" width="100%"></div>
                        <div id="cameraButtons" class="row d-flex justify-content-between"></div>
                    </div>
                </div>
                
                <div class="col-xs-12 col-md-8">
                    <div class="row justify-content-center text-center">
                        <div class="col mb-2">
                            <form id="ManualSubmit">
                                <div class="input-group">
                                    <input type="number" class="form-control" placeholder="Insert Parcel Number" id="ManualScanData" required="">
                                    <div id="submittButton" class="input-group-append">
                                        <input type="submit" class="btn btn-primary" value="Submit">
                                    </div>
                                    <button id="submittButton2" class="btn btn-primary" hidden="" disabled=""><span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <form id="personForm">
                        <input type="hidden" name="csrfmiddlewaretoken" value="<?php echo md5(uniqid(rand(), true)); ?>">
                        <div class="row" id="resultSection">
                            <div class="block block-rounded border shadow-sm">
                                <div class="block-header block-header-full">
                                    <div>
                                    </div>
                                </div>
                                <div class="block-content block-content-full">
                                    <table class="table-borderless">
                                        <tbody><tr>
                                            <td class="w-50">
                                                <h1 class="text-center">Scan the QR code or manually insert ID!</h1>
                                            </td>
                                        </tr>
                                    </tbody></table>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    // QR Scanner initialization
    function initQRScanner() {
        var html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", 
            { 
                fps: 10, 
                qrbox: 250,
                rememberLastUsedCamera: true
            },
            false
        );
        
        function onScanSuccess(decodedText, decodedResult) {
            // Handle on success condition with the decoded text or result.
            console.log(`Scan result: ${decodedText}`, decodedResult);
            processParcelId(decodedText);
        }
        
        function onScanError(errorMessage) {
            // Handle scan error
        }
        
        html5QrcodeScanner.render(onScanSuccess, onScanError);
    }
    
    // Check if library is loaded
    if (typeof Html5QrcodeScanner === "undefined") {
        // Load the library if not available
        var script = document.createElement('script');
        script.src = 'https://unpkg.com/html5-qrcode@2.0.9/dist/html5-qrcode.min.js';
        script.onload = function() {
            initQRScanner();
        };
        document.head.appendChild(script);
    } else {
        initQRScanner();
    }
    
    // Handle manual submission
    $('#ManualSubmit').on('submit', function(e){
        e.preventDefault();
        var parcelId = $('#ManualScanData').val();
        if(parcelId) {
            processParcelId(parcelId);
        }
    });
      // Process the parcel ID (from manual input or QR scan)
    function processParcelId(parcelId) {
        // Show loading button
        $('#submittButton').hide();
        $('#submittButton2').removeAttr('hidden').prop('disabled', true);
        
        // AJAX request to get parcel info
        $.ajax({
            url: 'ajax.php?action=get_parcel_info',
            method: 'POST',
            data: {id: parcelId},
            dataType: 'json',
            success: function(response){
                // Hide loading button
                $('#submittButton').show();
                $('#submittButton2').attr('hidden', true);
                
                try {
                    // Parse response if it's a string
                    if (typeof response === 'string') {
                        response = JSON.parse(response);
                    }
                    
                    if(response.status == 'success'){
                        // Display parcel information
                        displayParcelInfo(response.data);
                    } else {
                        // Display error message
                        console.error("Error response:", response);
                        alert("Parcel not found or error: " + (response.message || "Unknown error"));
                        $('#resultSection').html(`
                            <div class="block block-rounded border shadow-sm">
                                <div class="block-content block-content-full">
                                    <div class="alert alert-danger">
                                        <h4 class="text-center">Error: ${response.message || "Unable to process request"}</h4>
                                    </div>
                                </div>
                            </div>
                        `);
                    }
                } catch (e) {
                    console.error("JSON parsing error:", e, "Response:", response);
                    alert("Error processing response from server");
                    $('#resultSection').html(`
                        <div class="block block-rounded border shadow-sm">
                            <div class="block-content block-content-full">
                                <div class="alert alert-danger">
                                    <h4 class="text-center">Error: Could not process server response</h4>
                                </div>
                            </div>
                        </div>
                    `);
                }
            },
            error: function(xhr, status, error){
                // Hide loading button
                $('#submittButton').show();
                $('#submittButton2').attr('hidden', true);
                
                // Display error message
                console.error("AJAX error:", status, error, xhr.responseText);
                alert("Error connecting to server: " + error);
                $('#resultSection').html(`
                    <div class="block block-rounded border shadow-sm">
                        <div class="block-content block-content-full">
                            <div class="alert alert-danger">
                                <h4 class="text-center">Connection Error</h4>
                                <p>Could not connect to the server. Please try again.</p>
                            </div>
                        </div>
                    </div>
                `);
            }
        });
    }
    
    // Display parcel information
    function displayParcelInfo(parcel) {
        // Create HTML for parcel information
        var html = `
            <div class="block block-rounded border shadow-sm">
                <div class="block-header block-header-full">
                    <div>
                        <h3 class="block-title">Parcel #${parcel.reference_number}</h3>
                    </div>
                </div>
                <div class="block-content block-content-full">
                    <table class="table table-borderless table-striped">
                        <tbody>
                            <tr>
                                <td class="font-weight-bold">Reference Number:</td>
                                <td>${parcel.reference_number}</td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Sender:</td>
                                <td>${parcel.sender_name}</td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Recipient:</td>
                                <td>${parcel.recipient_name}</td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Status:</td>
                                <td>${getStatusText(parcel.status)}</td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <div class="row mt-3">
                        <div class="col-12 text-center">
                            <button type="button" class="btn btn-danger" onclick="cancelReturn(${parcel.id})">
                                <i class="fas fa-times"></i> Cancel Return
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Update the result section with parcel information
        $('#resultSection').html(html);
    }
    
    // Get status text from status code
    function getStatusText(status) {
        var statusArray = [
            "Item Accepted by Courier",
            "Collected",
            "Shipped",
            "In-Transit",
            "Arrived At Destination",
            "Out for Delivery",
            "Ready to Pickup",
            "Delivered",
            "Picked-up",
            "Unsuccessfull Delivery Attempt"
        ];
        
        return statusArray[status] || "Unknown";
    }
});

// Cancel return function
function cancelReturn(parcelId) {
    if(confirm("Are you sure you want to cancel the return for this parcel?")) {
        // Show processing indicator
        $('#resultSection').append('<div class="text-center mt-3" id="processing-indicator"><i class="fas fa-spinner fa-spin"></i> Processing your request...</div>');
        
        $.ajax({
            url: 'ajax.php?action=cancel_return',
            method: 'POST',
            data: {id: parcelId},
            dataType: 'json',
            success: function(response){
                // Remove processing indicator
                $('#processing-indicator').remove();
                
                try {
                    // Parse response if it's a string
                    if (typeof response === 'string') {
                        response = JSON.parse(response);
                    }
                    
                    if(response.status == 'success'){
                        alert("Return cancelled successfully!");
                        location.reload();
                    } else {
                        console.error("Error response:", response);
                        alert("Error: " + (response.message || "Unknown error occurred"));
                    }
                } catch (e) {
                    console.error("JSON parsing error:", e, "Response:", response);
                    alert("Error processing response from server");
                }
            },
            error: function(xhr, status, error){
                // Remove processing indicator
                $('#processing-indicator').remove();
                
                console.error("AJAX error:", status, error, xhr.responseText);
                alert("Error connecting to server: " + error);
            }
        });
    }
}
</script>
