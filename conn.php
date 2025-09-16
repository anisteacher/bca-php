<?php
// Database credentials
$host     = "127.0.0.1";   
$username = "root";        
$password = "root";            
$database = "confirm_db";     

$conn = new mysqli($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


?>