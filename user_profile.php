<?php
session_start();
require "connection.php";

if (!isset($_SESSION["u"])) {
    header("Location: index.php");
    exit();
}

$userId = $_SESSION["u"]["userId"];

// Fetch fresh data directly from the DB to ensure it's up to date
$user_rs = Database::search("SELECT * FROM `user` WHERE `userId`='".$userId."'");
$userData = $user_rs->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Settings | Public Grievance Management System</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

    <?php include "user_sidebar.php"; ?>

    <div class="main-content">
        <div class="top-header">
            <h2>Account Settings</h2>
        </div>

        <div class="settings-container">
            <!-- Personal Information Form -->
            <div class="settings-card">
                <h3>Personal Information</h3>
                
                <!-- Alert Box for Profile Update -->
                <div id="profile-msgdiv" class="alert-box" style="display: none;">
                    <span id="profile-msg"></span>
                </div>

                <form id="profileForm">
                    <div class="form-group">
                        <label for="username">Username (Cannot be changed)</label>
                        <input type="text" id="username" value="<?php echo htmlspecialchars($userData["userName"]); ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label for="fullname">Full Name</label>
                        <input type="text" id="fullname" value="<?php echo htmlspecialchars($userData["fullName"]); ?>">
                    </div>
                    <div class="form-group">
                        <label for="nic">NIC Number</label>
                        <input type="text" id="nic" value="<?php echo htmlspecialchars($userData["NIC"]); ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" value="<?php echo htmlspecialchars($userData["email"]); ?>">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" value="<?php echo htmlspecialchars($userData["phone"]); ?>">
                    </div>
                    <button type="button" class="btn-update" onclick="updateProfile()">Update Profile</button>
                </form>
            </div>

            <!-- Password Change Form -->
            <div class="settings-card">
                <h3>Change Password</h3>
                
                <!-- Alert Box for Password Update -->
                <div id="pwd-msgdiv" class="alert-box" style="display: none;">
                    <span id="pwd-msg"></span>
                </div>

                <form id="passwordForm">
                    <div class="form-group">
                        <label for="current-password">Current Password</label>
                        <input type="password" id="current-password">
                    </div>
                    <div class="form-group">
                        <label for="new-password">New Password</label>
                        <input type="password" id="new-password">
                    </div>
                    <div class="form-group">
                        <label for="confirm-password">Confirm New Password</label>
                        <input type="password" id="confirm-password">
                    </div>
                    <button type="button" class="btn-update" onclick="changePassword()">Change Password</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Ensure your script file is linked -->
    <script src="assets/js/script.js"></script>
</body>
</html>