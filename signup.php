<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("localhost","root","","cloudkitch");

if(!$conn){
    die("Connection failed");
}

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO users (`name`,`email`,`password`) 
        VALUES ('$name','$email','$password')";

if(mysqli_query($conn,$sql)){
    echo "Data inserted ✅";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>