<?php
require "connection.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Grievance | Public Grievance Management System</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>

    <!-- Sidebar Navigation -->
    <?php include "user_sidebar.php"; ?>

    <!-- Main Content Area -->
    <div class="main-content">

        <!-- Header -->
        <div class="top-header">
            <h2>Lodge a Complaint</h2>
        </div>

        <!-- Form Container -->
        <div class="form-container">
            <div class="form-header">
                <h3>Grievance Details</h3>
                <p>Please provide clear and accurate information to help us resolve your issue quickly.</p>
            </div>

            <form action="process_grievance.php" method="POST" enctype="multipart/form-data">
                <div id="g-msgdiv" class="alert-box" style="display: none;">
                    <span id="g-msg"></span>
                </div>
                <div class="form-group">
                    <label for="subject">Subject / Title</label>
                    <input type="text" id="g-subject" name="subject" required placeholder="Brief description of the issue (e.g., Broken Streetlight on Main Road)">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="category">Category</label>
                        <select id="category" name="category_id" required>
                            <option value="" disabled selected>Select a category</option>
                            <?php
                            // Query the category table
                            $category_rs = Database::search("SELECT * FROM `category`");
                            $category_num = $category_rs->num_rows;

                            // Loop through the results and generate option tags
                            for ($x = 0; $x < $category_num; $x++) {
                                $category_data = $category_rs->fetch_assoc();
                            ?>
                                <option value="<?php echo $category_data["categoryId"]; ?>">
                                    <?php echo $category_data["categoryName"]; ?>
                                </option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="department">Forward To Department</label>
                        <select id="department" name="department_id" required>
                            <option value="" disabled selected>Select relevant department</option>
                            <?php
                            // Query the department table
                            $department_rs = Database::search("SELECT * FROM `department`");
                            $department_num = $department_rs->num_rows;

                            // Loop through the results and generate option tags
                            for ($y = 0; $y < $department_num; $y++) {
                                $department_data = $department_rs->fetch_assoc();
                            ?>
                                <option value="<?php echo $department_data["departmentId"]; ?>">
                                    <?php echo $department_data["departmentName"]; ?>
                                </option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Detailed Description</label>
                    <textarea id="g-desc" placeholder="Describe your issue..." required></textarea>
                </div>

                <div class="form-group">
                    <label>Supporting Evidence (Optional)</label>
                    <div class="file-upload-wrapper">
                        <input type="file" id="g-file" accept=".jpg,.jpeg,.png,.pdf,.docx">
                        <div class="file-upload-text">
                            Drag and drop a file here or <span>browse files</span><br>
                            <small style="color: #666; margin-top: 5px; display: inline-block;">Max size: 5MB (Images, PDF, DOC)</small>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-cancel" onclick="window.history.back();">Cancel</button>
                    <button type="button" class="submit-btn" onclick="submitGrievance()">Submit Grievance</button>
                </div>

            </form>
        </div>

    </div>

    <script src="assets/js/script.js"></script>
</body>

</html>