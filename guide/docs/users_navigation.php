<?php
// Users Navigation Documentation
// Don't output the HTML header and footer when included in the main guide
if(!defined('INCLUDED_IN_GUIDE')):
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Users Navigation - Documentation | Flash Express</title>
  
  <!-- Include necessary CSS files -->
  <link rel="stylesheet" href="../assets/styleguide.css">
  <link rel="stylesheet" href="../../assets/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php endif; ?>
  <div class="users-doc-content">
    <h1>Users Navigation System</h1>
    <p class="lead">Comprehensive documentation for the Users management navigation element in the Flash Express courier system.</p>
    
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="../index.php">Guide Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Users Navigation</li>
      </ol>
    </nav>
    
    <section id="concept" class="mt-5">
      <h2>Concept Overview</h2>
      <div class="card mb-4">
        <div class="card-body">
          <p>The <strong>Users</strong> navigation element in the sidebar provides a centralized access point for all user management operations in the Flash Express system. It follows the hierarchical structure pattern used throughout the application, with a main dropdown menu that expands to reveal specific user-related functions.</p>
          
          <p>This navigation element is designed to:</p>
          <ul>
            <li>Provide easy access to different types of user roles in the system</li>
            <li>Streamline the process of adding new users by role type</li>
            <li>Follow a consistent UI pattern in line with the other sidebar navigation elements</li>
            <li>Highlight active sections based on the current page for better user orientation</li>
          </ul>
        </div>
      </div>
    </section>
    
    <section id="structure" class="mt-5">
      <h2>Navigation Structure</h2>
      <div class="card mb-4">
        <div class="card-body">
          <p>The Users navigation element has the following structure:</p>
          
          <pre><code class="html">
&lt;li class="nav-item"&gt;
  &lt;a href="#" class="nav-link nav-edit_user"&gt;
    &lt;i class="nav-icon fa-solid fa-users"&gt;&lt;/i&gt;
    &lt;p&gt;
      Users
      &lt;i class="right fas fa-angle-left"&gt;&lt;/i&gt;
    &lt;/p&gt;
  &lt;/a&gt;
  &lt;ul class="nav nav-treeview"&gt;
    &lt;li class="nav-item"&gt;
      &lt;a class="nav-link nav-user_list tree-item" href="#"&gt;
        &lt;i class="fas fa-angle-right nav-icon"&gt;&lt;/i&gt;
        &lt;p&gt;Show all&lt;/p&gt;
      &lt;/a&gt;
    &lt;/li&gt;
    &lt;!-- Additional user type links --&gt;
  &lt;/ul&gt;
&lt;/li&gt;
          </code></pre>
          
          <h4 class="mt-4">User Types</h4>
          <p>The system supports the following user types, each with a dedicated menu item:</p>
          
          <div class="table-responsive">
            <table class="table table-bordered">
              <thead class="thead-dark">
                <tr>
                  <th>User Type</th>
                  <th>Icon</th>
                  <th>Description</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Client</td>
                  <td><i class="fa-regular fa-user"></i></td>
                  <td>End users who send or receive parcels through the system</td>
                </tr>
                <tr>
                  <td>Transporter</td>
                  <td><i class="fa-solid fa-truck-moving"></i></td>
                  <td>Delivery personnel responsible for parcel transportation</td>
                </tr>
                <tr>
                  <td>Sorting Center</td>
                  <td><i class="fa-solid fa-building-circle-arrow-right"></i></td>
                  <td>Distribution centers where parcels are sorted</td>
                </tr>
                <tr>
                  <td>Sales Manager</td>
                  <td><i class="fa-solid fa-chalkboard-user"></i></td>
                  <td>Users who oversee sales operations</td>
                </tr>
                <tr>
                  <td>Sales Assistant</td>
                  <td><i class="fa-solid fa-people-group"></i></td>
                  <td>Support staff for sales operations</td>
                </tr>
                <tr>
                  <td>Relay Point</td>
                  <td><i class="fa-solid fa-map-location-dot"></i></td>
                  <td>Pickup/dropoff locations for parcels</td>
                </tr>
                <tr>
                  <td>Locker</td>
                  <td><i class="fa-solid fa-vault"></i></td>
                  <td>Automated parcel storage locations</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>
    
    <section id="functionality" class="mt-5">
      <h2>Functionality</h2>
      <div class="card mb-4">
        <div class="card-body">
          <h4>Active State Highlighting</h4>
          <p>The navigation element uses JavaScript to highlight the currently active section:</p>
          
          <pre><code class="javascript">
