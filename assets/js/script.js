function signUp() {
    // 1. Properly fetch the values from the registration form inputs
    var fullName = document.getElementById("reg-fullname").value;
    var nic = document.getElementById("reg-nic").value;
    var phone = document.getElementById("reg-phone").value;
    var email = document.getElementById("reg-email").value;
    var username = document.getElementById("reg-username").value;
    var password = document.getElementById("reg-password").value;

    // 2. Append data matching your 'user' table columns
    var form = new FormData();
    form.append("fullName", fullName);
    form.append("NIC", nic);
    form.append("phone", phone);
    form.append("email", email);
    form.append("userName", username);
    form.append("password", password);

    // 3. Initialize Vanilla AJAX Request
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var text = request.responseText;
            var msgDiv = document.getElementById("msgdiv");
            var msgText = document.getElementById("msg");

            // Display the message container
            msgDiv.style.display = "block";
            msgText.innerHTML = text;

            // 4. Handle UI feedback using pure CSS instead of Bootstrap
            if (text.trim() === "Success") {
                msgText.innerHTML = "Registration successful! You can now sign in.";
                msgDiv.className = "alert-box success-alert";

                // Optional: Clear form or swap to login view after success
                setTimeout(() => { toggleForms(); }, 2000);
            } else {
                msgDiv.className = "alert-box error-alert";
            }
        }
    };

    request.open("POST", "process_register.php", true);
    request.send(form);
}



function signIn() {
    var username = document.getElementById("login-username").value;
    var password = document.getElementById("login-password").value;

    var form = new FormData();
    form.append("userName", username);
    form.append("password", password);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var text = request.responseText;
            var msgDiv = document.getElementById("login-msgdiv");
            var msgText = document.getElementById("login-msg");

            // Display the message container
            msgDiv.style.display = "block";

            if (text.trim() === "Success_User") {
                msgText.innerHTML = "Login successful. Redirecting to your dashboard...";
                msgDiv.className = "alert-box success-alert";
                setTimeout(() => { window.location = "user_dashboard.php"; }, 1500);

            } else if (text.trim() === "Success_Admin") {
                msgText.innerHTML = "Admin authenticated. Loading control panel...";
                msgDiv.className = "alert-box success-alert";
                setTimeout(() => { window.location = "admin_dashboard.php"; }, 1500);

            } else {
                msgText.innerHTML = text;
                msgDiv.className = "alert-box error-alert";
            }
        }
    };

    request.open("POST", "process_sign_in.php", true);
    request.send(form);
}

function submitGrievance() {
    var subject = document.getElementById("g-subject").value;
    var category = document.getElementById("category").value;
    var department = document.getElementById("department").value;
    var description = document.getElementById("g-desc").value;
    var fileUploader = document.getElementById("g-file");

    var form = new FormData();
    form.append("subject", subject);
    form.append("category", category);
    form.append("department", department);
    form.append("description", description);
    
    // Check if a file was selected before appending
    if (fileUploader.files.length > 0) {
        form.append("attachment", fileUploader.files[0]);
    }

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var text = request.responseText;
            var msgDiv = document.getElementById("g-msgdiv");
            var msgText = document.getElementById("g-msg");

            msgDiv.style.display = "block";

            if (text.trim() === "Success") {
                msgText.innerHTML = "Grievance submitted successfully!";
                msgDiv.className = "alert-box success-alert";
                
                // Clear the form fields after successful submission
                document.getElementById("g-subject").value = "";
                document.getElementById("category").value = "";
                document.getElementById("department").value = "";
                document.getElementById("g-desc").value = "";
                document.getElementById("g-file").value = "";
            } else {
                msgText.innerHTML = text;
                msgDiv.className = "alert-box error-alert";
            }
        }
    };

    request.open("POST", "process_submit_grievance.php", true);
    request.send(form);
}

