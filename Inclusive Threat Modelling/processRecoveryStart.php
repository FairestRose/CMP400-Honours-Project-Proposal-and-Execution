<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");

$username = trim($_POST["username"] ?? "");
if ($username === "" || strlen($username) < 3 || strlen($username) > 30) {
    header("Location: simulatedRecovery.php?error=invalid_username");
    exit;
}

// Store recovery session info
$_SESSION["recovery_username"] = $username;
$_SESSION["recovery_step_token"] = bin2hex(random_bytes(16));

header("Location: recoveryOptions.php");
exit;