// If on new_user page with a type parameter, activate appropriate link
if(page === 'new_user' && type !== '') {
  $('.nav-link.nav-new_user_' + type).addClass('active');
  $('.nav-link.nav-edit_user').addClass('active');
  $('.nav-link.nav-edit_user').parent().addClass('menu-open');
}
          </code></pre>
          
          <h4>Dropdown Behavior</h4>
          <p>The dropdown menu uses the AdminLTE framework's built-in functionality for expanding and collapsing, which is triggered when a user clicks on the parent menu item.</p>
          
          <h4>Page Linking</h4>
          <p>Each menu item links to a specific page with appropriate parameters:</p>
          <ul>
            <li><strong>Show all</strong>: Links to display all users</li>
            <li><strong>Add [User Type]</strong>: Links with a type parameter specifying the user role</li>
          </ul>
        </div>
      </div>
    </section>
    
    <section id="styling" class="mt-5">
      <h2>Styling</h2>
      <div class="card mb-4">
        <div class="card-body">
          <p>The Users navigation element follows the AdminLTE sidebar styling pattern, with the following key CSS classes:</p>
          
          <ul>
            <li><code>nav-item</code>: Container for each navigation item</li>
            <li><code>nav-link</code>: Styling for navigation links</li>
            <li><code>nav-icon</code>: Styling for icons within navigation items</li>
            <li><code>nav-treeview</code>: Container for submenu items</li>
            <li><code>tree-item</code>: Identifies items in a submenu</li>
            <li><code>active</code>: Applied to highlight the current page in navigation</li>
            <li><code>menu-open</code>: Applied to parent items to show their submenu is expanded</li>
          </ul>
          
          <p>The sidebar maintains consistency with other navigation elements while providing clear visual cues for the current location in the application.</p>
        </div>
      </div>
    </section>
    
    <section id="implementation" class="mt-5">
      <h2>Implementation Guidelines</h2>
      <div class="card mb-4">
        <div class="card-body">
          <h4>Adding New User Types</h4>
          <p>To add a new user type to the navigation:</p>
          
          <ol class="steps">
            <li>Add a new <code>&lt;li&gt;</code> element to the <code>nav-treeview</code> list</li>
            <li>Use appropriate FontAwesome icon that represents the user type</li>
            <li>Link with the appropriate type parameter</li>
            <li>Add corresponding handling for the new user type</li>
          </ol>
          
          <h4>Integration with User Management System</h4>
          <p>The Users navigation system is tightly integrated with the user management functionality of the application. When adding new user types, ensure that:</p>
          
          <ul>
            <li>The database schema supports the new user type</li>
            <li>User creation and editing forms handle the specific data needed for the user type</li>
            <li>Access permissions are properly configured for the new user type</li>
            <li>CSS classes for active state are updated in the JavaScript function</li>
          </ul>
        </div>
      </div>
    </section>
    
    <section id="bestpractices" class="mt-5">
      <h2>Best Practices</h2>
      <div class="card mb-4">
        <div class="card-body">
          <div class="tips">
            <h4>When extending the Users navigation:</h4>
            <ul>
              <li>Maintain consistent naming conventions for CSS classes and IDs</li>
              <li>Follow the established pattern for active state management in JavaScript</li>
              <li>Choose clear, intuitive icons that represent each user type</li>
              <li>Keep the dropdown list organized and not excessively long</li>
              <li>Consider grouping similar user types if the list becomes too long</li>
            </ul>
          </div>
        </div>
      </div>
    </section>
  </div>
<?php if(!defined('INCLUDED_IN_GUIDE')): ?>
  <script src="../../assets/plugins/jquery/jquery.min.js"></script>
</body>
</html>
<?php endif; ?>