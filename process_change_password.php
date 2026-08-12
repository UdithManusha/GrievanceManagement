<?php
session_start();
require "connection.php";

if (!isset($_SESSION["u"])) {
    echo "Session expired. Please log in again.";
    exit();
}

$userId = $_SESSION["u"]["userId"];
$currentPwd = $_POST["currentPwd"];
$newPwd = $_POST["newPwd"];
$confirmPwd = $_POST["confirmPwd"];

// Validation
if (empty($currentPwd)) {
    echo ("Please enter your current password.");
} else if (empty($newPwd)) {
    echo ("Please enter a new password.");
} else if (strlen($newPwd) < 5 || strlen($newPwd) > 20) {
    echo ("New password must be between 5-20 characters.");
} else if (empty($confirmPwd)) {
    echo ("Please confirm your new password.");
} else if ($newPwd !== $confirmPwd) {
    echo ("New password and confirm password do not match.");
} else {

    // Verify if the current password matches the database
    $user_rs = Database::search("SELECT `password` FROM `user` WHERE `userId`='".$userId."'");
    $userData = $user_rs->fetch_assoc();

    if ($userData["password"] !== $currentPwd) {
        echo ("The current password you entered is incorrect.");
    } else {
        // Prevent changing to the exact same password
        if ($currentPwd === $newPwd) {
            echo ("Your new password cannot be the same as your current password.");
        } else {
            // Update the password in the database
            Database::iud("UPDATE `user` SET `password`='".$newPwd."' WHERE `userId`='".$userId."'");
            
            // Update the session array
            $_SESSION["u"]["password"] = $newPwd;

            echo "Success";
        }
    }
}
?>