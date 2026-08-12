<?php
session_start();
require "connection.php";

// Ensure the user is actually logged in
if (isset($_SESSION["u"])) {
    
    $userId = $_SESSION["u"]["userId"]; // Get the logged-in user's ID
    
    $subject = $_POST["subject"];
    $category = $_POST["category"];
    $department = $_POST["department"];
    $description = $_POST["description"];

    if (empty($subject)) {
        echo "Please enter a subject for your grievance.";
    } else if (strlen($subject) > 45) {
        echo "Subject must be less than 45 characters.";
    } else if (empty($category)) {
        echo "Please select a category.";
    } else if (empty($department)) {
        echo "Please select a relevant department.";
    } else if (empty($description)) {
        echo "Please provide a description of the issue.";
    } else {

        $fileName = ""; // Default empty string if no file is uploaded

        // Handle File Upload
        if (isset($_FILES["attachment"])) {
            $file = $_FILES["attachment"];
            
            $allowed_image_extensions = array("image/jpeg", "image/png", "image/jpg", "application/pdf", "application/vnd.openxmlformats-officedocument.wordprocessingml.document");
            $file_ex = $file["type"];

            if (!in_array($file_ex, $allowed_image_extensions)) {
                echo "Invalid file type. Please upload a JPG, PNG, PDF, or DOCX file.";
                exit();
            } else {
                // Create a unique file name to prevent overriding
                $new_file_extention = "";
                if ($file_ex == "image/jpeg" || $file_ex == "image/jpg") {
                    $new_file_extention = ".jpg";
                } else if ($file_ex == "image/png") {
                    $new_file_extention = ".png";
                } else if ($file_ex == "application/pdf") {
                    $new_file_extention = ".pdf";
                } else if ($file_ex == "application/vnd.openxmlformats-officedocument.wordprocessingml.document") {
                    $new_file_extention = ".docx";
                }

                $fileName = "assets/uploads/" . uniqid() . $new_file_extention;
                
                
                // Make sure you create an 'assets/uploads' folder in your project directory!
                move_uploaded_file($file["tmp_name"], $fileName);
            }
        }

        // Get Current Date and Time
        $d = new DateTime();
        $tz = new DateTimeZone("Asia/Colombo");
        $d->setTimezone($tz);
        $dateSubmitted = $d->format("Y-m-d H:i:s");

        // Default status ID for a new grievance (Assuming 1 = Pending in your status table)
        $status_id = 1;

        // Insert into database matching your ER Diagram exact columns
        Database::iud("INSERT INTO `grievance` 
        (`subject`, `description`, `attachment`, `dateSubmitted`, `user_userId`, `category_categoryId`, `department_departmentId`, `status_id`) 
        VALUES 
        ('".$subject."', '".$description."', '".$fileName."', '".$dateSubmitted."', '".$userId."', '".$category."', '".$department."', '".$status_id."')");

        echo "Success";
    }

} else {
    echo "You must be logged in to submit a grievance.";
}
?>