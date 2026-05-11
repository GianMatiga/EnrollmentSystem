<?php

include 'connect.php';

// IF NOT LOGGED IN → REDIRECT
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

?>