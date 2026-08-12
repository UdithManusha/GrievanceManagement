?php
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
    <title>Generate Reports | Public Grievance Management System</title>
    <link rel="stylesheet" href="assets/css/styles.css">    
    <!-- Quick Print CSS to hide sidebar and header during printing -->
    <style>
        @media print {
            .sidebar, .top-header, .report-filters, .logout-btn, .print-btn {
                display: none !important;
            }
            .main-content {
                margin-left: 0 !important;
                width: 100% !important;
                padding: 0 !important;
            }
            body {
                background-color: white;
            }
            .table-container {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar Navigation -->
    <?php include "admin_sidebar.php"; ?>

    <!-- Main Content Area -->
    <div class="main-content">
        
        <div class="top-header">
            <h2>System Reports</h2>
            <button class="btn-primary print-btn" onclick="window.print()">Print / Save PDF</button>
        </div>

        <!-- Filter Controls -->
        <div class="settings-card report-filters" style="margin-bottom: 20px;">
            <div style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;">
                
                <div class="form-group" style="flex: 1; min-width: 150px;">
                    <label>Start Date</label>
                    <input type="date" id="r-start-date">
                </div>
                
                <div class="form-group" style="flex: 1; min-width: 150px;">
                    <label>End Date</label>
                    <input type="date" id="r-end-date">
                </div>

                <div class="form-group" style="flex: 1; min-width: 150px;">
                    <label>Status</label>
                    <select id="r-status">
                        <option value="0">All Statuses</option>
                        <?php
                        $status_rs = Database::search("SELECT * FROM `status`");
                        while ($s_data = $status_rs->fetch_assoc()) {
                            echo "<option value='".$s_data["id"]."'>".$s_data["statusType"]."</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group" style="flex: 1; min-width: 150px;">
                    <label>Category</label>
                    <select id="r-category">
                        <option value="0">All Categories</option>
                        <?php
                        $cat_rs = Database::search("SELECT * FROM `category`");
                        while ($c_data = $cat_rs->fetch_assoc()) {
                            echo "<option value='".$c_data["categoryId"]."'>".$c_data["categoryName"]."</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group" style="flex: 1; min-width: 150px;">
                    <button class="btn-primary" style="width: 100%; padding: 12px;" onclick="generateReport()">Generate Report</button>
                </div>
            </div>
        </div>

        <!-- Report Data Table -->
        <div class="table-container" id="printable-area">
            <h3 id="report-title" style="margin-bottom: 15px; display: none;">Grievance Report</h3>
            <table>
                <thead>
                    <tr>
                        <th>Tracking ID</th>
                        <th>Subject</th>
                        <th>Category</th>
                        <th>Department</th>
                        <th>Date Submitted</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="report-table-body">
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 30px; color: #718096;">
                            Select your filters and click "Generate Report" to view data.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>