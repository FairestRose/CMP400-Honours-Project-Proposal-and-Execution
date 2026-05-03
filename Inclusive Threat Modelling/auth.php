<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/includes/connectionString.php";

// if already logged in via session, do nothing
if (isset($_SESSION["user_id"])) {
    return;
}

//check the remember cookie for a valid token
if (!isset($_COOKIE["remember_token"])) {
    return;
}

$token = $_COOKIE["remember_token"];
$tokenHash = hash("sha256", $token);

//lookup the token in the database
$stmt = mysqli_prepare(
    $conn,
    "SELECT user_id
     FROM remember_tokens
     WHERE token_hash = ?
     AND expires_at > NOW()
     LIMIT 1"
);

if (!$stmt) {
    return;
}

mysqli_stmt_bind_param($stmt, "s", $tokenHash);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $user_id);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

//login the user if a valid token was found
if (!empty($user_id)) {

    // OPTIONAL: fetch username (nice for UI)
    $stmt2 = mysqli_prepare(
        $conn,
        "SELECT username FROM users1 WHERE id = ? LIMIT 1"
    );

    if ($stmt2) {
        mysqli_stmt_bind_param($stmt2, "i", $user_id);
        mysqli_stmt_execute($stmt2);
        mysqli_stmt_bind_result($stmt2, $username);
        mysqli_stmt_fetch($stmt2);
        mysqli_stmt_close($stmt2);
    }

    $_SESSION["user_id"] = $user_id;
    $_SESSION["username"] = $username ?? null;
}