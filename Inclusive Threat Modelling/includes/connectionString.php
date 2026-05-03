<?php
// includes/connectionString.php

// --- PHP 8.0 POLYFILL FOR MAYAR (PHP 7.4) ---
if (!function_exists('str_starts_with')) {
    function str_starts_with($haystack, $needle) {
        return (string)$needle !== '' && strncmp($haystack, $needle, strlen($needle)) === 0;
    }
}
if (!function_exists('str_ends_with')) {
    function str_ends_with($haystack, $needle) {
        return $needle !== '' && substr($haystack, -strlen($needle)) === (string)$needle;
    }
}
if (!function_exists('str_contains')) {
    function str_contains($haystack, $needle) {
        return $needle !== '' && mb_strpos($haystack, $needle) !== false;
    }
}

$servername = "lochnagar.abertay.ac.uk";
$dbusername = "sql2302444";
$dbpassword = "hoped missed some rich";
$dbname     = "sql2302444";

$conn = mysqli_connect($servername, $dbusername, $dbpassword, $dbname);

if (!$conn) {
  die("Database connection failed.");
}

// Ensure consistent charset
mysqli_set_charset($conn, "utf8mb4");
