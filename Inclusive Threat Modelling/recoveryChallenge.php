<?php
// 1. Load library first
require_once "vendor/autoload.php";
session_start();
header('Content-Type: application/json');

// 2. Initialize WebAuthn
$WebAuthn = new \lbuchs\WebAuthn\WebAuthn('Honours Project', 'mayar.abertay.ac.uk');

// 3. Get the authentication arguments
$getArgs = $WebAuthn->getGetArgs();

// 4. Save the challenge to the session to verify later
$_SESSION["recovery_challenge"] = $WebAuthn->getChallenge();

// 5. Send back to JavaScript
echo json_encode($getArgs);