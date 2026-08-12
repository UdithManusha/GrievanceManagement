<?php

require "connection.php";

$fullName = $_POST["fullName"];
$nic = $_POST["NIC"];
$phone = $_POST["phone"];
$email = $_POST["email"];
$userName = $_POST["userName"];
$password = $_POST["password"];

if (empty($fullName)) {
    echo ("Please enter your Full Name !!!");
} else if (strlen($fullName) > 100) {
    echo ("Full Name must have less than 100 characters");
} else if (empty($nic)) {
    echo ("Please enter your NIC !!!");
} else if (strlen($nic) < 10 || strlen($nic) > 12) {
    echo ("Invalid NIC format !!!");
} else if (empty($phone)) {
    echo ("Please enter your Phone Number !!!");
} else if (strlen($phone) != 10) {
    echo ("Phone Number must have exactly 10 digits");
} else if (!preg_match("/07[0,1,2,4,5,6,7,8][0-9]{7}/", $phone)) {
    echo ("Invalid Sri Lankan Mobile Number !!!");
} else if (empty($email)) {
    echo ("Please enter your Email !!!");
} else if (strlen($email) > 100) {
    echo ("Email must have less than 100 characters");
} else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo ("Invalid Email Address !!!");
} else if (empty($userName)) {
    echo ("Please enter your Username !!!");
} else if (strlen($userName) > 45) {
    echo ("Username must have less than 45 characters");
} else if (empty($password)) {
    echo ("Please enter your Password !!!");
} else if (strlen($password) < 5 || strlen($password) > 20) {
    echo ("Password must be between 5-20 characters");
} else {

    // Check if a user already exists with the same unique identifiers
    $rs = Database::search("SELECT * FROM `user` WHERE `email`='".$email."' OR `phone` = '".$phone."' OR `NIC` = '".$nic."' OR `userName` = '".$userName."' ");
    $n = $rs->num_rows;

    if ($n > 0) {
        echo ("A user with the same Email, Phone, NIC, or Username already exists!");
    } else {
        
        // Insert data strictly according to your ER diagram structure
        Database::iud("INSERT INTO `user` 
        (`fullName`, `NIC`, `email`, `phone`, `userName`, `password`) VALUES 
        ('".$fullName."', '".$nic."', '".$email."', '".$phone."', '".$userName."', '".$password."') ");

        echo "Success";
    }

}

?>