<?php
session_start();
require "connection.php";

// Security Check: Ensure only admins can perform this action
if (!isset($_SESSION["a"])) {
    echo "Unauthorized Request";
    exit();
}

if (isset($_POST["id"])) {
    $id = $_POST["id"];
    
    // First, delete grievances associated with the user to prevent foreign key constraint failures
    Database::iud("DELETE FROM `grievance` WHERE `user_userId` = '".$id."'");
    
    // Then, delete the user table in the database
    Database::iud("DELETE FROM `user` WHERE `userId` = '".$id."'");
    
    echo "Success";
    
} else {
    echo "Missing Data";
}
?>
