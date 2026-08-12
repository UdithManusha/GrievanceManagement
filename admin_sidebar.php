<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="sidebar-header">
        OPGMS <span>Admin</span>
    </div>
    <ul class="nav-links">
        <li><a href="admin_dashboard.php" class="<?php echo ($current_page == 'admin_dashboard.php') ? 'active' : ''; ?>">Dashboard</a></li>
        <li><a href="admin_manage_users.php" class="<?php echo ($current_page == 'admin_manage_users.php') ? 'active' : ''; ?>">Manage Users</a></li>
        <li><a href="admin_all_grievances.php" class="<?php echo ($current_page == 'admin_all_grievances.php' || $current_page == 'admin_view_grievance.php') ? 'active' : ''; ?>">All Grievances</a></li>
        <li><a href="admin_generate_reports.php" class="<?php echo ($current_page == 'admin_generate_reports.php') ? 'active' : ''; ?>">Generate Reports</a></li>
    </ul>
    <a href="process_sign_out.php" class="logout-btn">Logout</a>
</div>
