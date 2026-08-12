<?php
session_start();
require "connection.php";

// Security check: Only admins can perform this action
if (!isset($_SESSION["a"])) {
    echo "Unauthorized access.";
    exit();
}

if (isset($_POST["g_id"]) && isset($_POST["s_id"])) {
    $grievanceId = intval($_POST["g_id"]);
    $statusId = intval($_POST["s_id"]);

    // Ensure the new status exists in the status table before updating
    $checkStatus = Database::search("SELECT * FROM `status` WHERE `id`='".$statusId."'");
    
    if ($checkStatus->num_rows == 1) {
        
        // Update the database
        Database::iud("UPDATE `grievance` SET `status_id`='".$statusId."' WHERE `grievanceId`='".$grievanceId."'");
        
        echo "Success";
        
    } else {
        echo "Invalid Status Selection.";
    }
} else {
    echo "Missing Data.";
}
?>