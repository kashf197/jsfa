<?php
$host = "fdb1034.awardspace.net";    
$user = "4705662_fia";               
$pass = "fia1122@";        
$db   = "4705662_fia";              

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
