<?php
ob_start();
date_default_timezone_set("Asia/Manila");

include 'db_connect.php';
$action = $_GET['action'];
include 'admin_class.php';
$crud = new Action();
if($action == 'login'){
	$login = $crud->login();
	if($login)
		echo $login;
}
if($action == 'login2'){
	$login = $crud->login2();
	if($login)
		echo $login;
}
if($action == 'logout'){
	$logout = $crud->logout();
	if($logout)
		echo $logout;
}
if($action == 'logout2'){
	$logout = $crud->logout2();
	if($logout)
		echo $logout;
}

if($action == 'signup'){
	$save = $crud->signup();
	if($save)
		echo $save;
}
if($action == 'save_user'){
	$save = $crud->save_user();
	if($save)
		echo $save;
}
if($action == 'update_user'){
	$save = $crud->update_user();
	if($save)
		echo $save;
}
if($action == 'delete_user'){
	$save = $crud->delete_user();
	if($save)
		echo $save;
}
if($action == 'save_branch'){
	$save = $crud->save_branch();
	if($save)
		echo $save;
}
if($action == 'delete_branch'){
	$save = $crud->delete_branch();
	if($save)
		echo $save;
}
if($action == 'save_parcel'){
	$save = $crud->save_parcel();
	if($save)
		echo $save;
}
if($action == 'delete_parcel'){
	$save = $crud->delete_parcel();
	if($save)
		echo $save;
}
if($action == 'update_parcel'){
	$save = $crud->update_parcel();
	if($save)
		echo $save;
}
if($action == 'get_parcel_heistory'){
	$get = $crud->get_parcel_heistory();
	if($get)
		echo $get;
}

if($action == 'get_report'){
	$get = $crud->get_report();
	if($get)
		echo $get;
}

// Added vehicle related actions
if($action == 'save_vehicle'){
	$save = $crud->save_vehicle();
	if($save)
		echo $save;
}
if($action == 'delete_vehicle'){
	$save = $crud->delete_vehicle();
	if($save)
		echo $save;
}

// Added logs related actions
if($action == 'get_logs'){
	$logs = $crud->get_logs();
	if($logs)
		echo $logs;
}

// Added message related actions
if($action == "get_messages"){
    $query = "SELECT m.*, CONCAT(u.firstname, ' ', u.lastname) as sender_name 
              FROM messages m 
              LEFT JOIN users u ON u.id = m.sender_id 
              ORDER BY m.created_at DESC LIMIT 50";
    $messages = $conn->query($query);
    
    if(!$messages) {
        die("Error fetching messages: " . $conn->error);
    }
    
    while($row = $messages->fetch_assoc()):
        $created = new DateTime($row['created_at']);
        $now = new DateTime();
        $interval = $created->diff($now);
        if($interval->d > 0) {
            $time = $interval->d . " days ago";
        } elseif($interval->h > 0) {
            $time = $interval->h . " hours ago";
        } elseif($interval->i > 0) {
            $time = $interval->i . " minutes ago";
        } else {
            $time = "Just now";
        }
?>
        <div class="message" data-id="<?php echo htmlspecialchars($row['id']) ?>">
            <div class="d-flex justify-content-between">
                <div class="sender"><?php echo htmlspecialchars($row['sender_name']) ?></div>
                <?php if(isset($_SESSION['login_id']) && ($_SESSION['login_id'] == $row['sender_id'] || (isset($_SESSION['login_type']) && $_SESSION['login_type'] == 1))): ?>
                <div class="actions">
                    <a href="#" onclick="deleteMessage(<?php echo htmlspecialchars($row['id']) ?>)" class="text-danger">
                        <i class="fas fa-trash"></i>
                    </a>
                </div>
                <?php endif; ?>
            </div>
            <div class="message-text"><?php echo nl2br(htmlspecialchars($row['message'])) ?></div>
            <div class="time"><?php echo htmlspecialchars($time) ?></div>
        </div>
<?php
    endwhile;
    exit;
}

if($action == "send_message"){
    if(!isset($_SESSION['login_id'])) {
        die("Not logged in");
    }
    $message = $conn->real_escape_string($_POST['message']);
    $sender_id = (int)$_SESSION['login_id'];
    $insert = $conn->query("INSERT INTO messages (sender_id, message, created_at) VALUES ($sender_id, '$message', NOW())");
    if($insert){
        echo 1;
    } else {
        echo "Error: " . $conn->error;
    }
    exit;
}

