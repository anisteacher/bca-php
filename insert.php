<?php
require_once 'conn.php';

$name     = $_POST['name'];
$email    = $_POST['email'];
$phone    = $_POST['phone'];
$user     = $_POST['username'];
$pass     = password_hash($_POST['password'], PASSWORD_DEFAULT); //bcrypt($_POST['password'])

$sql = "INSERT INTO users (name, email, phone, username, password) 
        VALUES ('$name', '$email', '$phone', '$user', '$pass')";

if (mysqli_query($conn, $sql)) {
    // echo "Table created successfully<br>";
    header("Location: show.php");
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
// mysqli_close($conn);


?>