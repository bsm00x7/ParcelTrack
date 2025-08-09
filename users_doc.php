<?php
// Users Documentation Page
// This file serves as a wrapper for the Users Navigation documentation

// Define constant to tell the included file it's being loaded by another page
define('INCLUDED_IN_GUIDE', true);

?>
<div class="col-lg-12">
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">Users Navigation System</h3>
        </div>
        <div class="card-body">
            <?php include('guide/docs/users_navigation.php'); ?>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    // Make sure all links in the documentation open in a new tab
    $('.users-doc-content a').attr('target', '_blank');
    
    // Fix breadcrumb navigation
    $('.breadcrumb-item a').attr('href', 'index.php?page=guide');
});
</script>