if($action == "delete_message"){
    if(!isset($_SESSION['login_id'])) {
        die("Not logged in");
    }
    $id = (int)$_POST['id'];
    // Only allow users to delete their own messages or admin to delete any message
    $condition = isset($_SESSION['login_type']) && $_SESSION['login_type'] == 1 ? "" : " AND sender_id = " . (int)$_SESSION['login_id'];
    $delete = $conn->query("DELETE FROM messages WHERE id = $id $condition");
    if($delete){
        echo 1;
    } else {
        echo "Error: " . $conn->error;
    }
    exit;
}

if($action == "get_cities"){
    if(isset($_POST['state_id']) && !empty($_POST['state_id'])){
        $state_id = (int)$_POST['state_id'];
        $cities = $conn->query("SELECT * FROM cities WHERE state_id = $state_id ORDER BY name ASC");
        $result = array();
        if($cities->num_rows > 0){
            while($row = $cities->fetch_assoc()){
                $result[] = array(
                    'id' => $row['id'],
                    'name' => $row['name']
                );
            }
        }
        header('Content-Type: application/json');
        echo json_encode($result);
    }
    exit;
}

if($action == "load_cities"){
    if(isset($_POST['state_id']) && !empty($_POST['state_id'])){
        $state_id = (int)$_POST['state_id'];
        $cities = $conn->query("SELECT * FROM cities WHERE state_id = $state_id ORDER BY name ASC");
        $output = '<option value="">---------</option>';
        while($row = $cities->fetch_assoc()){
            $output .= '<option value="'.$row['id'].'">'.$row['name'].'</option>';
        }
        echo $output;
    }
    exit;
}

if($action == "save_client"){
    // Begin transaction
    $conn->begin_transaction();
    try {
        // Save user info first
        $user_data = "";
        $meta_data = "";
        $fees_data = "";
        $user_fields = array('firstname', 'lastname', 'email', 'password', 'username', 'contact', 'address');
        $meta_fields = array('marker', 'company_name', 'tax_number', 'contact_person', 'state', 'city', 'mail', 
                            'rib', 'bank_name', 'beneficiary_name', 'max_weight', 'dashboard_type', 
                            'withdraw_3_percent', 'preferred_payment_methods', 'delivery_check', 'relay_points');
        $fee_fields = array('hd_fee', 'return_hd_fee', 'hd_extra_fees', 'pudo_fee', 'return_pudo_fee');
        
        // Process user data
        foreach($_POST as $k => $v){
            if(in_array($k, $user_fields)){
                if($k == 'password' && !empty($v)){
                    $v = md5($v);
                }
                if(empty($user_data)){
                    $user_data .= " $k='$v' ";
                }else{
                    $user_data .= ", $k='$v' ";
                }
            }
            
            // Process meta data
            if(in_array($k, $meta_fields)){
                if(empty($meta_data)){
                    $meta_data .= " $k='$v' ";
                }else{
                    $meta_data .= ", $k='$v' ";
                }
            }
            
            // Process fees data
            if(in_array($k, $fee_fields)){
                if(empty($fees_data)){
                    $fees_data .= " $k='$v' ";
                }else{
                    $fees_data .= ", $k='$v' ";
                }
            }
        }
        
        // Set client type
        $user_data .= ", type='2' ";
        
        if(empty($_POST['id'])){
            // Insert new client
            $sql = "INSERT INTO users SET $user_data";
            $save = $conn->query($sql);
            if($save){
                $user_id = $conn->insert_id;
                
                // Insert client meta data
                if(!empty($meta_data)){
                    $sql = "INSERT INTO client_meta SET user_id='$user_id', $meta_data";
                    $conn->query($sql);
                }
                
                // Create client fee entry
                if(!empty($fees_data)){
                    $sql = "INSERT INTO client_fees SET user_id='$user_id', $fees_data, date_created=NOW()";
                    $conn->query($sql);
                } else {
                    $conn->query("INSERT INTO client_fees(user_id, date_created) VALUES('$user_id', NOW())");
                }
                
                $conn->commit();
                echo 1;
            } else {
                throw new Exception("Error creating client user");
            }
        } else {
            // Update existing client
            $id = $_POST['id'];
            
            // Update user info
            $sql = "UPDATE users SET $user_data WHERE id = $id";
            $save = $conn->query($sql);
            
            // Update or insert client meta
            $check = $conn->query("SELECT * FROM client_meta WHERE user_id = $id");
            if($check->num_rows > 0){
                $conn->query("UPDATE client_meta SET $meta_data WHERE user_id = $id");
            } else {
                $conn->query("INSERT INTO client_meta SET user_id='$id', $meta_data");
            }
            
            // Update or create client fee entry
            $check_fees = $conn->query("SELECT * FROM client_fees WHERE user_id = $id");
            if($check_fees->num_rows > 0 && !empty($fees_data)){
                $conn->query("UPDATE client_fees SET $fees_data WHERE user_id = $id");
            } elseif(!empty($fees_data)) {
                $conn->query("INSERT INTO client_fees SET user_id='$id', $fees_data, date_created=NOW()");
            } elseif($check_fees->num_rows == 0) {
                $conn->query("INSERT INTO client_fees(user_id, date_created) VALUES('$id', NOW())");
            }
            
            $conn->commit();
            echo 1;
        }
    } catch (Exception $e) {
        $conn->rollback();
        echo "Error: " . $e->getMessage();
    }
    exit;
}

