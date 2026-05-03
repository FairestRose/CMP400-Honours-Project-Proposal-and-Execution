<?php

session_start();
require_once __DIR__ . "/includes/connectionString.php";

function redirect_error(string $code): void {
  header("Location: registration.php?error=" . urlencode($code));
  exit;
}

//Inputs
$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";
$confirm  = $_POST["confirm_password"] ?? "";

//Validation
if ($username === "" || $password === "" || $confirm === "") {
  redirect_error("missing");
}

if (strlen($username) < 3 || strlen($username) > 30) {
  redirect_error("invalid_username");
}

if (strlen($password) < 8) {
  redirect_error("weak");
}

if ($password !== $confirm) {
  redirect_error("mismatch");
}

//Check if username already exists
$check = mysqli_prepare($conn, "SELECT id FROM users1 WHERE username = ? LIMIT 1");
if (!$check) redirect_error("generic");

mysqli_stmt_bind_param($check, "s", $username);
mysqli_stmt_execute($check);
mysqli_stmt_store_result($check);

if (mysqli_stmt_num_rows($check) > 0) {
  mysqli_stmt_close($check);
  redirect_error("taken");
}
mysqli_stmt_close($check);

//Insert new user
$hash = password_hash($password, PASSWORD_DEFAULT);

$insert = mysqli_prepare(
  $conn,
  "INSERT INTO users1 (username, password_hash) VALUES (?, ?)"
);

if (!$insert) redirect_error("generic");

mysqli_stmt_bind_param($insert, "ss", $username, $hash);

if (!mysqli_stmt_execute($insert)) {
  mysqli_stmt_close($insert);
  redirect_error("generic");
}

$user_id = mysqli_insert_id($conn);
mysqli_stmt_close($insert);

//Session logging
$_SESSION["user_id"] = $user_id;
$_SESSION["username"] = $username;

//remember device (optional)
if (isset($_POST["remember_device"])) {

  // secure random token
  $token = bin2hex(random_bytes(32));

  // hash for DB
  $tokenHash = hash("sha256", $token);

  // expiry (30 days)
  $expiresAt = date("Y-m-d H:i:s", time() + (60 * 60 * 24 * 30));

  // store in DB
  $stmt = mysqli_prepare(
    $conn,
    "INSERT INTO remember_tokens (user_id, token_hash, expires_at)
     VALUES (?, ?, ?)"
  );

  if ($stmt) {
    mysqli_stmt_bind_param($stmt, "iss", $user_id, $tokenHash, $expiresAt);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
  }

  // store cookie (raw token)
  setcookie(
    "remember_token",
    $token,
    time() + (60 * 60 * 24 * 30),
    "/",
    "",
    false,
    true
  );
}


header("Location: registration.php?status=success");
exit;