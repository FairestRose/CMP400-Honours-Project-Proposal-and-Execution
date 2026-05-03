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

    $userId = $_SESSION["user_id"] ?? null;
    if (!$userId) {
        throw new Exception("User session lost. Please restart recovery.");
    }

    // Convert the browser's Base64URL ID into Standard Base64 to match the database
    $searchId = base64_encode(base64_decode(strtr($data['credentialId'], '-_', '+/')));

    // Fetch the user's stored PUBLIC KEY
    $stmt = mysqli_prepare($conn, "SELECT webauthn_public_key FROM users1 WHERE id = ? AND webauthn_credential_id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "is", $userId, $searchId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if (!$user) {
        throw new Exception("Passkey not found in the database for this user.");
    }

    // Initialize the WebAuthn verifier
    $WebAuthn = new \lbuchs\WebAuthn\WebAuthn('Honours Project', 'mayar.abertay.ac.uk');

    // Decode the Base64URL strings safely for PHP
    $clientDataJSON = base64_decode(strtr($data['clientDataJSON'], '-_', '+/'));
    $authenticatorData = base64_decode(strtr($data['authenticatorData'], '-_', '+/'));
    $signature = base64_decode(strtr($data['signature'], '-_', '+/'));
    $credentialPublicKey = base64_decode($user['webauthn_public_key']);
    $challenge = $_SESSION['recovery_challenge'];

    // The Library does the cryptographic math here!
    $WebAuthn->processGet(
        $clientDataJSON,
        $authenticatorData,
        $signature,
        $credentialPublicKey,
        $challenge,
        null,
        false
    );
    
    // If it reaches this line, the math checks out! They are authorized to reset their password.
    $_SESSION["recovery_verified"] = true; 
    echo json_encode(["success" => true]);

} catch (\Throwable $e) {
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}