if($action == "delete_client"){
    if(!isset($_SESSION['login_type']) || $_SESSION['login_type'] != 1){
        echo "Unauthorized";
        exit;
    }
    
    // Begin transaction
    $conn->begin_transaction();
    try {
        $id = $_POST['id'];
        
        // Delete associated records in child tables
        $conn->query("DELETE FROM client_meta WHERE user_id = $id");
        $conn->query("DELETE FROM client_fees WHERE user_id = $id");
        
        // Set client_id to NULL in parcels table instead of deleting
        $conn->query("UPDATE parcels SET client_id = NULL WHERE client_id = $id");
        
        // Finally delete the user
        $delete = $conn->query("DELETE FROM users WHERE id = $id AND type = 2");
        
        if($delete){
            $conn->commit();
            echo 1;
        } else {
            throw new Exception("Failed to delete client");
        }
    } catch (Exception $e) {
        $conn->rollback();
        echo "Error: " . $e->getMessage();
    }
    exit;
}

if($action == "save_transaction"){
    // Begin transaction
    $conn->begin_transaction();
    try {
        // Validation des champs obligatoires côté serveur
        $required_fields = array('client_id', 'sender_name', 'sender_address', 'sender_contact', 
                                'receiver_name', 'receiver_address', 'receiver_contact',
                                'sender_state_id', 'sender_city_id', 'receiver_state_id', 'receiver_city_id');
        
        foreach($required_fields as $field) {
            if(!isset($_POST[$field]) || empty($_POST[$field])) {
                throw new Exception("Le champ '$field' est obligatoire");
            }
        }
        
        // Generate reference number if not provided
        if(empty($_POST['reference_number'])) {
            $_POST['reference_number'] = 'TRN-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
        }
        
        $data = "";
        foreach($_POST as $k => $v){
            if(!in_array($k, array('id')) && !is_numeric($k)){
                if(!empty($v) || in_array($k, $required_fields)){ // Include non-empty and required values
                    if(empty($data)){
                        $data .= " $k='".($conn->real_escape_string($v))."' ";
                    }else{
                        $data .= ", $k='".($conn->real_escape_string($v))."' ";
                    }
                }
            }
        }

        $data .= ", status='0', date_created=NOW() ";
        
        // Insert into transactions table
        $sql = "INSERT INTO transactions SET $data";
        $save = $conn->query($sql);
        
        if($save){
            $transaction_id = $conn->insert_id;
            
            // Add log entry
            $user_id = isset($_SESSION['login_id']) ? $_SESSION['login_id'] : 0;
            $log_sql = "INSERT INTO logs (user_id, log_type, log_action, log_details, log_timestamp) 
                        VALUES ($user_id, 'transaction', 'New transaction created', 'Transaction #$transaction_id created', NOW())";
            
            $conn->query($log_sql);
            
            $conn->commit();
            echo 1;
        } else {
            throw new Exception("Échec de l'enregistrement de la transaction: " . $conn->error);
        }
    } catch (Exception $e) {
        $conn->rollback();
        echo "Error: " . $e->getMessage();
    }
    exit;
}

