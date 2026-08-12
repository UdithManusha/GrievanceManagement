<?php
session_start();
require "connection.php";

// 1. Verify if the user is actually logged in
if (!isset($_SESSION["u"])) {
    header("Location: index.php");
    exit();
}

$user = $_SESSION["u"];
$userId = $user["userId"];

// 2. Fetch Dashboard Statistics
// Total Submissions
$total_rs = Database::search("SELECT COUNT(*) AS total FROM `grievance` WHERE `user_userId` = '" . $userId . "'");
$total_data = $total_rs->fetch_assoc();
$total_submissions = $total_data["total"];

// Pending Submissions (Assuming status_id 1 is Pending)
$pending_rs = Database::search("SELECT COUNT(*) AS total FROM `grievance` WHERE `user_userId` = '" . $userId . "' AND `status_id` = '1'");
$pending_data = $pending_rs->fetch_assoc();
$total_pending = $pending_data["total"];

// Resolved Submissions (Assuming status_id 4 is Resolved)
$resolved_rs = Database::search("SELECT COUNT(*) AS total FROM `grievance` WHERE `user_userId` = '" . $userId . "' AND `status_id` = '4'");
$resolved_data = $resolved_rs->fetch_assoc();
$total_resolved = $resolved_data["total"];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard | Public Grievance Management System</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>

    <!-- Sidebar Navigation -->
    <?php include "user_sidebar.php"; ?>

    <!-- Main Content Area -->
    <div class="main-content">

        <!-- Header -->
        <div class="top-header">
            <!-- Dynamically load the logged-in user's full name -->
            <h2>Welcome Back,
                <?php
                // 1. Check if fullName exists in the session to prevent undefined index errors
                $fullName = isset($user["fullName"]) ? $user["fullName"] : "Citizen";

                // 2. Split the name into an array safely
                $nameParts = explode(' ', trim($fullName));

                // 3. Print the first index (first name)
                echo htmlspecialchars($nameParts[0]);
                ?>
            </h2>

            <div class="user-actions">
                <a href="submitGrievance.php" class="submit-new-btn">+ New Grievance</a>
                <div class="user-profile">
                    <!-- Dynamically load the username -->
                    Account: <strong><?php echo htmlspecialchars($user["userName"]); ?></strong>
                </div>
            </div>
        </div>

        <!-- Dashboard Widgets -->
        <div class="dashboard-cards">
            <div class="card">
                <h3>My Total Submissions</h3>
                <div class="value"><?php echo $total_submissions; ?></div>
            </div>
            <div class="card">
                <h3>Currently Pending</h3>
                <div class="value" style="color: var(--status-pending);"><?php echo $total_pending; ?></div>
            </div>
            <div class="card">
                <h3>Resolved Issues</h3>
                <div class="value" style="color: var(--status-resolved);"><?php echo $total_resolved; ?></div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="table-container">
            <div id="delete-msgdiv" class="alert-box" style="display: none; margin-bottom: 20px;">
                <span id="delete-msg"></span>
            </div>
            
            <div class="table-header">
                <h3>My Recent Grievances</h3>
                <input type="text" class="search-bar" id="search-input" placeholder="Search my records..." onkeyup="searchGrievances()">
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Tracking ID</th>
                        <th>Subject</th>
                        <th>Category</th>
                        <th>Date Submitted</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="grievance-table-body">
                    <?php
                    // 3. Fetch the user's recent grievances using INNER JOINs to get Category Name and Status Type
                    $grievance_query = "SELECT g.grievanceId, g.subject, g.dateSubmitted, c.categoryName, s.statusType, s.id AS status_id 
                                        FROM `grievance` g 
                                        INNER JOIN `category` c ON g.category_categoryId = c.categoryId 
                                        INNER JOIN `status` s ON g.status_id = s.id 
                                        WHERE g.user_userId = '" . $userId . "' 
                                        ORDER BY g.dateSubmitted DESC";

                    $grievance_rs = Database::search($grievance_query);
                    $grievance_num = $grievance_rs->num_rows;

                    if ($grievance_num > 0) {
                        for ($x = 0; $x < $grievance_num; $x++) {
                            $g_data = $grievance_rs->fetch_assoc();

                            // Determine the CSS class for the badge based on status ID
                            $badge_class = "pending"; // Default
                            if ($g_data["status_id"] == 1) {
                                $badge_class = "pending";
                            } else if ($g_data["status_id"] == 4) {
                                $badge_class = "resolved";
                            } else if ($g_data["status_id"] == 5) {
                                $badge_class = "rejected"; // Assuming you have a rejected CSS class
                            } else {
                                $badge_class = "in-progress"; // For status 2 and 3
                            }
                    ?>
                            <tr>
                                <td>#GRV-<?php echo $g_data["grievanceId"]; ?></td>
                                <td><?php echo htmlspecialchars($g_data["subject"]); ?></td>
                                <td><?php echo htmlspecialchars($g_data["categoryName"]); ?></td>
                                <!-- Format the DateTime from DB to a clean Date -->
                                <td><?php echo date("Y-m-d", strtotime($g_data["dateSubmitted"])); ?></td>
                                <td><span class="badge <?php echo $badge_class; ?>"><?php echo $g_data["statusType"]; ?></span></td>
                                <td>
                                    <div class="action-group" style="display:flex; gap:10px;">
                                        <button class="action-btn" onclick="window.location.href='user_track_status.php?id=<?php echo $g_data["grievanceId"]; ?>'">View Details</button>
                                        <button class="btn-delete" onclick="deleteGrievance('<?php echo $g_data["grievanceId"]; ?>')">Delete</button>
                                    </div>
                                </td>
                            </tr>
                        <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 20px;">You haven't submitted any grievances yet.</td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </div>

    <script src="assets/js/script.js"></script>
</body>

</html>