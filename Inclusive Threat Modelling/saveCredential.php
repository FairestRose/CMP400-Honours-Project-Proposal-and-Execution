<?php
// MUST BE FIRST: Load the library so PHP knows what a ByteBuffer is before opening the session
require_once "vendor/autoload.php";

//  Now start the session
session_start();
header('Content-Type: application/json');

try {
    //  Database connection
    require_once "includes/connectionString.php";

    //  Get the payload from JavaScript
    $rawInput = file_get_contents("php://input");
    $data = json_decode($rawInput, true);
    
    if (!isset($_SESSION["user_id"])) {
        throw new Exception("User is not logged in. Session lost.");
    }
    
    $userId = $_SESSION["user_id"];

    //  Initialize WebAuthn Library
    $WebAuthn = new \lbuchs\WebAuthn\WebAuthn('Honours Project', 'mayar.abertay.ac.uk');

    //  Decode the Base64URL strings sent by JavaScript back into raw binary for PHP
    $clientDataJSON = base64_decode(strtr($data['clientDataJSON'], '-_', '+/'));
    $attestationObject = base64_decode(strtr($data['attestationObject'], '-_', '+/'));
    $challenge = $_SESSION['webauthn_challenge'];

    // Verify the math
    $credential = $WebAuthn->processCreate(
        $clientDataJSON,
        $attestationObject,
        $challenge,
        'required' // Require user verification
    );

    //  Extract keys for the database
    $credentialId = base64_encode($credential->credentialId);
    $publicKey = base64_encode($credential->credentialPublicKey);

    //  Save to Database
    $query = "UPDATE users1 SET webauthn_credential_id = ?, webauthn_public_key = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    
    if (!$stmt) {
        throw new Exception("Database SQL Error: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "ssi", $credentialId, $publicKey, $userId);
    mysqli_stmt_execute($stmt);

    // Tell JavaScript it worked
    echo json_encode(["success" => true]);

} catch (\Throwable $e) {
    // If absolutely anything crashes, send the exact error back to the console safely
    echo json_encode([
        "success" => false, 
        "error" => "PHP CRASH: " . $e->getMessage()
    ]);
}