if($action == "get_parcel_info"){
    // Check if parcel ID is provided
    if(!isset($_POST['id']) || empty($_POST['id'])){
        echo json_encode(array('status' => 'error', 'message' => 'Parcel ID is required'));
        exit;
    }
      $parcel_id = $conn->real_escape_string($_POST['id']);
    
    // Try multiple ways to find the parcel
    $found = false;
    
    // 1. First, try by exact ID match if the input is numeric
    if(is_numeric($parcel_id)) {
        $sql = "SELECT p.* FROM parcels p WHERE p.id = '$parcel_id'";
        $result = $conn->query($sql);
        if($result && $result->num_rows > 0) {
            $found = true;
        }
    }
    
    // 2. If not found or not numeric, try by exact reference number
    if(!$found) {
        $sql = "SELECT p.* FROM parcels p WHERE p.reference_number = '$parcel_id'";
        $result = $conn->query($sql);
        if($result && $result->num_rows > 0) {
            $found = true;
        }
    }
      // 3. Try by reference number without any non-numeric characters
    if(!$found) {
        // Clean the input - remove all non-numeric characters
        $clean_id = preg_replace("/[^0-9]/", "", $parcel_id);
        if(!empty($clean_id)) {
            $sql = "SELECT p.* FROM parcels p WHERE p.reference_number = '$clean_id' OR REPLACE(REPLACE(REPLACE(p.reference_number, '-', ''), ' ', ''), '_', '') = '$clean_id'";
            $result = $conn->query($sql);
            if($result && $result->num_rows > 0) {
                $found = true;
            }
        }
    }
    
    // 4. Try a LIKE search on reference_number as a last resort
    if(!$found) {
        $sql = "SELECT p.* FROM parcels p WHERE p.reference_number LIKE '%$parcel_id%'";
        $result = $conn->query($sql);
        if($result && $result->num_rows > 0) {
            $found = true;
        }
    }
    
    if($found){
        $parcel = $result->fetch_assoc();
        
        // Check if the parcel is eligible for return cancellation
        // Only parcels with status 9 (Unsuccessful Delivery Attempt) or specific return flags can be cancelled
        if($parcel['status'] == 9 || $parcel['is_return'] == 1){
            echo json_encode(array('status' => 'success', 'data' => $parcel));
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'This parcel is not eligible for return cancellation'));
        }
    } else {
        echo json_encode(array('status' => 'error', 'message' => 'Parcel not found'));
    }
    exit;
}

if($action == "get_client_parcels"){
    // Check if client ID is provided
    if(!isset($_POST['client_id']) || empty($_POST['client_id'])){
        echo json_encode(array('status' => 'error', 'message' => 'Client ID is required'));
        exit;
    }
    
    $client_id = (int)$_POST['client_id'];
    
    // Get parcels for this client that are eligible for return cancellation (status 9 or is_return=1)
    $sql = "SELECT id, reference_number, recipient_name, status, is_return 
            FROM parcels 
            WHERE client_id = $client_id 
            AND (status = 9 OR is_return = 1) 
            ORDER BY date_created DESC";
    
    $result = $conn->query($sql);
    
    if($result){
        $parcels = array();
        while($row = $result->fetch_assoc()){
            $parcels[] = $row;
        }
        echo json_encode(array('status' => 'success', 'data' => $parcels));
    } else {
        echo json_encode(array('status' => 'error', 'message' => 'Failed to fetch parcels: '.$conn->error));
    }
    
    exit;
}

if($action == "cancel_return"){
    // Check if parcel ID is provided
    if(!isset($_POST['id']) || empty($_POST['id'])){
        echo json_encode(array('status' => 'error', 'message' => 'Parcel ID is required'));
        exit;
    }
    
    $parcel_id = (int)$_POST['id'];
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // First, check if parcel exists and is eligible for return cancellation
        $sql = "SELECT * FROM parcels WHERE id = $parcel_id";
        $result = $conn->query($sql);
        
        if($result->num_rows == 0){
            throw new Exception("Parcel not found");
        }
        
        $parcel = $result->fetch_assoc();
        
        // Check if the parcel is eligible for return cancellation
        if($parcel['status'] != 9 && $parcel['is_return'] != 1){
            throw new Exception("This parcel is not eligible for return cancellation");
        }
        
        // Update the parcel status
        $sql = "UPDATE parcels SET 
                is_return = 0,
                status = 4 
                WHERE id = $parcel_id";
        
        if(!$conn->query($sql)){
            throw new Exception("Failed to update parcel: " . $conn->error);
        }
        
        // Log the action
        $user_id = isset($_SESSION['login_id']) ? $_SESSION['login_id'] : 0;
        $log_sql = "INSERT INTO system_logs (user_id, action, target, details, log_date) 
                    VALUES ($user_id, 'cancel_return', 'parcels', 'Return cancelled for parcel #$parcel_id', NOW())";
        
        $conn->query($log_sql);
        
        // Add a new track record entry
        $track_sql = "INSERT INTO parcel_tracks (parcel_id, status, created_at, user_id, notes) 
                      VALUES ($parcel_id, 4, NOW(), $user_id, 'Return cancelled by ".($_SESSION['login_name'] ?? 'user')."')";
        
        $conn->query($track_sql);
        
        // Commit transaction
        $conn->commit();
        
        // Return success response
        echo json_encode(array('status' => 'success', 'message' => 'Return cancelled successfully'));
        
    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        echo json_encode(array('status' => 'error', 'message' => $e->getMessage()));
    }
    
    exit;
}

ob_end_flush();
?>
