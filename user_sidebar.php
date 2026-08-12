<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="sidebar-header">
        OPGMS <span>Citizen</span>
    </div>
    <ul class="nav-links">
        <li><a href="user_dashboard.php" class="<?php echo ($current_page == 'user_dashboard.php') ? 'active' : ''; ?>">My Dashboard</a></li>
        <li><a href="user_submit_grievance.php" class="<?php echo ($current_page == 'user_submit_grievance.php') ? 'active' : ''; ?>">Submit Grievance</a></li>
        <li><a href="user_track_status.php" class="<?php echo ($current_page == 'user_track_status.php') ? 'active' : ''; ?>">Track Status</a></li>
        <li><a href="user_profile.php" class="<?php echo ($current_page == 'user_profile.php') ? 'active' : ''; ?>">Profile Settings</a></li>
    </ul>
    <a href="process_sign_out.php" class="logout-btn">Logout</a>
</div>
