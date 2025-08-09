<?php 
include(dirname(__FILE__) . '/../db_connect.php');
if(!isset($_SESSION)) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Flash Express - User Guide</title>
  <link rel="icon" href="../assets/uploads/favicon.ico" type="image/x-icon">
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="../assets/plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../assets/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="../assets/dist/css/styles.css">
  <!-- Link to external guide stylesheet -->
  <link rel="stylesheet" href="./assets/styleguide.css">
  <script src="../assets/plugins/jquery/jquery.min.js"></script>
</head>
<body class="hold-transition layout-fixed">
<div class="wrapper" style="height: auto; min-height: 100%;">
  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper" style="min-height: 100vh; max-width: 100%; margin-left: 0;">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Flash Express User Guide</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item active">Guide</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid guide-container">
        <div class="row">
          <!-- Left sidebar with navigation -->
          <div class="col-md-2 guide-sidebar">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Guide Contents</h3>
              </div>
              <div class="card-body p-0">
                <nav class="nav nav-pills flex-column p-2">
                  <a class="nav-link active" href="#introduction">Introduction</a>
                  <a class="nav-link" href="#dashboard">Dashboard</a>
                  <a class="nav-link" href="#branch-management">Branch Management</a>
                  <a class="nav-link" href="#staff-management">Staff Management</a>
                  <a class="nav-link" href="#parcel-management">Parcel Management</a>
                  <a class="nav-link" href="#parcel-tracking">Tracking System</a>
                  <a class="nav-link" href="#fleet-management">Fleet Management</a>
                  <a class="nav-link" href="#reports">Reports</a>
                  <a class="nav-link" href="#logs">System Logs</a>
                  <a class="nav-link" href="#account-management">Account Management</a>
                  <a class="nav-link" href="./index.php?page=users_doc">Users Navigation</a>
                  <a class="nav-link" href="#faq">FAQ</a>
                  <a class="nav-link" href="#troubleshooting">Troubleshooting</a>
                </nav>
              </div>
            </div>
          </div>

          <!-- Main content area -->
          <div class="col-md-10 guide-content">
            <div class="card">
              <div class="card-body">
                <?php
                // Check if page parameter is set to display the users documentation
                if(isset($_GET['page']) && $_GET['page'] == 'users_doc') {
                  // Define constant so the included file knows it's being included
                  define('INCLUDED_IN_GUIDE', true);
                  include('docs/users_navigation.php');
                } else {
                ?>
                <!-- Introduction section -->
                <section id="introduction">
                  <h2>Introduction</h2>
                  <p>Welcome to Flash Express, a comprehensive courier management system designed to streamline parcel shipping, tracking, and delivery operations. This guide will help you understand all features and functionalities of the system.</p>
                  
                  <h3>About Flash Express</h3>
                  <p>Flash Express is an end-to-end solution for courier companies, providing features for managing branches, staff, parcels, tracking, fleet, and comprehensive reporting. The system is designed to be intuitive and efficient, helping you manage your courier operations with ease.</p>
                  
                  <h3>User Roles</h3>
                  <p>The system supports different user roles with specific permissions:</p>
                  <ul>
                    <li><strong>Administrator (Level 1)</strong>: Full access to all system features</li>
                    <li><strong>Branch Staff (Level 2)</strong>: Access to parcel management and tracking</li>
                  </ul>
                  
                  <h3>Getting Started</h3>
                  <p>To get started with Flash Express:</p>
                  <ol class="steps">
                    <li>Log in using your credentials</li>
                    <li>Familiarize yourself with the dashboard</li>
                    <li>Explore the sidebar menu to access various features</li>
                  </ol>
                </section>
                <?php } ?>
                
                <!-- Dashboard section -->
                <section id="dashboard">
                  <h2>Dashboard</h2>
                  <p>The dashboard provides an overview of your courier operations with key metrics and quick access to important functions.</p>
                  
                  <h3>Dashboard Components</h3>
                  <ul>
                    <li><strong>Summary Cards</strong>: Display counts for branches, staff, parcels, and vehicles</li>
                    <li><strong>Recent Parcels</strong>: Shows recently added parcels</li>
                    <li><strong>Parcel Status Distribution</strong>: Visual representation of parcels by status</li>
                  </ul>
                  
                  <h3>Navigating the System</h3>
                  <p>The sidebar menu on the left provides access to all system features organized by categories:</p>
                  <ul>
                    <li><strong>MANAGEMENT</strong>: Branch and staff management</li>
                    <li><strong>PLATFORM CONFIGURATION</strong>: Parcel management</li>
                    <li><strong>CLIENT MANAGEMENT</strong>: Parcel tracking</li>
                    <li><strong>LOCKER MANAGEMENT</strong>: Fleet and vehicle management</li>
                    <li><strong>ADMIN</strong>: Reports and system logs</li>
                    <li><strong>HELP</strong>: This user guide</li>
                  </ul>
                </section>
                
                <!-- Branch Management section -->
                <section id="branch-management">
                  <h2>Branch Management</h2>
                  <p>Branch management allows administrators to add, edit, and manage company branches across different locations.</p>
                  
                  <h3>Adding a New Branch</h3>
                  <ol class="steps">
                    <li>Navigate to <code>Branch > Add New</code> from the sidebar</li>
                    <li>Fill in the required information:
                      <ul>
                        <li>Branch Name</li>
                        <li>Address</li>
                        <li>Contact Information</li>
                      </ul>
                    </li>
                    <li>Click "Save" to create the branch</li>
                  </ol>
                  
                  <h3>Managing Branches</h3>
                  <p>To view and manage all branches:</p>
                  <ol class="steps">
                    <li>Navigate to <code>Branch > List</code> from the sidebar</li>
                    <li>Use the action buttons to:
                      <ul>
                        <li>View branch details</li>
                        <li>Edit branch information</li>
                        <li>Delete a branch (this action cannot be undone)</li>
                      </ul>
                    </li>
                  </ol>
                  
                  <div class="tips">
                    <strong>Tip:</strong> When setting up a new branch, ensure you have all the necessary contact details ready to facilitate smooth communication between branches.
                  </div>
                </section>
                
                <!-- Staff Management section -->
                <section id="staff-management">
                  <h2>Staff Management</h2>
                  <p>Staff management allows administrators to manage employee accounts, permissions, and branch assignments.</p>
                  
                  <h3>Adding a New Staff Member</h3>
                  <ol class="steps">
                    <li>Navigate to <code>Branch Staff > Add New</code> from the sidebar</li>
                    <li>Fill in the required information:
                      <ul>
                        <li>First Name and Last Name</li>
                        <li>Email Address (used for login)</li>
                        <li>Password</li>
                        <li>Assigned Branch</li>
                        <li>User Type (Staff or Administrator)</li>
                        <li>Profile Image (optional)</li>
                      </ul>
                    </li>
                    <li>Click "Save" to create the staff account</li>
                  </ol>
                  
                  <h3>Managing Staff</h3>
                  <p>To view and manage all staff members:</p>
                  <ol class="steps">
                    <li>Navigate to <code>Branch Staff > List</code> from the sidebar</li>
                    <li>Use the action buttons to:
                      <ul>
                        <li>View staff details</li>
                        <li>Edit staff information</li>
                        <li>Delete a staff account (this action cannot be undone)</li>
                      </ul>
                    </li>
                  </ol>
                  
                  <div class="tips">
                    <strong>Security Note:</strong> Always ensure staff members have appropriate access levels. Limit administrator access only to those who require it.
                  </div>
                </section>
                
                <!-- Parcel Management section -->
                <section id="parcel-management">
                  <h2>Parcel Management</h2>
                  <p>Parcel management is the core functionality of Flash Express, allowing you to create, manage, and track parcels through the delivery process.</p>
                  
                  <h3>Adding a New Parcel</h3>
                  <ol class="steps">
                    <li>Navigate to <code>Parcels > Add New</code> from the sidebar</li>
                    <li>Fill in the sender information:
                      <ul>
                        <li>Name</li>
                        <li>Address</li>
                        <li>Contact Number</li>
                      </ul>
                    </li>
                    <li>Fill in the recipient information:
                      <ul>
                        <li>Name</li>
                        <li>Address</li>
                        <li>Contact Number</li>
                      </ul>
                    </li>
                    <li>Enter parcel details:
                      <ul>
                        <li>Weight</li>
                        <li>Height</li>
                        <li>Width</li>
                        <li>Length</li>
                        <li>Price</li>
                      </ul>
                    </li>
                    <li>Click "Save" to create the parcel entry</li>
                  </ol>
                  
                  <h3>Managing Parcels</h3>
                  <p>To view and manage all parcels:</p>
                  <ol class="steps">
                    <li>Navigate to <code>Parcels > List All</code> from the sidebar</li>
                    <li>Use the action buttons to:
                      <ul>
                        <li>View parcel details</li>
                        <li>Edit parcel information</li>
                        <li>Update parcel status</li>
                        <li>Delete a parcel (this action cannot be undone)</li>
                      </ul>
                    </li>
                  </ol>
                  
                  <h3>Parcel Statuses</h3>
                  <p>Flash Express tracks parcels through various delivery stages:</p>
                  <div class="table-section table-responsive">
                    <table class="table table-bordered">
                      <thead>
                        <tr>
                          <th>Status</th>
                          <th>Description</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td>Item Accepted by Courier</td>
                          <td>Initial status when parcel is created in the system</td>
                        </tr>
                        <tr>
                          <td>Collected</td>
                          <td>Parcel has been collected from sender</td>
                        </tr>
                        <tr>
                          <td>Shipped</td>
                          <td>Parcel has been shipped from origin branch</td>
                        </tr>
                        <tr>
                          <td>In-Transit</td>
                          <td>Parcel is in transit between branches</td>
                        </tr>
                        <tr>
                          <td>Arrived At Destination</td>
                          <td>Parcel has arrived at destination branch</td>
                        </tr>
                        <tr>
                          <td>Out for Delivery</td>
                          <td>Parcel is out for delivery to recipient</td>
                        </tr>
                        <tr>
                          <td>Ready to Pickup</td>
                          <td>Parcel is ready for recipient pickup at branch</td>
                        </tr>
                        <tr>
                          <td>Delivered</td>
                          <td>Parcel has been delivered to recipient</td>
                        </tr>
                        <tr>
                          <td>Picked-up</td>
                          <td>Parcel has been picked up by recipient</td>
                        </tr>
                        <tr>
                          <td>Unsuccessful Delivery Attempt</td>
                          <td>Delivery was attempted but unsuccessful</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </section>
                
                <!-- Tracking System section -->
                <section id="parcel-tracking">
                  <h2>Tracking System</h2>
                  <p>The tracking system allows both staff and customers to track parcels using their reference numbers.</p>
                  
                  <h3>Tracking a Parcel</h3>
                  <ol class="steps">
                    <li>Navigate to <code>Track Parcel</code> from the sidebar</li>
                    <li>Enter the parcel reference number in the search field</li>
                    <li>Click "Track" to view the parcel's status and history</li>
                  </ol>
                  
                  <h3>Understanding Tracking Information</h3>
                  <p>The tracking page displays:</p>
                  <ul>
                    <li><strong>Current Status</strong>: The current status of the parcel</li>
                    <li><strong>Tracking History</strong>: A timeline of all status updates</li>
                    <li><strong>Parcel Details</strong>: Information about the parcel</li>
                    <li><strong>Sender Information</strong>: Details of the sender</li>
                    <li><strong>Recipient Information</strong>: Details of the recipient</li>
                  </ul>
                  
                  <div class="tips">
                    <strong>Customer Service Tip:</strong> You can share the tracking link with customers for them to track their parcels themselves.
                  </div>
                </section>
                
                <!-- Fleet Management section -->
                <section id="fleet-management">
                  <h2>Fleet Management</h2>
                  <p>Fleet management allows administrators to manage vehicles used for parcel delivery.</p>
                  
                  <h3>Adding a New Vehicle</h3>
                  <ol class="steps">
                    <li>Navigate to <code>Fleet > Add New Vehicle</code> from the sidebar</li>
                    <li>Fill in the vehicle details:
                      <ul>
                        <li>Vehicle Type (e.g., "Van", "Motorcycle", "Truck")</li>
                        <li>Vehicle Model</li>
                        <li>Plate Number</li>
                        <li>Status (Active or Inactive)</li>
                        <li>Assigned Driver (optional)</li>
                      </ul>
                    </li>
                    <li>Click "Save" to add the vehicle to your fleet</li>
                  </ol>
                  
                  <h3>Managing Vehicles</h3>
                  <p>To view and manage all vehicles:</p>
                  <ol class="steps">
                    <li>Navigate to <code>Fleet > Vehicle List</code> from the sidebar</li>
                    <li>Use the action buttons to:
                      <ul>
                        <li>View vehicle details</li>
                        <li>Edit vehicle information</li>
                        <li>Delete a vehicle (this action cannot be undone)</li>
                      </ul>
                    </li>
                  </ol>
                  
                  <div class="tips">
                    <strong>Maintenance Tip:</strong> Regularly update vehicle status to reflect availability and maintenance schedules.
                  </div>
                </section>
                
                <!-- Reports section -->
                <section id="reports">
                  <h2>Reports</h2>
                  <p>The reports section provides valuable insights into your courier operations through various reports and analytics.</p>
                  
                  <h3>Generating Reports</h3>
                  <ol class="steps">
                    <li>Navigate to <code>Reports</code> from the sidebar</li>
                    <li>Set the report parameters:
                      <ul>
                        <li>Date Range (From and To dates)</li>
                        <li>Status Filter (optional)</li>
                      </ul>
                    </li>
                    <li>Click "Generate Report" to view the results</li>
                    <li>Use the export button to download the report in CSV format</li>
                  </ol>
                  
                  <h3>Available Reports</h3>
                  <p>The system provides various reports:</p>
                  <ul>
                    <li><strong>Parcel Reports</strong>: Overview of parcels by status, date, etc.</li>
                    <li><strong>Branch Performance</strong>: Analysis of performance by branch</li>
                    <li><strong>Revenue Reports</strong>: Financial overview of courier operations</li>
                  </ul>
                  
                  <div class="tips">
                    <strong>Business Insight:</strong> Use the reports section to identify trends, peak periods, and areas for operational improvement.
                  </div>
                </section>
                
                <!-- Logs section -->
                <section id="logs">
                  <h2>System Logs</h2>
                  <p>The logs section records all important system activities for audit and troubleshooting purposes.</p>
                  
                  <h3>Viewing Logs</h3>
                  <ol class="steps">
                    <li>Navigate to <code>Logs</code> from the sidebar</li>
                    <li>Filter logs by:
                      <ul>
                        <li>Log Type (All, Login, Parcel, Branch, Staff, Vehicle)</li>
                        <li>Date Range</li>
                      </ul>
                    </li>
                    <li>Click "Apply Filter" to view filtered logs</li>
                  </ol>
                  
                  <h3>Understanding Log Entries</h3>
                  <p>Each log entry contains:</p>
                  <ul>
                    <li><strong>Timestamp</strong>: Date and time of the activity</li>
                    <li><strong>Log Type</strong>: Category of the activity</li>
                    <li><strong>User</strong>: User who performed the action</li>
                    <li><strong>Activity</strong>: Brief description of the action</li>
                    <li><strong>Details</strong>: Additional information about the activity</li>
                  </ul>
                  
                  <div class="tips">
                    <strong>Security Tip:</strong> Regularly review logs to monitor system usage and detect any unauthorized activities.
                  </div>
                </section>
                
                <!-- Account Management section -->
                <section id="account-management">
                  <h2>Account Management</h2>
                  <p>Account management allows users to update their profile information and change passwords.</p>
                  
                  <h3>Updating Your Profile</h3>
                  <ol class="steps">
                    <li>Click on your name in the top-right corner of the screen</li>
                    <li>Select "My Account" from the dropdown menu</li>
                    <li>Update your profile information as needed</li>
                    <li>Click "Save" to apply the changes</li>
                  </ol>
                  
                  <h3>Changing Your Password</h3>
                  <ol class="steps">
                    <li>Click on your name in the top-right corner of the screen</li>
                    <li>Select "Change Password" from the dropdown menu</li>
                    <li>Enter your current password</li>
                    <li>Enter and confirm your new password</li>
                    <li>Click "Save" to update your password</li>
                  </ol>
                  
                  <div class="tips">
                    <strong>Security Reminder:</strong> Choose a strong password that includes uppercase letters, lowercase letters, numbers, and special characters. Change your password regularly to maintain account security.
                  </div>
                </section>
                
                <!-- FAQ section -->
                <section id="faq">
                  <h2>Frequently Asked Questions</h2>
                  <div class="accordion" id="faqAccordion">
                    <!-- FAQ Item 1 -->
                    <div class="card">
                      <div class="card-header" id="faqHeading1">
                        <h2 class="mb-0">
                          <button class="btn btn-link btn-block text-left" type="button" data-toggle="collapse" data-target="#faqCollapse1" aria-expanded="true" aria-controls="faqCollapse1">
                            How do I track a parcel?
                          </button>
                        </h2>
                      </div>
                      <div id="faqCollapse1" class="collapse show" aria-labelledby="faqHeading1" data-parent="#faqAccordion">
                        <div class="card-body">
                          You can track a parcel by clicking on the "Track Parcel" option in the sidebar menu and entering the parcel's reference number. The system will display the current status and tracking history of the parcel.
                        </div>
                      </div>
                    </div>
                    
                    <!-- FAQ Item 2 -->
                    <div class="card">
                      <div class="card-header" id="faqHeading2">
                        <h2 class="mb-0">
                          <button class="btn btn-link btn-block text-left collapsed" type="button" data-toggle="collapse" data-target="#faqCollapse2" aria-expanded="false" aria-controls="faqCollapse2">
                            How do I update a parcel's status?
                          </button>
                        </h2>
                      </div>
                      <div id="faqCollapse2" class="collapse" aria-labelledby="faqHeading2" data-parent="#faqAccordion">
                        <div class="card-body">
                          To update a parcel's status, go to "Parcels > List All", find the parcel you want to update, click on the "Update Status" button (pencil icon), select the new status from the dropdown menu, and click "Save".
                        </div>
                      </div>
                    </div>
                    
                    <!-- FAQ Item 3 -->
                    <div class="card">
                      <div class="card-header" id="faqHeading3">
                        <h2 class="mb-0">
                          <button class="btn btn-link btn-block text-left collapsed" type="button" data-toggle="collapse" data-target="#faqCollapse3" aria-expanded="false" aria-controls="faqCollapse3">
                            How do I generate reports?
                          </button>
                        </h2>
                      </div>
                      <div id="faqCollapse3" class="collapse" aria-labelledby="faqHeading3" data-parent="#faqAccordion">
                        <div class="card-body">
                          To generate reports, navigate to "Reports" in the sidebar, select the date range and other filters as needed, then click "Generate Report". You can export the generated report to CSV format for further analysis.
                        </div>
                      </div>
                    </div>
                    
                    <!-- FAQ Item 4 -->
                    <div class="card">
                      <div class="card-header" id="faqHeading4">
                        <h2 class="mb-0">
                          <button class="btn btn-link btn-block text-left collapsed" type="button" data-toggle="collapse" data-target="#faqCollapse4" aria-expanded="false" aria-controls="faqCollapse4">
                            Can I delete a parcel from the system?
                          </button>
                        </h2>
                      </div>
                      <div id="faqCollapse4" class="collapse" aria-labelledby="faqHeading4" data-parent="#faqAccordion">
                        <div class="card-body">
                          Yes, administrators can delete parcels from the system. However, this action should be taken with caution as it permanently removes the parcel from the database. It's generally recommended to keep all records for audit purposes.
                        </div>
                      </div>
                    </div>
                    
                    <!-- FAQ Item 5 -->
                    <div class="card">
                      <div class="card-header" id="faqHeading5">
                        <h2 class="mb-0">
                          <button class="btn btn-link btn-block text-left collapsed" type="button" data-toggle="collapse" data-target="#faqCollapse5" aria-expanded="false" aria-controls="faqCollapse5">
                            How do I assign a vehicle to a driver?
                          </button>
                        </h2>
                      </div>
                      <div id="faqCollapse5" class="collapse" aria-labelledby="faqHeading5" data-parent="#faqAccordion">
                        <div class="card-body">
                          To assign a vehicle to a driver, go to "Fleet > Vehicle List", find the vehicle you want to assign, click on the "Edit" button, select a driver from the "Assigned Driver" dropdown menu, and click "Save".
                        </div>
                      </div>
                    </div>
                  </div>
                </section>
                
                <!-- Troubleshooting section -->
                <section id="troubleshooting">
                  <h2>Troubleshooting</h2>
                  <p>If you encounter issues with Flash Express, try these common troubleshooting steps:</p>
                  
                  <h3>Common Issues and Solutions</h3>
                  
                  <h4>Login Issues</h4>
                  <ul>
                    <li><strong>Problem</strong>: Unable to log in</li>
                    <li><strong>Solution</strong>: 
                      <ol class="steps">
                        <li>Ensure you're using the correct email and password</li>
                        <li>Check if Caps Lock is enabled</li>
                        <li>Clear browser cache and cookies</li>
                        <li>If you still can't log in, contact your administrator to reset your password</li>
                      </ol>
                    </li>
                  </ul>
                  
                  <h4>Performance Issues</h4>
                  <ul>
                    <li><strong>Problem</strong>: System is running slowly</li>
                    <li><strong>Solution</strong>: 
                      <ol class="steps">
                        <li>Clear browser cache and cookies</li>
                        <li>Close unnecessary browser tabs</li>
                        <li>Refresh the page</li>
                        <li>Try a different browser</li>
                      </ol>
                    </li>
                  </ul>
                  
                  <h4>Report Generation Issues</h4>
                  <ul>
                    <li><strong>Problem</strong>: Unable to generate reports</li>
                    <li><strong>Solution</strong>: 
                      <ol class="steps">
                        <li>Ensure you've selected a valid date range</li>
                        <li>Try narrowing the date range</li>
                        <li>Check if the data exists for the selected period</li>
                        <li>Contact your administrator if the issue persists</li>
                      </ol>
                    </li>
                  </ul>
                  
                  <h3>Getting Support</h3>
                  <p>If you need additional support:</p>
                  <ul>
                    <li>Contact your system administrator</li>
                    <li>Email support: bassemnaser124@gmail.com</li>
                    <li>Email support: support@flashexpress.com</li>
                    <li>Call technical support: (+216) 20-492-801</li>
                    <li>Call technical support: (123) 456-7890</li>
                    <li>Check the <a href="#faq">FAQ section</a> for commonly asked questions</li>
                  </ul>
                </section>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <footer class="main-footer">
    <div class="float-right d-none d-sm-inline-block">
      <b>Flash Express</b> Courier Management System
    </div>
  </footer>
