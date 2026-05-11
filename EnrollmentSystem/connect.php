<?php

$conn = new mysqli("localhost", "root", "", "dbdagohoymatiga");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// SAFE SESSION START (NO DUPLICATES)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>