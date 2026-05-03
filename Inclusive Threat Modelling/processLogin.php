<?php
session_start();
require_once "includes/connectionString.php";

function redirect_invalid(string $username = ""): void {
    $qs = "error=invalid";
    if ($username !== "") $qs .= "&u=" . urlencode($username);
    header("Location: login.php?" . $qs);
    exit;
}

// --- Input ---
$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";
$remember_device = isset($_POST["remember_device"]) && $_POST["remember_device"] === '1';

// --- Validate ---
if ($username === "" || $password === "") redirect_invalid($username);

// --- Lookup user ---
$stmt = mysqli_prepare($conn, "SELECT id, username, password_hash FROM users1 WHERE username = ? LIMIT 1");
if (!$stmt) redirect_invalid($username);

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user || !password_verify($password, $user["password_hash"])) {
    redirect_invalid($username);
}

// --- SUCCESS: session ---
$_SESSION["user_id"] = (int)$user["id"];
$_SESSION["username"] = $user["username"];

//remove any existing remember tokens for this user (if any) to prevent token reuse after logout
mysqli_query(
    $conn,
    "DELETE FROM remember_tokens WHERE user_id = " . (int)$user["id"]
);

// --- Remember device ---
if ($remember_device) {

    $token = bin2hex(random_bytes(32));
    $token_hash = hash('sha256', $token);
    $expires_at = date('Y-m-d H:i:s', time() + (30 * 24 * 60 * 60));

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO remember_tokens (user_id, token_hash, expires_at) VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param($stmt, "iss", $user["id"], $token_hash, $expires_at);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    setcookie("remember_device", $token, [
        "expires" => time() + (30 * 24 * 60 * 60),
        "path" => "/",
        "secure" => true,
        "httponly" => true,
        "samesite" => "Lax"
    ]);
}

mysqli_close($conn);

header("Location: account.php?status=login_success");
exit;
?>