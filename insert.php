<?php
require_once 'conn.php';

$name     = $_POST['name'];
$email    = $_POST['email'];
$phone    = $_POST['phone'];
$user     = $_POST['username'];
$pass     = password_hash($_POST['password'], PASSWORD_DEFAULT); //bcrypt($_POST['password'])

$target_dir = "uploads/";
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$filename = basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
$fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION)); //jpeg

if (file_exists($target_file)) {
    echo "Sorry, file already exists.";
    $uploadOk = 0;
}

if ($_FILES["fileToUpload"]["size"] > 2097152) {
    echo "Sorry, your file is too large.";
    $uploadOk = 0;
}

$allowed = ["jpg", "jpeg", "png", "gif", "pdf"];
if (!in_array($fileType, $allowed)) {
    echo "Sorry, only JPG, JPEG, PNG, GIF & PDF files are allowed.";
    $uploadOk = 0;
}

if ($uploadOk == 0) {
    echo " Sorry, your file was not uploaded.";
} else {
    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
        echo "The file ". htmlspecialchars(basename($_FILES["fileToUpload"]["name"])). " has been uploaded.";
    } else {
        echo "Sorry, there was an error uploading your file.";
    }
}

$sql = "INSERT INTO users (name, email, phone, username, password, filename) 
        VALUES ('$name', '$email', '$phone', '$user', '$pass', '$filename')";

if (mysqli_query($conn, $sql)) {
    // echo "Table created successfully<br>";
    header("Location: show.php");
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
// mysqli_close($conn);


?>