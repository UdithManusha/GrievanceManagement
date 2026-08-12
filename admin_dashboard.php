<?php
session_start();
require "connection.php";

// 1. Verify if the Admin is actually logged in
if (!isset($_SESSION["a"])) {
    header("Location: index.php");
    exit();
}

$admin = $_SESSION["a"];

// 2. Fetch Dashboard Statistics
// Total Grievances
$total_rs = Database::search("SELECT COUNT(*) AS total FROM `grievance`");
$total_data = $total_rs->fetch_assoc();
$total_grievances = $total_data["total"];

// Pending Triage (status_id = 1)
$pending_rs = Database::search("SELECT COUNT(*) AS total FROM `grievance` WHERE `status_id` = '1'");
$pending_data = $pending_rs->fetch_assoc();
$total_pending = $pending_data["total"];

// In Progress (status_id = 3)
$progress_rs = Database::search("SELECT COUNT(*) AS total FROM `grievance` WHERE `status_id` = '3'");
$progress_data = $progress_rs->fetch_assoc();
$total_progress = $progress_data["total"];

// Resolved This Month (status_id = 4 filtered by current month and year)
$resolved_rs = Database::search("SELECT COUNT(*) AS total FROM `grievance` WHERE `status_id` = '4' AND MONTH(`dateSubmitted`) = MONTH(CURRENT_DATE()) AND YEAR(`dateSubmitted`) = YEAR(CURRENT_DATE())");
$resolved_data = $resolved_rs->fetch_assoc();
$total_resolved = $resolved_data["total"];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Public Grievance Management System</title>

    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>

    <!-- Sidebar Navigation -->
    <?php include "admin_sidebar.php"; ?>

    <!-- Main Content Area -->
    <div class="main-content">

        <!-- Header -->
        <div class="top-header">
            <h2>System Overview</h2>
            <div class="admin-profile">
                Logged in as: <strong><?php echo htmlspecialchars($admin["fullName"]); ?></strong>
            </div>
        </div>

        <!-- Dashboard Widgets -->
        <div class="dashboard-cards">
            <div class="card">
                <h3>Total Grievances</h3>
                <div class="value"><?php echo $total_grievances; ?></div>
            </div>
            <div class="card">
                <h3>Pending Triage</h3>
                <div class="value" style="color: var(--status-pending);"><?php echo $total_pending; ?></div>
            </div>
            <div class="card">
                <h3>In Progress</h3>
                <div class="value" style="color: var(--status-progress);"><?php echo $total_progress; ?></div>
            </div>
            <div class="card">
                <h3>Resolved (This Month)</h3>
                <div class="value" style="color: var(--status-resolved);"><?php echo $total_resolved; ?></div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="table-container">
            <div class="table-header">
                <h3>Recent Grievances</h3>
                <input type="text" class="search-bar" id="admin-search-input" placeholder="Search by Subject or ID..." onkeyup="searchAdminGrievances()">
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Subject</th>
                        <th>Category</th>
                        <th>Date Submitted</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="admin-grievance-table">
                    <?php
                    // 3. Fetch recent grievances using INNER JOINs to get Category and Status Type
                    $grievance_query = "SELECT g.grievanceId, g.subject, g.dateSubmitted, c.categoryName, s.statusType, s.id AS status_id 
                                        FROM `grievance` g 
                                        INNER JOIN `category` c ON g.category_categoryId = c.categoryId 
                                        INNER JOIN `status` s ON g.status_id = s.id 
                                        ORDER BY g.dateSubmitted DESC LIMIT 15"; // Showing latest 15 by default

                    $grievance_rs = Database::search($grievance_query);
                    $grievance_num = $grievance_rs->num_rows;

                    if ($grievance_num > 0) {
                        for ($x = 0; $x < $grievance_num; $x++) {
                            $g_data = $grievance_rs->fetch_assoc();

                            // Determine the CSS class and Button Text based on status
                            $badge_class = "pending";
                            $btn_text = "Review";

                            if ($g_data["status_id"] == 1) {
                                $badge_class = "pending";
                                $btn_text = "Review";
                            } else if ($g_data["status_id"] == 2) {
                                $badge_class = "review"; // Assuming you have a 'review' class in CSS
                                $btn_text = "Update";
                            } else if ($g_data["status_id"] == 3) {
                                $badge_class = "progress"; // Assuming you have a 'progress' class in CSS
                                $btn_text = "Update";
                            } else if ($g_data["status_id"] == 4) {
                                $badge_class = "resolved";
                                $btn_text = "View";
                            } else if ($g_data["status_id"] == 5) {
                                $badge_class = "rejected";
                                $btn_text = "View";
                            }
                    ?>
                            <tr>
                                <td>#GRV-<?php echo $g_data["grievanceId"]; ?></td>
                                <td><?php echo htmlspecialchars($g_data["subject"]); ?></td>
                                <td><?php echo htmlspecialchars($g_data["categoryName"]); ?></td>
                                <!-- Clean up Date Output -->
                                <td><?php echo date("Y-m-d", strtotime($g_data["dateSubmitted"])); ?></td>
                                <td><span class="badge <?php echo $badge_class; ?>"><?php echo $g_data["statusType"]; ?></span></td>
                                <td>
                                    <!-- Action Button properly linked to the admin view page -->
                                    <button class="action-btn" onclick="window.location.href='admin_view_grievance.php?id=<?php echo $g_data['grievanceId']; ?>'">
                                        <?php echo $btn_text; ?>
                                    </button>
                                </td>
                            </tr>
                        <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 20px;">No grievances found in the system.</td>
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