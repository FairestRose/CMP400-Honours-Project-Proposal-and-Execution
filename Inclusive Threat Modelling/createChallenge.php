<?php
session_start();
header('Content-Type: application/json');
require_once "vendor/autoload.php"; // Load the library

// Initialize the library (Name, Domain)
$WebAuthn = new \lbuchs\WebAuthn\WebAuthn('Honours Project', 'mayar.abertay.ac.uk');

$userId = (string)$_SESSION["user_id"]; 
$username = $_SESSION["username"];

// The library generates the precise arguments needed by navigator.credentials.create()
$createArgs = $WebAuthn->getCreateArgs(
    $userId, 
    $username, 
    $username, 
    20, // Timeout in seconds
    true, // Require resident key (Passkey)
    'required' // Require user verification (Biometrics/PIN)
);

// Save the library's generated challenge to the session
$_SESSION["webauthn_challenge"] = $WebAuthn->getChallenge();

// Send the arguments to the frontend
echo json_encode($createArgs);