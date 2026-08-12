<?php
// 1. Start the session to access the current session data
session_start();

// 2. Remove all session variables (clears $_SESSION["u"] and $_SESSION["a"])
session_unset();

// 3. Destroy the session entirely
session_destroy();

// 4. Redirect the user back to the login page (index.php)
header("Location: index.php");
exit();
?>