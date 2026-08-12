<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register | Public Grievance Management System</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>

    <div class="auth-container">

        <!-- SIGN IN FORM -->
        <div id="signInForm" class="auth-form active">
            <div class="auth-header">
                <h2>Welcome Back</h2>
                <p>Sign in to track your grievances</p>
            </div>

            <form action="login.php" method="POST">
                <div class="input-group">
                    <label for="login-username">Username</label>
                    <input type="text" id="login-username" name="username" required placeholder="Enter your username">
                </div>

                <div class="input-group">
                    <label for="login-password">Password</label>
                    <input type="password" id="login-password" name="password" required placeholder="Enter your password">
                </div>

                <!-- Add this inside the signInForm, just above the submit button -->
                <div id="login-msgdiv" class="alert-box" style="display: none;">
                    <span id="login-msg"></span>
                </div>

                <!-- Change your button to this -->
                <button type="button" class="submit-btn" onclick="signIn()">Sign In</button>
            </form>

            <div class="toggle-text">
                Don't have an account? <span onclick="toggleForms()">Create Account</span>
            </div>
        </div>

        <!-- SIGN UP FORM -->
        <div id="signUpForm" class="auth-form">
            <div class="auth-header">
                <h2>Create Account</h2>
                <p>Register to submit a new public grievance</p>
            </div>

            <form action="register.php" method="POST">
                <div class="input-group">
                    <label for="reg-fullname">Full Name</label>
                    <input type="text" id="reg-fullname" name="fullname" required placeholder="John Doe">
                </div>

                <div class="input-row">
                    <div class="input-group">
                        <label for="reg-nic">NIC Number</label>
                        <input type="text" id="reg-nic" name="nic" required placeholder="e.g. 199912345678">
                    </div>
                    <div class="input-group">
                        <label for="reg-phone">Phone Number</label>
                        <input type="tel" id="reg-phone" name="phone" required placeholder="07XXXXXXXX">
                    </div>
                </div>

                <div class="input-group">
                    <label for="reg-email">Email Address</label>
                    <input type="email" id="reg-email" name="email" required placeholder="john@example.com">
                </div>

                <div class="input-row">
                    <div class="input-group">
                        <label for="reg-username">Username</label>
                        <input type="text" id="reg-username" name="username" required placeholder="johndoe">
                    </div>

                    <div class="input-group">
                        <label for="reg-password">Password</label>
                        <input type="password" id="reg-password" name="password" required placeholder="Create password">
                    </div>
                </div>

                <!-- Hidden input to set default UserType to 'Ordinary User' based on your DB spec -->
                <input type="hidden" name="user_type" value="Ordinary User">

                <!-- Alert Box (Hidden by default) -->
                <div id="msgdiv" class="alert-box" style="display: none;">
                    <span id="msg"></span>
                </div>

                <button type="button" class="submit-btn" onclick="signUp()">Sign Up</button>
            </form>

            <div class="toggle-text">
                Already have an account? <span onclick="toggleForms()">Sign In</span>
            </div>
        </div>

    </div>



    <!-- Vanilla JavaScript for Form Toggling -->
    <script>
        function toggleForms() {
            const signInForm = document.getElementById('signInForm');
            const signUpForm = document.getElementById('signUpForm');

            if (signInForm.classList.contains('active')) {
                signInForm.classList.remove('active');
                signUpForm.classList.add('active');
            } else {
                signUpForm.classList.remove('active');
                signInForm.classList.add('active');
            }
        }
    </script>
    <script src="assets/js/script.js"></script>
</body>

</html>