<?php
session_start();
require "connection.php";

if (!isset($_SESSION["u"])) {
    echo "<script>alert('Please login first!'); window.location='index.php';</script>";
    exit();
}

$user = $_SESSION["u"];
$user_userId = $user["userId"];

$subject = $_POST["subject"];
$category_categoryId = isset($_POST["category_id"]) ? $_POST["category_id"] : "";
$department_departmentId = isset($_POST["department_id"]) ? $_POST["department_id"] : "";
$description = $_POST["description"];

if (empty($subject)) {
    echo "<script>alert('Please enter a Subject!'); window.history.back();</script>";
} else if (empty($category_categoryId)) {
    echo "<script>alert('Please select a Category!'); window.history.back();</script>";
} else if (empty($department_departmentId)) {
    echo "<script>alert('Please select a Department!'); window.history.back();</script>";
} else if (empty($description)) {
    echo "<script>alert('Please enter a Description!'); window.history.back();</script>";
} else {
    $fileName = "";
    
    // Process File Upload
    if (isset($_FILES["attachment"]) && $_FILES["attachment"]["error"] == 0) {
        $allowed = array(
            "jpg" => "image/jpeg", 
            "jpeg" => "image/jpeg", 
            "png" => "image/png", 
            "pdf" => "application/pdf", 
            "doc" => "application/msword", 
            "docx" => "application/vnd.openxmlformats-officedocument.wordprocessingml.document"
        );
        $filename = $_FILES["attachment"]["name"];
        $filetype = $_FILES["attachment"]["type"];
        $filesize = $_FILES["attachment"]["size"];
        
        // Verify file extension
        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        if (!array_key_exists(strtolower($ext), $allowed)) {
            echo "<script>alert('Error: Please select a valid file format.'); window.history.back();</script>";
            exit();
        }
        
        // Verify file size - 5MB maximum
        $maxsize = 5 * 1024 * 1024;
        if ($filesize > $maxsize) {
            echo "<script>alert('Error: File size is larger than the allowed limit (5MB).'); window.history.back();</script>";
            exit();
        }
        
        // Verify MIME type
        if (in_array($filetype, $allowed)) {
            $upload_dir = "assets/uploads/";
            if(!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $newFileName = uniqid() . "." . $ext;
            if (move_uploaded_file($_FILES["attachment"]["tmp_name"], $upload_dir . $newFileName)) {
                $fileName = $upload_dir . $newFileName;
            } else {
                echo "<script>alert('Error: There was a problem uploading your file.'); window.history.back();</script>";
                exit();
            }
        } else {
            echo "<script>alert('Error: Invalid file type.'); window.history.back();</script>";
            exit();
        }
    }

    $d = new DateTime();
    $tz = new DateTimeZone("Asia/Colombo");
    $d->setTimezone($tz);
    $dateSubmitted = $d->format("Y-m-d H:i:s");
    
    // Default status assumed to be 1 (e.g. 'Pending')
    $status_id = 1;

    Database::iud("INSERT INTO `grievance` 
        (`subject`, `description`, `attachment`, `dateSubmitted`, `user_userId`, `category_categoryId`, `department_departmentId`, `status_id`) 
        VALUES 
        ('".$subject."', '".$description."', '".$fileName."', '".$dateSubmitted."', '".$user_userId."', '".$category_categoryId."', '".$department_departmentId."', '".$status_id."')");

    echo "<script>alert('Grievance submitted successfully!'); window.location='user_dashboard.php';</script>";
}
?>