// Function to update personal information
function updateProfile() {
    var fullName = document.getElementById("fullname").value;
    var nic = document.getElementById("nic").value;
    var email = document.getElementById("email").value;
    var phone = document.getElementById("phone").value;

    var form = new FormData();
    form.append("fullName", fullName);
    form.append("NIC", nic);
    form.append("email", email);
    form.append("phone", phone);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var text = request.responseText;
            var msgDiv = document.getElementById("profile-msgdiv");
            var msgText = document.getElementById("profile-msg");

            msgDiv.style.display = "block";
            msgText.innerHTML = text;

            if (text.trim() === "Success") {
                msgText.innerHTML = "Profile updated successfully!";
                msgDiv.className = "alert-box success-alert";
            } else {
                msgDiv.className = "alert-box error-alert";
            }
        }
    };

    request.open("POST", "process_update_profile.php", true);
    request.send(form);
}

// Function to change the password
function changePassword() {
    var currentPwd = document.getElementById("current-password").value;
    var newPwd = document.getElementById("new-password").value;
    var confirmPwd = document.getElementById("confirm-password").value;

    var form = new FormData();
    form.append("currentPwd", currentPwd);
    form.append("newPwd", newPwd);
    form.append("confirmPwd", confirmPwd);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var text = request.responseText;
            var msgDiv = document.getElementById("pwd-msgdiv");
            var msgText = document.getElementById("pwd-msg");

            msgDiv.style.display = "block";
            msgText.innerHTML = text;

            if (text.trim() === "Success") {
                msgText.innerHTML = "Password changed successfully!";
                msgDiv.className = "alert-box success-alert";
                
                // Clear the password fields upon success
                document.getElementById("current-password").value = "";
                document.getElementById("new-password").value = "";
                document.getElementById("confirm-password").value = "";
            } else {
                msgDiv.className = "alert-box error-alert";
            }
        }
    };

    request.open("POST", "process_change_password.php", true);
    request.send(form);
}

function updateStatus(grievanceId) {
    var statusId = document.getElementById("status-select").value;

    var form = new FormData();
    form.append("g_id", grievanceId);
    form.append("s_id", statusId);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var text = request.responseText;
            var msgDiv = document.getElementById("status-msgdiv");
            var msgText = document.getElementById("status-msg");

            msgDiv.style.display = "block";
            msgText.innerHTML = text;

            if (text.trim() === "Success") {
                msgText.innerHTML = "Status updated successfully!";
                msgDiv.className = "alert-box success-alert";
            } else {
                msgDiv.className = "alert-box error-alert";
            }
        }
    };

    request.open("POST", "process_update_status.php", true);
    request.send(form);
}

// Function to instantly search/filter the users table
function searchUsers() {
    // 1. Get the search input value and convert it to lowercase
    var input = document.getElementById("search-user");
    var filter = input.value.toLowerCase();
    
    // 2. Get the table body and all its rows (tr)
    var tableBody = document.getElementById("user-table-body");
    var tr = tableBody.getElementsByTagName("tr");

    // 3. Loop through every row in the table
    for (var i = 0; i < tr.length; i++) {
        
        // Target the specific columns we want to search (Index 1: Name, Index 2: Username, Index 3: Email)
        var tdName = tr[i].getElementsByTagName("td")[1];
        var tdUsername = tr[i].getElementsByTagName("td")[2];
        var tdEmail = tr[i].getElementsByTagName("td")[3];

        if (tdName || tdUsername || tdEmail) {
            // Get the text content of those columns
            var txtValueName = tdName.textContent || tdName.innerText;
            var txtValueUsername = tdUsername.textContent || tdUsername.innerText;
            var txtValueEmail = tdEmail.textContent || tdEmail.innerText;

            // Check if what the user typed matches ANY of those three columns
            if (txtValueName.toLowerCase().indexOf(filter) > -1 || 
                txtValueUsername.toLowerCase().indexOf(filter) > -1 || 
                txtValueEmail.toLowerCase().indexOf(filter) > -1) {
                
                tr[i].style.display = ""; // Show the row if it matches
            } else {
                tr[i].style.display = "none"; // Hide the row if it doesn't match
            }
        }
    }
}


