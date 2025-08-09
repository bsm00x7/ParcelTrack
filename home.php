<?php include('db_connect.php') ?>
<?php
$twhere ="";
if($_SESSION['login_type'] != 1)
  $twhere = "  ";
?>
<!-- Info boxes -->
<?php if($_SESSION['login_type'] == 1): ?>
<div class="container-fluid">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="home-header">
          <h1 style="font-size: 1.8rem; margin-bottom: 0.5rem;">
            <div class="company-logo">
              <svg viewBox="0 0 24 24" fill="white">
                <path d="M3.5 13.5L8 18V14H14.1716L12.5858 15.5858C12.2107 15.9609 12 16.4696 12 17V23L20.5 13.5L12 4V10H8V6L3.5 13.5Z"/>
              </svg>
            </div>
            Welcome <?php echo $_SESSION['login_name'] ?>!
          </h1>
        </div>
      </div>
    </div>
  </div>

  <!-- Message Panel -->
  <div class="col-12 mb-3">
    <div class="message-panel">
      <div class="header">
        <h3>Messages</h3>
        <button class="btn btn-sm btn-primary" onclick="refreshMessages()">
          <i class="fas fa-sync-alt"></i> Refresh
        </button>
      </div>
      <div class="messages-container" id="messagesContainer">
        <!-- Messages will be loaded here dynamically -->
      </div>
      <form onsubmit="sendMessage(event)" class="message-input">
        <div class="input-group">
          <textarea class="form-control" id="messageText" rows="2" placeholder="Type your message here..."></textarea>
          <div class="input-group-append">
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-paper-plane"></i> Send
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <style>
          :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --accent-color: #4895ef;
            --success-color: #4cc9f0;
          }
          
          .home-stats .small-box {
            border-radius: 15px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.1);
            background: white;
            border: none;
            overflow: hidden;
            position: relative;
          }
          
          .home-stats .small-box:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
            opacity: 0;
            transition: all 0.3s ease;
          }
          
          .home-stats .small-box:hover:before {
            opacity: 0.1;
          }
          
          .home-stats .small-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(67, 97, 238, 0.15);
          }
          
          .home-stats .small-box .inner {
            padding: 20px;
          }
          
          .home-stats .small-box h3 {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--primary-color);
            margin: 0;
            padding: 0;
          }
          
          .home-stats .small-box p {
            color: #6c757d;
            font-size: 1rem;
            margin-top: 5px;
          }
          
          .home-stats .small-box .icon {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 2rem;  /* Reduced from 2.5rem */
            color: var(--primary-color);
            opacity: 0.4;
            transition: all 0.5s ease;
          }

          .home-stats .small-box:hover .icon {
            transform: scale(1.1) rotate(5deg);  /* Reduced from scale(1.2) */
            opacity: 0.8;
            color: var(--accent-color);
            filter: drop-shadow(0 0 8px rgba(67, 97, 238, 0.3));
          }

          .home-stats .small-box:nth-child(1) .icon { color: #4361ee; }
          .home-stats .small-box:nth-child(2) .icon { color: #3f37c9; }
          .home-stats .small-box:nth-child(3) .icon { color: #4895ef; }

          @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
          }

          .home-stats .small-box .icon i {
            animation: float 3s ease-in-out infinite;
          }

          .home-stats .small-box:hover .icon i {
            animation: none;
            transform: scale(1.2);
            transition: transform 0.3s ease;
          }

          /* Status box specific styles */
          .status-box .icon i {
            animation: pulse 2s ease-in-out infinite;
          }

          @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }  /* Reduced from 1.1 */
            100% { transform: scale(1); }
          }

          /* Status-specific colors */
          .status-0 .icon { color: #4361ee !important; } /* Accepted */
          .status-1 .icon { color: #3f37c9 !important; } /* Collected */
          .status-2 .icon { color: #4895ef !important; } /* Shipped */
          .status-3 .icon { color: #4cc9f0 !important; } /* In-Transit */
          .status-4 .icon { color: #3a0ca3 !important; } /* Arrived */
          .status-5 .icon { color: #7209b7 !important; } /* Out for Delivery */
          .status-6 .icon { color: #f72585 !important; } /* Ready to Pickup */
          .status-7 .icon { color: #4CAF50 !important; } /* Delivered */
          .status-8 .icon { color: #560bad !important; } /* Picked-up */
          .status-9 .icon { color: #d00000 !important; } /* Unsuccessful */

          /* Status box hover effects */
          .status-box:hover .icon {
            transform: scale(1.1) rotate(0deg) !important;  /* Reduced from 1.2 */
            filter: drop-shadow(0 0 10px currentColor);
          }
          
          .home-header {
            margin-bottom: 30px;
            padding: 30px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
            border-radius: 15px;
            color: white;
            position: relative;
            overflow: hidden;
          }
          
          .home-header:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Cpath fill='%23ffffff' fill-opacity='0.1' d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z'%3E%3C/path%3E%3C/svg%3E");
          }
          
          .home-header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
            display: flex;
            align-items: center;
            position: relative;
            z-index: 1;
          }
          
          .company-logo {
            margin-right: 15px;
          }
          
          .company-logo svg {
            width: 40px;
            height: 40px;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
          }

          /* Message Panel Styles */
          .message-panel {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            margin-top: 30px;
          }
          .message-panel .header {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
          }
          .message-panel .header h3 {
            margin: 0;
            color: var(--primary-color);
            font-size: 1.2rem;
          }
          .messages-container {
            max-height: 300px;
            overflow-y: auto;
            padding: 20px;
          }
          .message {
            margin-bottom: 15px;
            padding: 10px 15px;
            border-radius: 8px;
            background: #f8f9fa;
          }
          .message .sender {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 5px;
          }
          .message .time {
            font-size: 0.8rem;
            color: #6c757d;
          }
          .message-input {
            padding: 20px;
            border-top: 1px solid #eee;
          }
          .message-input textarea {
            border-radius: 8px;
            resize: none;
          }
        </style>
        
        <div class="row home-stats">
          <div class="col-12 col-sm-6 col-md-4">
            <div class="small-box">
              <div class="inner">
                <h3><?php echo $conn->query("SELECT * FROM branches")->num_rows; ?></h3>
                <p>Total Branches</p>
              </div>
              <div class="icon">
                <i class="fa fa-building"></i>
              </div>
            </div>
          </div>
          <div class="col-12 col-sm-6 col-md-4">
            <div class="small-box">
              <div class="inner">
                <h3><?php echo $conn->query("SELECT * FROM parcels")->num_rows; ?></h3>
                <p>Coulis Totales</p>
              </div>
              <div class="icon">
                <i class="fa fa-boxes"></i>
              </div>
            </div>
          </div>
          <div class="col-12 col-sm-6 col-md-4">
            <div class="small-box">
              <div class="inner">
                <h3><?php echo $conn->query("SELECT * FROM users where type != 1")->num_rows; ?></h3>
                <p>Utilisateurs</p>
              </div>
              <div class="icon">
                <i class="fa fa-users"></i>
              </div>
            </div>
          </div>
          <hr>
          <?php 
            $status_arr = array("Item Accepted by Courier","Collected","Shipped","In-Transit","Arrived At Destination","Out for Delivery","Ready to Pickup","Delivered","Picked-up","Unsuccessfull Delivery Attempt");
            foreach($status_arr as $k =>$v):
          ?>
          <div class="col-12 col-sm-6 col-md-4">
            <div class="small-box status-box status-<?php echo $k; ?>">
              <div class="inner">
                <h3><?php echo $conn->query("SELECT * FROM parcels where status = {$k} ")->num_rows; ?></h3>
                <p><?php echo $v ?></p>
              </div>
              <div class="icon">
                <?php if($k == 0): ?>
                  <i class="fas fa-inbox"></i>
                <?php elseif($k == 1): ?>
                  <i class="fas fa-hand-holding-box"></i>
                <?php elseif($k == 2): ?>
                  <i class="fas fa-shipping-fast"></i>
                <?php elseif($k == 3): ?>
                  <i class="fas fa-truck"></i>
                <?php elseif($k == 4): ?>
                  <i class="fas fa-warehouse"></i>
                <?php elseif($k == 5): ?>
                  <i class="fas fa-truck-loading"></i>
                <?php elseif($k == 6): ?>
                  <i class="fas fa-box"></i>
                <?php elseif($k == 7): ?>
                  <i class="fas fa-check-circle"></i>
                <?php elseif($k == 8): ?>
                  <i class="fas fa-hand-holding"></i>
                <?php else: ?>
                  <i class="fas fa-times-circle"></i>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
          <hr>
          <!-- Subcontracting Dashboard Section -->
          <div class="col-12">
            <h4 class="mb-4">Subcontracting Overview</h4>
            <div class="row stats-container">
              <div class="col-md-4">
                <div class="small-box summary-box">
                  <div class="inner">
                    <h3>0</h3>
                    <p>Ready Pickups</p>
                  </div>
                  <div class="icon">
                    <i class="fas fa-box"></i>
                  </div>
                </div>
              </div>

              <div class="col-md-4">
                <div class="small-box summary-box">
                  <div class="inner">
                    <h3>0</h3>
                    <p>In Delivery</p>
                  </div>
                  <div class="icon">
                    <i class="fas fa-truck"></i>
                  </div>
                </div>
              </div>

              <div class="col-md-4">
                <div class="small-box summary-box">
                  <div class="inner">
                    <h3>0</h3>
                    <p>Returns</p>
                  </div>
                  <div class="icon">
                    <i class="fas fa-undo"></i>
                  </div>
                </div>
              </div>
            </div>

            <div class="section-divider"></div>

            <h5 class="mb-3">Detailed Parcel Status</h5>
            <div class="row">
              <div class="col-md-4">
                <div class="small-box status-box">
                  <div class="inner">
                    <h3>0</h3>
                    <p>Prepared Parcels</p>
                    <div class="status-details">0 Ready • 0 In Preparation</div>
                  </div>
                  <div class="icon">
                    <i class="fas fa-warehouse"></i>
                  </div>
                </div>
              </div>

              <div class="col-md-4">
                <div class="small-box status-box">
                  <div class="inner">
                    <h3>0</h3>
                    <p>In Delivery</p>
                    <div class="status-details">0 Parcels</div>
                  </div>
                  <div class="icon">
                    <i class="fas fa-shipping-fast"></i>
                  </div>
                </div>
              </div>

              <div class="col-md-4">
                <div class="small-box status-box">
                  <div class="inner">
                    <h3>0</h3>
                    <p>Delivered Parcels</p>
                    <div class="status-details">0 Parcels</div>
                  </div>
                  <div class="icon">
                    <i class="fas fa-check-circle"></i>
                  </div>
                </div>
              </div>

              <div class="col-md-4">
                <div class="small-box status-box">
                  <div class="inner">
                    <h3>0</h3>
                    <p>Returns</p>
                    <div class="status-details">0 Parcels</div>
                  </div>
                  <div class="icon">
                    <i class="fas fa-home"></i>
                  </div>
                </div>
              </div>

              <div class="col-md-4">
                <div class="small-box status-box">
                  <div class="inner">
                    <h3>0</h3>
                    <p>Returned Parcels</p>
                    <div class="status-details">0 Parcels</div>
                  </div>
                  <div class="icon">
                    <i class="fas fa-times-circle"></i>
                  </div>
                </div>
              </div>

              <div class="col-md-4">
                <div class="small-box status-box">
                  <div class="inner">
                    <h3>0</h3>
                    <p>Cancelled Parcels</p>
                    <div class="status-details">0 Parcels</div>
                  </div>
                  <div class="icon">
                    <i class="fas fa-ban"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- End Subcontracting Section -->
        </div>
      </div>
    </div>
  </div>
<?php else: ?>
<div class="col-12">
  <div class="card">
    <div class="card-body">
      <div class="home-header">
        <h1 style="font-size: 1.8rem; margin-bottom: 0.5rem;">
          <div class="company-logo">
            <svg viewBox="0 0 24 24" fill="white">
              <path d="M3.5 13.5L8 18V14H14.1716L12.5858 15.5858C12.2107 15.9609 12 16.4696 12 17V23L20.5 13.5L12 4V10H8V6L3.5 13.5Z"/>
            </svg>
          </div>
          Welcome <?php echo $_SESSION['login_name'] ?>!
        </h1>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<script>
function refreshMessages() {
  $.ajax({
    url: 'ajax.php?action=get_messages',
    method: 'GET',
    success: function(response) {
      if(response) {
        $('#messagesContainer').html(response);
        $('#messagesContainer').scrollTop($('#messagesContainer')[0].scrollHeight);
      }
    }
  });
}

function sendMessage(e) {
  e.preventDefault();
  var message = $('#messageText').val();
  if(message.trim() === '') return;

  start_load();
  $.ajax({
    url: 'ajax.php?action=send_message',
    method: 'POST',
    data: {message: message},
    success: function(response) {
      if(response == 1) {
        $('#messageText').val('');
        refreshMessages();
        alert_toast("Message sent successfully", 'success');
      } else {
        alert_toast("An error occurred", 'error');
      }
      end_load();
    }
  });
}

function deleteMessage(id) {
  _conf("Are you sure to delete this message?", "confirmDeleteMessage", [id]);
  return false; // Prevent default action
}

function confirmDeleteMessage(id) {
  start_load();
  $.ajax({
    url: 'ajax.php?action=delete_message',
    method: 'POST',
    data: {id: id},
    success: function(response) {
      if(response == 1) {
        $('#confirm_modal').modal('hide');
        // Remove the specific message element
        $(`.message[data-id="${id}"]`).fadeOut(300, function() {
          $(this).remove();
        });
        alert_toast("Message deleted successfully", 'success');
      } else {
        alert_toast("An error occurred", 'error');
      }
      end_load();
    },
    error: function() {
      alert_toast("An error occurred", 'error');
      end_load();
    }
  });
  return false; // Prevent form submission
}

// Load messages on page load
$(document).ready(function() {
  refreshMessages();
  // Refresh messages every 30 seconds
  setInterval(refreshMessages, 30000);
});
</script>
