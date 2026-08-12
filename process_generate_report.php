<?php
session_start();
require "connection.php";

// Security Check
if (!isset($_SESSION["a"])) {
    echo "<tr><td colspan='6' style='text-align:center; color:red;'>Unauthorized Request</td></tr>";
    exit();
}

// Gather POST data
$start_date = $_POST["start_date"];
$end_date = $_POST["end_date"];
$status = $_POST["status"];
$category = $_POST["category"];

// Base Query
$query = "SELECT g.grievanceId, g.subject, g.dateSubmitted, c.categoryName, d.departmentName, s.statusType 
          FROM `grievance` g 
          INNER JOIN `category` c ON g.category_categoryId = c.categoryId 
          INNER JOIN `department` d ON g.department_departmentId = d.departmentId 
          INNER JOIN `status` s ON g.status_id = s.id 
          WHERE 1=1 "; // 1=1 is a trick to make appending AND clauses easier

// 1. Date Range Filter
if (!empty($start_date) && !empty($end_date)) {
    // Adding 23:59:59 to the end date ensures it captures everything on that final day
    $query .= " AND g.dateSubmitted BETWEEN '".$start_date." 00:00:00' AND '".$end_date." 23:59:59' ";
} else if (!empty($start_date)) {
    $query .= " AND g.dateSubmitted >= '".$start_date." 00:00:00' ";
} else if (!empty($end_date)) {
    $query .= " AND g.dateSubmitted <= '".$end_date." 23:59:59' ";
}

// 2. Status Filter
if ($status != "0") {
    $query .= " AND g.status_id = '".$status."' ";
}

// 3. Category Filter
if ($category != "0") {
    $query .= " AND g.category_categoryId = '".$category."' ";
}

// Order by most recent
$query .= " ORDER BY g.dateSubmitted DESC";

$rs = Database::search($query);

if ($rs->num_rows > 0) {
    while ($data = $rs->fetch_assoc()) {
        ?>
        <tr>
            <td>#GRV-<?php echo $data["grievanceId"]; ?></td>
            <td style="font-weight: 500;"><?php echo htmlspecialchars($data["subject"]); ?></td>
            <td><?php echo htmlspecialchars($data["categoryName"]); ?></td>
            <td><?php echo htmlspecialchars($data["departmentName"]); ?></td>
            <td><?php echo date("Y-m-d H:i", strtotime($data["dateSubmitted"])); ?></td>
            <td><strong><?php echo $data["statusType"]; ?></strong></td>
        </tr>
        <?php
    }
} else {
    ?>
    <tr>
        <td colspan="6" style="text-align: center; padding: 30px; color: #718096;">
            No records found matching these filters.
        </td>
    </tr>
    <?php
}
?>