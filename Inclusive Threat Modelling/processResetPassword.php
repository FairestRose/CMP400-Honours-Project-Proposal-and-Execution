<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");

require_once "includes/connectionString.php";

//  Ensure verified access
if (!isset($_SESSION["recovery_username"]) || empty($_SESSION["recovery_verified"])) {
    header("Location: simulatedRecovery.php");
    exit;
}

// CSRF token verification
$csrf = $_POST["csrf"] ?? "";
if (!isset($_SESSION["csrf_reset"]) || !hash_equals($_SESSION["csrf_reset"], $csrf)) {
    header("Location: resetPassword.php?error=csrf");
    exit;
}

// Get form inputs
$password = $_POST["password"] ?? "";
$confirm  = $_POST["confirm"] ?? "";

//  Validate password length
if (strlen($password) < 12) {
    header("Location: resetPassword.php?error=weak");
    exit;
}

//  Confirm match
if ($password !== $confirm) {
    header("Location: resetPassword.php?error=mismatch");
    exit;
}

// Hash the password
$username = $_SESSION["recovery_username"];
$hash = password_hash($password, PASSWORD_DEFAULT);

//  Update database securely
$stmt = mysqli_prepare($conn, "UPDATE users1 SET password_hash = ? WHERE username = ? LIMIT 1");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ss", $hash, $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

// Optional: log reset event
error_log("Passphrase reset for user: $username");

//  Clean up recovery session 
// We unset everything related to the recovery and the temporary user_id
unset($_SESSION["recovery_username"]);
unset($_SESSION["recovery_verified"]);
unset($_SESSION["device_verified"]);
unset($_SESSION["user_id"]); // Important: Forces a fresh login
unset($_SESSION["csrf_reset"]);

//  Redirect to login with success message
header("Location: login.php?status=recovered");
exit;
?>