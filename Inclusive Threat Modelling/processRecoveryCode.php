<?php
session_start();
require_once "includes/connectionString.php";


$username = $_SESSION["recovery_username"] ?? null;
if (!$username) {
    header("Location: simulatedRecovery.php");
    exit;
}

$input_code = trim($_POST["recovery_code"] ?? "");

// Log submitted code
error_log("DEBUG: User $username submitted code '$input_code'");

$stmt = mysqli_prepare($conn, "SELECT recovery_code_hash, recovery_code_expiry FROM users1 WHERE username = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $hash, $expiry);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

$now = date('Y-m-d H:i:s');

if (!$hash || !$expiry || !password_verify($input_code, $hash) || $now > $expiry) {
    unset($_SESSION['recovery_code']); // clear session code
    error_log("DEBUG: Code verification failed for $username. DB hash='$hash', expiry='$expiry'");
    header("Location: enterRecoveryCode.php?error=code");
    exit;
}

// Code valid → mark verified
$_SESSION["recovery_verified"] = true;

// Remove from DB
$stmt = mysqli_prepare($conn, "UPDATE users1 SET recovery_code_hash = NULL, recovery_code_expiry = NULL WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

unset($_SESSION['recovery_code']);

header("Location: resetPassword.php");
exit;