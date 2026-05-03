<?php
// Load library first!
require_once "vendor/autoload.php";
session_start();
header('Content-Type: application/json');

// Initialize WebAuthn
$WebAuthn = new \lbuchs\WebAuthn\WebAuthn('Honours Project', 'mayar.abertay.ac.uk');

// Get the authentication arguments (different from creation arguments!)
$getArgs = $WebAuthn->getGetArgs();

// Save the challenge to the session to verify later
$_SESSION["login_challenge"] = $WebAuthn->getChallenge();

// Send back to JavaScript
echo json_encode($getArgs);