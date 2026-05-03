<?php
session_start();
require_once __DIR__ . "/includes/connectionString.php";


// Get user ID from session or cookie
$user_id = $_SESSION['user_id'] ?? null;

// If not in session, try the cookie
if (!$user_id && isset($_COOKIE["remember_device"])) {
    $token = $_COOKIE["remember_device"];
    $token_hash = hash('sha256', $token);

    $stmt = mysqli_prepare($conn, "SELECT user_id FROM remember_tokens WHERE token_hash = ? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $token_hash);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $user_id);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
    }
}

//delete all remember tokens for this user (if any)
if (!empty($user_id)) {

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM remember_tokens WHERE user_id = ?"
    );

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

//delete the remember me cookie
setcookie("remember_device", "", time() - 3600, "/");

// Clear all session data
$_SESSION = [];

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

session_destroy();

//prevent caching of this page to avoid back button issues
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");


header("Location: login.php?status=logged_out");
exit;