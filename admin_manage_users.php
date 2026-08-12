<?php
session_start();
require "connection.php";

// Verify if the Admin is actually logged in
if (!isset($_SESSION["a"])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users | Public Grievance Management System</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

    <?php include "admin_sidebar.php"; ?>

    <div class="main-content">
        
        <div class="top-header">
            <h2>User Management</h2>
            <button class="btn-primary" onclick="openModal()">+ Add New User</button>
        </div>

        <div id="user-msgdiv" class="alert-box" style="display: none; margin-top:15px;">
            <span id="user-msg"></span>
        </div>

        <div class="table-container">
            <div class="table-controls">
                <input type="text" class="search-bar" id="search-user" placeholder="Search by name, username or email..." onkeyup="searchUsers()">
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Email Address</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="user-table-body">
                    <?php
                    // 1. Display Admins First (No actions needed for super admins)
                    $admin_rs = Database::search("SELECT * FROM `admin`");
                    while ($a_data = $admin_rs->fetch_assoc()) {
                        ?>
                        <tr>
                            <td><?php echo "A-".$a_data["adminId"]; ?></td>
                            <td><?php echo htmlspecialchars($a_data["fullName"]); ?></td>
                            <td><?php echo htmlspecialchars($a_data["userName"]); ?></td>
                            <td><?php echo htmlspecialchars($a_data["email"]); ?></td>
                            <td><span class="badge admin">Administrator</span></td>
                            <td>
                                <!-- Empty action group for admin -->
                                <div class="action-group"></div>
                            </td>
                        </tr>
                        <?php
                    }

                    // 2. Display Ordinary Users with Block/Unblock Logic
                    $user_rs = Database::search("SELECT * FROM `user`");
                    while ($u_data = $user_rs->fetch_assoc()) {
                        ?>
                        <tr>
                            <td><?php echo "U-".$u_data["userId"]; ?></td>
                            <td><?php echo htmlspecialchars($u_data["fullName"]); ?></td>
                            <td><?php echo htmlspecialchars($u_data["userName"]); ?></td>
                            <td><?php echo htmlspecialchars($u_data["email"]); ?></td>
                            <td><span class="badge user">Ordinary User</span></td>

                            <td>
                                <div class="action-group">
                                    <button class="btn-delete" onclick="deleteUser('<?php echo $u_data['userId']; ?>')">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Vanilla JS Modal for Add User remains the same... -->
    <!-- ... -->

    <script src="assets/js/script.js"></script>
</body>
</html>