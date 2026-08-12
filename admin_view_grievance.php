<?php
session_start();
require "connection.php";

// Verify Admin is logged in
if (!isset($_SESSION["a"])) {
    header("Location: index.php");
    exit();
}

$admin = $_SESSION["a"];

// Check if a grievance ID was passed in the URL
if (!isset($_GET["id"]) || trim($_GET["id"]) === "") {
    echo "Invalid Grievance ID.";
    exit();
}

$grievanceId = intval($_GET["id"]);

// Fetch all grievance details by joining user, category, department, and status tables
$query = "SELECT g.*, u.fullName, u.email, u.phone, u.NIC, c.categoryName, d.departmentName, s.statusType 
          FROM `grievance` g 
          INNER JOIN `user` u ON g.user_userId = u.userId 
          INNER JOIN `category` c ON g.category_categoryId = c.categoryId 
          INNER JOIN `department` d ON g.department_departmentId = d.departmentId 
          INNER JOIN `status` s ON g.status_id = s.id 
          WHERE g.grievanceId = '" . $grievanceId . "'";

$rs = Database::search($query);

if ($rs->num_rows != 1) {
    echo "Grievance not found.";
    exit();
}

$g_data = $rs->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Grievance | Admin Panel</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        .grid-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }

        .attachment-box {
            margin-top: 15px;
            padding: 10px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            background-color: #f8fafc;
            text-align: center;
        }

        .attachment-box img {
            max-width: 100%;
            height: auto;
            border-radius: 4px;
        }
    </style>
</head>

<body>

    <?php include "admin_sidebar.php"; ?>

    <div class="main-content">
        <div class="top-header">
            <h2>Grievance Details: #GRV-<?php echo $g_data["grievanceId"]; ?></h2>
            <button class="btn-search" onclick="window.location.href='admin_dashboard.php'">Back to Dashboard</button>
        </div>

        <div class="grid-container">
            <!-- Left Column: Grievance & User Info -->
            <div>
                <div class="settings-card">
                    <h3>Issue Details</h3>
                    <div class="details-grid">
                        <div class="detail-item">
                            <label>Subject</label>
                            <div style="font-weight: bold;"><?php echo htmlspecialchars($g_data["subject"]); ?></div>
                        </div>
                        <div class="detail-item">
                            <label>Date Submitted</label>
                            <div><?php echo $g_data["dateSubmitted"]; ?></div>
                        </div>
                        <div class="detail-item">
                            <label>Category</label>
                            <div><?php echo htmlspecialchars($g_data["categoryName"]); ?></div>
                        </div>
                        <div class="detail-item">
                            <label>Assigned Department</label>
                            <div><?php echo htmlspecialchars($g_data["departmentName"]); ?></div>
                        </div>
                        
                    </div>

                    <div style="margin-top: 20px;">
                        <label style="color: #718096; font-size: 13px; font-weight: 600;">Description</label>
                        <p style="color: #1a202c; margin-top: 5px; padding: 15px; background: #f8fafc; border-radius: 6px; border: 1px solid #e2e8f0;">
                            <?php echo nl2br(htmlspecialchars($g_data["description"])); ?>
                        </p>
                    </div>
                </div>

                <div class="settings-card" style="margin-top: 20px;">
                    <h3>Citizen Information</h3>
                    <div class="details-grid">
                        <div class="detail-item">
                            <label>Full Name</label>
                            <div><?php echo htmlspecialchars($g_data["fullName"]); ?></div>
                        </div>
                        <div class="detail-item">
                            <label>NIC</label>
                            <div><?php echo htmlspecialchars($g_data["NIC"]); ?></div>
                        </div>
                        <div class="detail-item">
                            <label>Phone Number</label>
                            <div><?php echo htmlspecialchars($g_data["phone"]); ?></div>
                        </div>
                        <div class="detail-item">
                            <label>Email</label>
                            <div><?php echo htmlspecialchars($g_data["email"]); ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Status Update & Attachments -->
            <div>
                <div class="settings-card">
                    <h3>Update Status</h3>
                    <div id="status-msgdiv" class="alert-box" style="display: none;">
                        <span id="status-msg"></span>
                    </div>

                    <div class="form-group">
                        <label for="status-select">Current Status</label>
                        <select id="status-select" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px;">
                            <?php
                            // Fetch all statuses to populate the dropdown
                            $status_rs = Database::search("SELECT * FROM `status`");
                            while ($s_data = $status_rs->fetch_assoc()) {
                                // Auto-select the current status
                                $selected = ($s_data["id"] == $g_data["status_id"]) ? "selected" : "";
                                echo "<option value='" . $s_data["id"] . "' " . $selected . ">" . $s_data["statusType"] . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <button class="btn-update" style="width: 100%;" onclick="updateStatus(<?php echo $grievanceId; ?>)">Update Status</button>
                </div>

                <div class="settings-card" style="margin-top: 20px;">
                    <h3>Attachment Evidence</h3>
                    <div class="attachment-box">
                        <?php
                        if (!empty($g_data["attachment"])) {
                            // Assuming the attachment is an image for this layout
                            // If it's a PDF, you could change this to an <a href> download link
                            echo "<img src='" . $g_data["attachment"] . "' alt='Grievance Evidence' />";
                            echo "<br><a href='" . $g_data["attachment"] . "' target='_blank' style='color: #2b6cb0; text-decoration: none; font-size: 13px; font-weight:bold; display:block; margin-top:10px;'>View Full Image</a>";
                        } else {
                            echo "<p style='color: #718096; margin: 10px 0;'>No attachments provided.</p>";
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="assets/js/script.js"></script>
</body>

</html>