</div>

<!-- Bootstrap JS, jQuery, and popper.js -->
<script src="../assets/plugins/jquery/jquery.min.js"></script>
<script src="../assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../assets/dist/js/adminlte.min.js"></script>
<script>
  // Smooth scrolling for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      e.preventDefault();
      
      const targetId = this.getAttribute('href');
      const targetElement = document.querySelector(targetId);
      
      if (targetElement) {
        // Smooth scroll to target
        window.scrollTo({
          top: targetElement.offsetTop - 70,
          behavior: 'smooth'
        });
        
        // Update active class on the sidebar
        document.querySelectorAll('.nav-link').forEach(link => {
          link.classList.remove('active');
        });
        this.classList.add('active');
      }
    });
  });
  
  // Set active section on scroll
  window.addEventListener('scroll', function() {
    const sections = document.querySelectorAll('section');
    let currentSection = '';
    
    sections.forEach(section => {
      const sectionTop = section.offsetTop - 100;
      const sectionHeight = section.clientHeight;
      
      if (pageYOffset >= sectionTop && pageYOffset < sectionTop + sectionHeight) {
        currentSection = section.getAttribute('id');
      }
    });
    
    document.querySelectorAll('.nav-link').forEach(link => {
      link.classList.remove('active');
      if (link.getAttribute('href') === `#${currentSection}`) {
        link.classList.add('active');
      }
    });
  });
  
  // Show "Click Here" badge on first visit
  if (!localStorage.getItem('guideVisited')) {
    document.getElementById('clickHere').classList.remove('d-none');
    localStorage.setItem('guideVisited', 'true');
  }
</script>
</body>
</html>