// Function to dynamically delete a user
function deleteUser(userId) {
    if (confirm("Are you sure you want to delete this user? This action cannot be undone.")) {
        var request = new XMLHttpRequest();
        
        request.onreadystatechange = function () {
            if (request.readyState == 4 && request.status == 200) {
                var text = request.responseText;
                var msgDiv = document.getElementById("user-msgdiv");
                var msgText = document.getElementById("user-msg");

                // Show the message box
                msgDiv.style.display = "block";

                if (text.trim() === "Success") {
                    msgText.innerHTML = "User deleted successfully!";
                    msgDiv.className = "alert-box success-alert";
                    
                    // Reload the page after 1.5 seconds to refresh the table buttons
                    setTimeout(() => { window.location.reload(); }, 1500); 
                } else {
                    msgText.innerHTML = text;
                    msgDiv.className = "alert-box error-alert";
                }
            }
        };

        // Send the POST request to the PHP process
        request.open("POST", "process_delete_user.php", true);
        request.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        
        // Pass the userId to the PHP file
        request.send("id=" + userId);
    }
}

// Function to dynamically delete a grievance
function deleteGrievance(grievanceId) {
    if (confirm("Are you sure you want to delete this grievance? This action cannot be undone.")) {
        var request = new XMLHttpRequest();
        
        request.onreadystatechange = function () {
            if (request.readyState == 4 && request.status == 200) {
                var text = request.responseText;
                var msgDiv = document.getElementById("delete-msgdiv");
                var msgText = document.getElementById("delete-msg");

                // Show the message box
                msgDiv.style.display = "block";

                if (text.trim() === "Success") {
                    msgText.innerHTML = "Grievance deleted successfully!";
                    msgDiv.className = "alert-box success-alert";
                    
                    // Reload the page after 1.5 seconds to refresh the table
                    setTimeout(() => { window.location.reload(); }, 1500); 
                } else {
                    msgText.innerHTML = text;
                    msgDiv.className = "alert-box error-alert";
                }
            }
        };

        // Send the POST request to the PHP process
        request.open("POST", "process_delete_grievance.php", true);
        request.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        
        // Pass the grievanceId to the PHP file
        request.send("id=" + grievanceId);
    }
}



// Function to instantly filter the All Grievances table
function searchAllGrievances() {
    // Get the search input value and convert to lowercase
    var input = document.getElementById("search-all-grievances");
    var filter = input.value.toLowerCase();
    
    // Target the table body and get all rows
    var tableBody = document.getElementById("all-grievance-table-body");
    var tr = tableBody.getElementsByTagName("tr");

    // Loop through every row
    for (var i = 0; i < tr.length; i++) {
        
        // Target the relevant columns: 0 (ID), 1 (Subject), 2 (Citizen), 3 (Category)
        var tdId = tr[i].getElementsByTagName("td")[0];
        var tdSubject = tr[i].getElementsByTagName("td")[1];
        var tdCitizen = tr[i].getElementsByTagName("td")[2];
        var tdCategory = tr[i].getElementsByTagName("td")[3];

        if (tdId || tdSubject || tdCitizen || tdCategory) {
            
            var txtId = tdId.textContent || tdId.innerText;
            var txtSubject = tdSubject.textContent || tdSubject.innerText;
            var txtCitizen = tdCitizen.textContent || tdCitizen.innerText;
            var txtCategory = tdCategory.textContent || tdCategory.innerText;

            // Check if the typed search string exists in ANY of these columns
            if (txtId.toLowerCase().indexOf(filter) > -1 || 
                txtSubject.toLowerCase().indexOf(filter) > -1 || 
                txtCitizen.toLowerCase().indexOf(filter) > -1 || 
                txtCategory.toLowerCase().indexOf(filter) > -1) {
                
                tr[i].style.display = ""; // Show matching row
            } else {
                tr[i].style.display = "none"; // Hide non-matching row
            }
        }
    }
}

// Function to generate the customized report
function generateReport() {
    var startDate = document.getElementById("r-start-date").value;
    var endDate = document.getElementById("r-end-date").value;
    var statusId = document.getElementById("r-status").value;
    var categoryId = document.getElementById("r-category").value;

    var form = new FormData();
    form.append("start_date", startDate);
    form.append("end_date", endDate);
    form.append("status", statusId);
    form.append("category", categoryId);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            // Display the generated table rows
            document.getElementById("report-table-body").innerHTML = request.responseText;
            
            // Show a report title for printing purposes
            var title = document.getElementById("report-title");
            title.style.display = "block";
            title.innerHTML = "Grievance Report (Generated on " + new Date().toLocaleDateString() + ")";
        }
    };

    request.open("POST", "process_generate_report.php", true);
    request.send(form);
}