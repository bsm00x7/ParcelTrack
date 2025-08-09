<?php
// Client controller file - manages client operations

class ClientController {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function getClientList() {
        return $this->conn->query("SELECT u.*, cm.marker, cm.company_name, cm.tax_number, cm.contact_person, cm.state, cm.city, cm.mail, cm.relay_points 
                              FROM users u 
                              LEFT JOIN client_meta cm ON u.id = cm.user_id
                              WHERE u.type = 2 ORDER BY u.firstname");
    }
    
    public function getClientById($id) {
        return $this->conn->query("SELECT u.*, cm.marker, cm.company_name, cm.tax_number, cm.contact_person, 
                               cm.state, cm.city, cm.mail, cm.rib, cm.bank_name, cm.beneficiary_name, 
                               cm.max_weight, cm.dashboard_type, cm.withdraw_3_percent, 
                               cm.preferred_payment_methods, cm.delivery_check, cm.relay_points
                               FROM users u 
                               LEFT JOIN client_meta cm ON u.id = cm.user_id
                               WHERE u.id = $id AND u.type = 2");
    }
    
    public function getClientTransactions($id) {
        return $this->conn->query("SELECT t.*, 
                               s1.name as sender_state, 
                               s2.name as receiver_state,
                               c1.name as sender_city,
                               c2.name as receiver_city
                        FROM transactions t 
                        LEFT JOIN states s1 ON t.sender_state_id = s1.id
                        LEFT JOIN states s2 ON t.receiver_state_id = s2.id
                        LEFT JOIN cities c1 ON t.sender_city_id = c1.id
                        LEFT JOIN cities c2 ON t.receiver_city_id = c2.id
                        WHERE t.client_id = $id
                        ORDER BY t.date_created DESC");
    }
    
    public function getClientStats($id) {
        $stats = array();
        
        $stats['total'] = $this->conn->query("SELECT COUNT(*) as total FROM transactions WHERE client_id = $id")->fetch_assoc()['total'];
        $stats['pending'] = $this->conn->query("SELECT COUNT(*) as count FROM transactions WHERE client_id = $id AND status = 0")->fetch_assoc()['count'];
        $stats['processed'] = $this->conn->query("SELECT COUNT(*) as count FROM transactions WHERE client_id = $id AND status = 1")->fetch_assoc()['count'];
        $stats['completed'] = $this->conn->query("SELECT COUNT(*) as count FROM transactions WHERE client_id = $id AND status = 2")->fetch_assoc()['count'];
        
        return $stats;
    }
    
    public function saveClient($post_data) {
        // Begin transaction
        $this->conn->begin_transaction();
        try {
            // Process user data
            $user_data = "";
            $meta_data = "";
            $user_fields = array('firstname', 'lastname', 'email', 'password', 'username', 'contact', 'address');
            $meta_fields = array('marker', 'company_name', 'tax_number', 'contact_person', 'state', 'city', 'mail', 
                                'rib', 'bank_name', 'beneficiary_name', 'max_weight', 'dashboard_type', 
                                'withdraw_3_percent', 'preferred_payment_methods', 'delivery_check', 'relay_points');
            
            // Process user data
            foreach($post_data as $k => $v){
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
            }
            
            // Set client type
            $user_data .= ", type='2' ";
            
            if(empty($post_data['id'])){
                // Insert new client
                $sql = "INSERT INTO users SET $user_data";
                $save = $this->conn->query($sql);
                if($save){
                    $user_id = $this->conn->insert_id;
                    
                    // Insert client meta data
                    if(!empty($meta_data)){
                        $sql = "INSERT INTO client_meta SET user_id='$user_id', $meta_data";
                        $this->conn->query($sql);
                    }
                    
                    // Create client fee entry
                    $this->conn->query("INSERT INTO client_fees(user_id, date_created) VALUES('$user_id', NOW())");
                    
                    $this->conn->commit();
                    return 1;
                } else {
                    throw new Exception("Error creating client user");
                }
            } else {
                // Update existing client
                $id = $post_data['id'];
                
                // Update user info
                $sql = "UPDATE users SET $user_data WHERE id = $id";
                $save = $this->conn->query($sql);
                
                // Update or insert client meta
                $check = $this->conn->query("SELECT * FROM client_meta WHERE user_id = $id");
                if($check->num_rows > 0){
                    $this->conn->query("UPDATE client_meta SET $meta_data WHERE user_id = $id");
                } else {
                    $this->conn->query("INSERT INTO client_meta SET user_id='$id', $meta_data");
                }
                
                // Ensure client fee entry exists
                $check_fees = $this->conn->query("SELECT * FROM client_fees WHERE user_id = $id");
                if($check_fees->num_rows == 0){
                    $this->conn->query("INSERT INTO client_fees(user_id, date_created) VALUES('$id', NOW())");
                }
                
                $this->conn->commit();
                return 1;
            }
        } catch (Exception $e) {
            $this->conn->rollback();
            return "Error: " . $e->getMessage();
        }
    }
    
    public function deleteClient($id) {
        // Begin transaction
        $this->conn->begin_transaction();
        try {
            // Delete associated records in child tables
            $this->conn->query("DELETE FROM client_meta WHERE user_id = $id");
            $this->conn->query("DELETE FROM client_fees WHERE user_id = $id");
            
            // Set client_id to NULL in parcels table instead of deleting
            $this->conn->query("UPDATE parcels SET client_id = NULL WHERE client_id = $id");
            $this->conn->query("UPDATE transactions SET client_id = NULL WHERE client_id = $id");
            
            // Finally delete the user
            $delete = $this->conn->query("DELETE FROM users WHERE id = $id AND type = 2");
            
            if($delete){
                $this->conn->commit();
                return 1;
            } else {
                throw new Exception("Failed to delete client");
            }
        } catch (Exception $e) {
            $this->conn->rollback();
            return "Error: " . $e->getMessage();
        }
    }
}
