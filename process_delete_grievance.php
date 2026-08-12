<?php
session_start();
require "connection.php";

// Security Check: Ensure either admin or user is logged in
if (!isset($_SESSION["a"]) && !isset($_SESSION["u"])) {
    echo "Unauthorized Request";
    exit();
}

if (isset($_POST["id"])) {
    $id = $_POST["id"];
    
    // First, let's fetch the grievance to check ownership and delete its attachment file if it exists
    $rs = Database::search("SELECT * FROM `grievance` WHERE `grievanceId` = '".$id."'");
    if ($rs->num_rows == 1) {
        $g_data = $rs->fetch_assoc();
        
        // If a normal user is logged in, they can only delete their own grievance
        if (isset($_SESSION["u"]) && !isset($_SESSION["a"])) {
            if ($g_data["user_userId"] != $_SESSION["u"]["userId"]) {
                echo "Unauthorized to delete this grievance.";
                exit();
            }
        }
        
        // Check if there is an attachment and if the file exists
        if (!empty($g_data["attachment"]) && file_exists($g_data["attachment"])) {
            unlink($g_data["attachment"]);
        }
        
        // Delete the grievance table entry
        Database::iud("DELETE FROM `grievance` WHERE `grievanceId` = '".$id."'");
        
        echo "Success";
    } else {
        echo "Grievance not found.";
    }
} else {
    echo "Missing Data";
}
?>
