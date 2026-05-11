<?php

include 'connect.php';

// CHECK CONNECTION PROPERLY (OOP STYLE)
if ($conn->connect_error) {
    die('Could not connect: ' . $conn->connect_error);
}

// QUERY
$query = "SELECT * FROM tblstudent";
$resultset = $conn->query($query);

// OPTIONAL SAFETY CHECK
if(!$resultset){
    die("Query Failed: " . $conn->error);
}

?>