<?php
session_start();
require "connection.php";

if (!isset($_SESSION["u"])) {
    echo "Session expired. Please log in again.";
    exit();
}

$userId = $_SESSION["u"]["userId"];
$fullName = $_POST["fullName"];
$nic = $_POST["NIC"];
$email = $_POST["email"];
$phone = $_POST["phone"];

// Validation
if (empty($fullName)) {
    echo ("Please enter your Full Name.");
} else if (strlen($fullName) > 100) {
    echo ("Full Name must have less than 100 characters.");
} else if (empty($nic)) {
    echo ("Please enter your NIC.");
} else if (strlen($nic) < 10 || strlen($nic) > 12) {
    echo ("Invalid NIC format.");
} else if (empty($email)) {
    echo ("Please enter your Email.");
} else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo ("Invalid Email Address.");
} else if (empty($phone)) {
    echo ("Please enter your Phone Number.");
} else if (strlen($phone) != 10) {
    echo ("Phone Number must have exactly 10 digits.");
} else if (!preg_match("/07[0,1,2,4,5,6,7,8][0-9]{7}/", $phone)) {
    echo ("Invalid Sri Lankan Mobile Number.");
} else {

    // Check if the new email, phone, or NIC already belongs to ANOTHER user
    $check_rs = Database::search("SELECT * FROM `user` WHERE (`email`='".$email."' OR `phone`='".$phone."' OR `NIC`='".$nic."') AND `userId` != '".$userId."'");
    
    if ($check_rs->num_rows > 0) {
        echo ("The Email, Phone, or NIC provided is already registered to another account.");
    } else {
        // Update database
        Database::iud("UPDATE `user` SET `fullName`='".$fullName."', `NIC`='".$nic."', `email`='".$email."', `phone`='".$phone."' WHERE `userId`='".$userId."'");

        // Update the active session variables to reflect changes globally
        $_SESSION["u"]["fullName"] = $fullName;
        $_SESSION["u"]["NIC"] = $nic;
        $_SESSION["u"]["email"] = $email;
        $_SESSION["u"]["phone"] = $phone;

        echo "Success";
    }
}
?>