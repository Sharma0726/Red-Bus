<?php
include "config.php";

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm = $_POST['confirm'];

if ($password != $confirm) {
    echo "Password not match";
    exit();
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (name,email,password) VALUES ('$name','$email','$hash')";

if ($conn->query($sql)) {
    header("Location: login.php");
} else {
    echo "Error: " . $conn->error;
}
?>