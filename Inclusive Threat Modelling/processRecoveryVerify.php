<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
require_once "includes/connectionString.php";

if (!isset($_SESSION["recovery_username"]) || !isset($_POST["method"], $_POST["token"])) {
    header("Location: simulatedRecovery.php");
    exit;
}

$username = $_SESSION["recovery_username"];
$method = $_POST["method"];
$token  = $_POST["token"];

// Verify session token
if (!isset($_SESSION["recovery_step_token"]) || !hash_equals($_SESSION["recovery_step_token"], $token)) {
    header("Location: recoveryOptions.php");
    exit;
}

if ($method === "device") {
    // Approve on this device → directly allow passphrase reset
    $_SESSION["recovery_verified"] = true;
    header("Location: resetPassword.php");
    exit;

} elseif ($method === "code") {
    // Generate one-time recovery code
    $code = strtoupper(bin2hex(random_bytes(4))); // 8-char code
    $hash = password_hash($code, PASSWORD_DEFAULT);
    $expiry = date('Y-m-d H:i:s', time() + 900); // 15 mins

    // Store hashed code & expiry in DB
    $stmt = mysqli_prepare($conn, "UPDATE users1 SET recovery_code_hash = ?, recovery_code_expiry = ? WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "sss", $hash, $expiry, $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // Display code to user (no email)
    $_SESSION["recovery_verified"] = false;
    $_SESSION["recovery_code_plain"] = $code;
    header("Location: enterRecoveryCode.php");
    exit;

} else {
    header("Location: recoveryOptions.php");
    exit;
}