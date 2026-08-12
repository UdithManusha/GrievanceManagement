<?php
session_start();
require "connection.php";

// Security Check: Ensure only admins can perform this action
if (!isset($_SESSION["a"])) {
    echo "Unauthorized Request";
    exit();
}

if (isset($_POST["id"]) && isset($_POST["current_status"])) {
    $id = $_POST["id"];
    $current_status = $_POST["current_status"];
    
    // Determine the new status
    // If the current status is 1 (Active), change it to 2 (Inactive/Blocked). Otherwise, change to 1.
    $new_status = ($current_status == 1) ? 2 : 1;
    
    // Update the user table in the database
    Database::iud("UPDATE `user` SET `user_status_id` = '".$new_status."' WHERE `userId` = '".$id."'");
    
    echo "Success";
    
} else {
    echo "Missing Data";
}
?>