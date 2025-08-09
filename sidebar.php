<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <link rel="stylesheet" href="assets/css/style.css">
  <a href="./" class="brand-link">
    <svg class="brand-image" viewBox="0 0 24 24" fill="white">
      <path d="M3.5 13.5L8 18V14H14.1716L12.5858 15.5858C12.2107 15.9609 12 16.4696 12 17V23L20.5 13.5L12 4V10H8V6L3.5 13.5Z"/>
    </svg>
    <span class="brand-text">Flash Express</span>
  </a>

  <!-- Sidebar with increased top spacing -->
  <div class="sidebar">
    <!-- Empty div for additional top spacing -->
    <div style="height: 10px;"></div>
    
    <!-- Sidebar Menu -->
    <nav class="mt-4">
      <ul class="nav nav-pills nav-sidebar flex-column nav-flat" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-header">DASHBOARD</li>
        <li class="nav-item">
          <a href="./" class="nav-link nav-home">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>
        
        <li class="nav-item">
          <a href="#" class="nav-link nav-paperasse">
            <i class="nav-icon fas fa-file-alt"></i>
            <p>
              Paperasse
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="./index.php?page=manifests" class="nav-link nav-manifests tree-item">
                <i class="fas fa-angle-right nav-icon"></i>
                <p>Manifests</p>
              </a>
            </li>
          </ul>
        </li>
        
        <li class="nav-item">          <a href="#" class="nav-link nav-transactions">
            <i class="nav-icon fas fa-exchange-alt"></i>
            <p>
              Transactions
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="./index.php?page=new_transaction" class="nav-link nav-new_transaction tree-item">
                <i class="fas fa-angle-right nav-icon"></i>
                <p>Add New</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="./index.php?page=transactions" class="nav-link nav-transactions_list tree-item">
                <i class="fas fa-angle-right nav-icon"></i>
                <p>List</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="./index.php?page=transaction_cancel_return" class="nav-link nav-transaction_cancel_return tree-item">
                <i class="fas fa-reply-all nav-icon"></i>
                <span class="nav-main-link-name">Cancel Return</span>
              </a>
            </li>
          </ul>
        </li>
        
        <!-- Guide link with improved styling -->
        <li class="nav-item nav-item-guide">
          <a class="nav-link nav-guide-link" href="./index.php?page=guide">
            <i class="nav-icon fas fa-book"></i>
            <p>
              <span class="nav-main-link-name">Guide <span class="guide-badge d-none" id="clickHere">Click Here!</span></span>
            </p>
          </a>
        </li>
        
        <?php if($_SESSION['login_type'] == 1): ?>
        <li class="nav-header">MANAGEMENT</li>
        <li class="nav-item">
          <a href="#" class="nav-link nav-edit_branch">
            <i class="nav-icon fas fa-building"></i>
            <p>
              Branch
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="./index.php?page=new_branch" class="nav-link nav-new_branch tree-item">
                <i class="fas fa-angle-right nav-icon"></i>
                <p>Add New</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="./index.php?page=branch_list" class="nav-link nav-branch_list tree-item">
                <i class="fas fa-angle-right nav-icon"></i>
                <p>List</p>
              </a>
            </li>
          </ul>
        </li>
        
        <li class="nav-item">
          <a href="#" class="nav-link nav-edit_staff">
            <i class="nav-icon fas fa-users"></i>
            <p>
              Branch Staff
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="./index.php?page=new_staff" class="nav-link nav-new_staff tree-item">
                <i class="fas fa-angle-right nav-icon"></i>
                <p>Add New</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="./index.php?page=staff_list" class="nav-link nav-staff_list tree-item">
                <i class="fas fa-angle-right nav-icon"></i>
                <p>List</p>
              </a>
            </li>
          </ul>
        </li>
        <?php endif; ?>
        
        <!-- Parcels section with improved styling -->
        <li class="nav-header">PARCELS</li>
        <li class="nav-item">
          <a href="#" class="nav-link nav-edit_parcel">
            <i class="nav-icon fas fa-boxes"></i>
            <p>
              Parcels
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="./index.php?page=new_parcel" class="nav-link nav-new_parcel tree-item">
                <i class="fas fa-angle-right nav-icon"></i>
                <p>Add New</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="./index.php?page=parcel_list" class="nav-link nav-parcel_list nav-sall tree-item">
                <i class="fas fa-angle-right nav-icon"></i>
                <p>List All</p>
              </a>
            </li>
            <?php 
            $status_arr = array("Item Accepted<br/>by Courier","Collected","Shipped","In-Transit","Arrived At<br/>Destination","Out for Delivery","Ready to Pickup","Delivered","Picked-up","Unsuccessfull<br/>Delivery Attempt");
            foreach($status_arr as $k =>$v):
            ?>
            <li class="nav-item">
              <a href="./index.php?page=parcel_list&s=<?php echo $k ?>" class="nav-link nav-parcel_list_<?php echo $k ?> tree-item">
                <i class="fas fa-angle-right nav-icon"></i>
                <p><?php echo $v ?></p>
              </a>
            </li>
            <?php endforeach; ?>
          </ul>
        </li>
          <li class="nav-header">CLIENT MANAGEMENT</li>
        <li class="nav-item">
          <a href="#" class="nav-link nav-clients">
            <i class="nav-icon fas fa-user-tie"></i>
            <p>
              Clients
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a class="nav-link nav-client_list tree-item" href="./index.php?page=client_list">
                <i class="fas fa-angle-right nav-icon"></i>
                <span class="nav-main-link-name">Show all</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link nav-new_client tree-item" href="./index.php?page=new_client">
                <i class="fas fa-angle-right nav-icon"></i>
                <span class="nav-main-link-name">Add new</span>
              </a>
            </li>
          </ul>
        </li>
        <li class="nav-item">
          <a href="./index.php?page=track" class="nav-link nav-track">
            <i class="nav-icon fas fa-search"></i>
            <p>Track Parcel</p>
          </a>
        </li>  
        
        <?php if($_SESSION['login_type'] == 1): ?>
        <li class="nav-header">FLEET MANAGEMENT</li>
        <li class="nav-item">
          <a href="#" class="nav-link nav-edit_fleet">
            <i class="nav-icon fas fa-truck"></i>
            <p>
              Fleet
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="./index.php?page=new_vehicle" class="nav-link nav-new_vehicle tree-item">
                <i class="fas fa-angle-right nav-icon"></i>
                <p>Add New Vehicle</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="./index.php?page=vehicle_list" class="nav-link nav-vehicle_list tree-item">
                <i class="fas fa-angle-right nav-icon"></i>
                <p>Vehicle List</p>
              </a>
            </li>
          </ul>
        </li>
        <?php endif; ?>
        
        <li class="nav-header">REPORTS & LOGS</li>
        <li class="nav-item">
          <a href="./index.php?page=reports" class="nav-link nav-reports">
            <i class="nav-icon fas fa-file"></i>
            <p>Reports</p>
          </a>
        </li>  
        
        <li class="nav-item">
          <a href="./index.php?page=logs" class="nav-link nav-logs">
            <i class="nav-icon fas fa-history"></i>
            <p>System Logs</p>
          </a>
        </li>  
      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>
<script>
  $(document).ready(function(){
    var page = '<?php echo isset($_GET['page']) ? $_GET['page'] : 'home' ?>';
    var s = '<?php echo isset($_GET['s']) ? $_GET['s'] : '' ?>';
    var type = '<?php echo isset($_GET['type']) ? $_GET['type'] : '' ?>';
    
    if(s!='')
      page = page+'_'+s;
    
    // Regular nav link active state
    if($('.nav-link.nav-'+page).length > 0){
      $('.nav-link.nav-'+page).addClass('active');
      if($('.nav-link.nav-'+page).hasClass('tree-item') == true){
        $('.nav-link.nav-'+page).closest('.nav-treeview').siblings('a').addClass('active');
        $('.nav-link.nav-'+page).closest('.nav-treeview').parent().addClass('menu-open');
      }
      if($('.nav-link.nav-'+page).hasClass('nav-is-tree') == true){
        $('.nav-link.nav-'+page).parent().addClass('menu-open');
      }
    }
  });
</script>
