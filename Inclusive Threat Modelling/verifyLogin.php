<?php
// --- PHP 8.0 POLYFILL FOR MAYAR ---
if (!function_exists('str_starts_with')) {
    function str_starts_with($haystack, $needle) { return (string)$needle !== '' && strncmp($haystack, $needle, strlen($needle)) === 0; }
}
if (!function_exists('str_ends_with')) {
    function str_ends_with($haystack, $needle) { return $needle !== '' && substr($haystack, -strlen($needle)) === (string)$needle; }
}
if (!function_exists('str_contains')) {
    function str_contains($haystack, $needle) { return $needle !== '' && mb_strpos($haystack, $needle) !== false; }
}
// ----------------------------------

// Load library FIRST
require_once "vendor/autoload.php";
session_start();
header('Content-Type: application/json');

try {
    require_once "includes/connectionString.php";

    $rawInput = file_get_contents("php://input");
    $data = json_decode($rawInput, true);

    if (empty($data['credentialId'])) {
        throw new Exception("Missing credential ID in payload.");
    }

    //Convert the browser's Base64URL ID into Standard Base64 to match the database ---
    $searchId = base64_encode(base64_decode(strtr($data['credentialId'], '-_', '+/')));

    // Fetch the user's stored PUBLIC KEY using the converted ID
    $stmt = mysqli_prepare($conn, "SELECT id, username, webauthn_public_key FROM users1 WHERE webauthn_credential_id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $searchId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if (!$user) {
        throw new Exception("Passkey not found in the database.");
    }

    // Initialize the WebAuthn verifier
    $WebAuthn = new \lbuchs\WebAuthn\WebAuthn('Honours Project', 'mayar.abertay.ac.uk');

    // Decode the Base64URL strings safely for PHP
    $clientDataJSON = base64_decode(strtr($data['clientDataJSON'], '-_', '+/'));
    $authenticatorData = base64_decode(strtr($data['authenticatorData'], '-_', '+/'));
    $signature = base64_decode(strtr($data['signature'], '-_', '+/'));
    $credentialPublicKey = base64_decode($user['webauthn_public_key']);
    
    // We saved this in loginChallenge.php
    $challenge = $_SESSION['login_challenge'];

    // The Library does the cryptographic math here
    $WebAuthn->processGet(
        $clientDataJSON,
        $authenticatorData,
        $signature,
        $credentialPublicKey,
        $challenge,
        null,
        false
    );
    
    //  If it reaches this line, the math checks out Log them in
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["username"] = $user["username"];
    echo json_encode(["success" => true]);

} catch (\Throwable $e) {
    // Catch any crashes or fake signatures
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}