<?php
session_start();
require "connection.php";

// Verify if the Admin is logged in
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
    <title>All Grievances | Public Grievance Management System</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

    <!-- Sidebar Navigation -->
    <?php include "admin_sidebar.php"; ?>

    <!-- Main Content Area -->
    <div class="main-content">
        
        <div class="top-header">
            <h2>All Grievances Database</h2>
        </div>

        <div id="delete-msgdiv" class="alert-box" style="display: none; margin-bottom: 20px;">
            <span id="delete-msg"></span>
        </div>

        <!-- Data Table -->
        <div class="table-container">
            <div class="table-controls" style="margin-bottom: 20px;">
                <!-- Search Bar -->
                <input type="text" class="search-bar" id="search-all-grievances" placeholder="Search by ID, Subject, Citizen Name, or Category..." onkeyup="searchAllGrievances()" style="width: 100%; max-width: 500px;">
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Tracking ID</th>
                        <th>Subject</th>
                        <th>Citizen</th>
                        <th>Category</th>
                        <th>Date Submitted</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="all-grievance-table-body">
                    <?php
                    // Fetch all grievances, joining category, status, and user tables
                    $query = "SELECT g.grievanceId, g.subject, g.dateSubmitted, c.categoryName, s.statusType, s.id AS status_id, u.fullName 
                              FROM `grievance` g 
                              INNER JOIN `category` c ON g.category_categoryId = c.categoryId 
                              INNER JOIN `status` s ON g.status_id = s.id 
                              INNER JOIN `user` u ON g.user_userId = u.userId
                              ORDER BY g.dateSubmitted DESC";
                              
                    $rs = Database::search($query);
                    
                    if ($rs->num_rows > 0) {
                        while ($g_data = $rs->fetch_assoc()) {
                            
                            // Determine the CSS class based on status
                            $badge_class = "pending";
                            if ($g_data["status_id"] == 1) {
                                $badge_class = "pending";
                            } else if ($g_data["status_id"] == 2 || $g_data["status_id"] == 3) {
                                $badge_class = "progress"; // Use your in-progress/review class here
                            } else if ($g_data["status_id"] == 4) {
                                $badge_class = "resolved";
                            } else if ($g_data["status_id"] == 5) {
                                $badge_class = "rejected";
                            }
                            ?>
                            <tr>
                                <td>#GRV-<?php echo $g_data["grievanceId"]; ?></td>
                                <td style="font-weight: 500;"><?php echo htmlspecialchars($g_data["subject"]); ?></td>
                                <td><?php echo htmlspecialchars($g_data["fullName"]); ?></td>
                                <td><?php echo htmlspecialchars($g_data["categoryName"]); ?></td>
                                <td><?php echo date("Y-m-d", strtotime($g_data["dateSubmitted"])); ?></td>
                                <td><span class="badge <?php echo $badge_class; ?>"><?php echo $g_data["statusType"]; ?></span></td>
                                <td>
                                    <!-- Link to the view grievance page -->
                                    <div class="action-group" style="display:flex; gap:10px;">
                                        <button class="action-btn" onclick="window.location.href='admin_view_grievance.php?id=<?php echo $g_data['grievanceId']; ?>'">View</button>
                                        <button class="btn-delete" onclick="deleteGrievance('<?php echo $g_data['grievanceId']; ?>')">Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 30px; color: #718096;">No grievances found in the system.</td>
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