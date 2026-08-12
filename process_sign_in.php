<?php
session_start();
require "connection.php";

$userName = $_POST["userName"];
$password = $_POST["password"];

if (empty($userName)) {
    echo ("Please enter your Username!");
} else if (empty($password)) {
    echo ("Please enter your Password!");
} else {

    // 1. Check the Ordinary Users Table First
    $user_rs = Database::search("SELECT * FROM `user` WHERE `userName`='".$userName."' AND `password`='".$password."'");
    $user_num = $user_rs->num_rows;

    if ($user_num == 1) {
        $user_data = $user_rs->fetch_assoc();
        $_SESSION["u"] = $user_data;
        echo ("Success_User");
        
    } else {
        
        // 2. If not an ordinary user, check the Admin Table
        $admin_rs = Database::search("SELECT * FROM `admin` WHERE `userName`='".$userName."' AND `password`='".$password."'");
        $admin_num = $admin_rs->num_rows;

        if ($admin_num == 1) {
            $admin_data = $admin_rs->fetch_assoc();
            $_SESSION["a"] = $admin_data;
            echo ("Success_Admin");
            
        } else {
            // 3. If no match is found in either table
            echo ("Invalid Username or Password!");
        }
    }
}
?>