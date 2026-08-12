<?php
session_start();
require "connection.php";

// Verify user is logged in
if (!isset($_SESSION["u"])) {
    header("Location: index.php");
    exit();
}

$user = $_SESSION["u"];
$userId = $user["userId"];

// Handle Search Query from URL parameter
$searchId = "";
$grievanceData = null;
$errorMsg = "";

if (isset($_GET["id"]) && trim($_GET["id"]) !== "") {
    $searchId = trim($_GET["id"]);
    
    // Clean the input to get just the raw integer ID (removes #GRV- if typed)
    $cleanId = str_replace("#GRV-", "", strtoupper($searchId));
    $cleanId = intval($cleanId);

    // Fetch grievance details, joining category, department, and status tables
    $query = "SELECT g.*, c.categoryName, d.departmentName, s.statusType 
              FROM `grievance` g 
              INNER JOIN `category` c ON g.category_categoryId = c.categoryId 
              INNER JOIN `department` d ON g.department_departmentId = d.departmentId
              INNER JOIN `status` s ON g.status_id = s.id 
              WHERE g.grievanceId = '".$cleanId."' AND g.user_userId = '".$userId."'";
              
    $rs = Database::search($query);
    
    if ($rs->num_rows == 1) {
        $grievanceData = $rs->fetch_assoc();
    } else {
        $errorMsg = "No grievance found with this ID, or you do not have permission to view it.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Status | Public Grievance Management System</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

    <?php include "user_sidebar.php"; ?>

    <div class="main-content">
        <div class="top-header">
            <h2>Track Grievance Status</h2>
        </div>

        <!-- Search Container -->
        <div class="search-container">
            <div class="input-group">
                <label for="grievance-id">Enter Tracking ID</label>
                <!-- Keep the searched value in the input field -->
                <input type="text" id="grievance-id" placeholder="e.g. 1004 or #GRV-1004" value="<?php echo htmlspecialchars($searchId); ?>">
            </div>
            <button class="btn-search" onclick="searchGrievance()">Search Record</button>
        </div>

        <?php if ($grievanceData != null) { 
            $status_id = $grievanceData["status_id"];
        ?>
            <!-- Tracking Card (Visible only if record is found) -->
            <div class="tracking-card">
                <div class="tracking-header">
                    <div class="tracking-info">
                        <h3><?php echo htmlspecialchars($grievanceData["subject"]); ?></h3>
                        <p>Tracking ID: #GRV-<?php echo $grievanceData["grievanceId"]; ?> | Submitted: <?php echo date("Y-m-d", strtotime($grievanceData["dateSubmitted"])); ?></p>
                    </div>
                </div>

                <!-- Dynamic Timeline based on status_id (1=Pending, 2=Review, 3=Progress, 4=Resolved, 5=Rejected) -->
                <div class="timeline">
                    <div class="timeline-progress"></div>
                    
                    <div class="step <?php echo ($status_id >= 1 && $status_id != 5) ? ($status_id > 1 ? 'completed' : 'active') : ''; ?>">
                        <div class="circle"></div>
                        <div class="step-label">Pending</div>
                    </div>
                    
                    <div class="step <?php echo ($status_id >= 2 && $status_id != 5) ? ($status_id > 2 ? 'completed' : 'active') : ''; ?>">
                        <div class="circle"></div>
                        <div class="step-label">Under Review</div>
                    </div>
                    
                    <div class="step <?php echo ($status_id >= 3 && $status_id != 5) ? ($status_id > 3 ? 'completed' : 'active') : ''; ?>">
                        <div class="circle"></div>
                        <div class="step-label">In Progress</div>
                    </div>
                    
                    <?php if ($status_id == 5) { ?>
                        <!-- Alternative Step if Rejected -->
                        <div class="step active" style="color: #ef4444;">
                            <div class="circle" style="border-color: #ef4444; background-color: #ef4444;"></div>
                            <div class="step-label">Rejected</div>
                        </div>
                    <?php } else { ?>
                        <!-- Standard Resolved Step -->
                        <div class="step <?php echo ($status_id == 4) ? 'completed' : ''; ?>">
                            <div class="circle"></div>
                            <div class="step-label">Resolved</div>
                        </div>
                    <?php } ?>
                </div>

                <!-- Details Grid -->
                <div class="details-grid">
                    <div class="detail-item">
                        <label>Assigned Department</label>
                        <div><?php echo htmlspecialchars($grievanceData["departmentName"]); ?></div>
                    </div>
                    <div class="detail-item">
                        <label>Category</label>
                        <div><?php echo htmlspecialchars($grievanceData["categoryName"]); ?></div>
                    </div>
                    <div class="detail-item">
                        <label>Current Status</label>
                        <div style="font-weight:bold;"><?php echo htmlspecialchars($grievanceData["statusType"]); ?></div>
                    </div>
                    <div class="detail-item">
                        <label>Description</label>
                        <div style="color: var(--accent-color);"><?php echo htmlspecialchars($grievanceData["description"]); ?></div>
                    </div>
                </div>
            </div>

        <?php } else if (!empty($errorMsg)) { ?>
            <!-- Error Message if search fails -->
            <div class="tracking-card" style="text-align: center; color: #ef4444; padding: 40px;">
                <h3><?php echo $errorMsg; ?></h3>
            </div>
        <?php } else { ?>
            <!-- Default placeholder before searching -->
            <div class="tracking-card" style="text-align: center; color: #718096; padding: 40px;">
                <h3>Enter a Tracking ID above to view the status of your grievance.</h3>
            </div>
        <?php } ?>

    </div>

    <!-- Vanilla JS to handle the search button -->
    <script>
        function searchGrievance() {
            var searchInput = document.getElementById("grievance-id").value;
            if (searchInput.trim() !== "") {
                window.location.href = "user_track_status.php?id=" + encodeURIComponent(searchInput);
            }
        }
    </script>
</body>
</html>