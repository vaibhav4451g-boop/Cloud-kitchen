<?php
$conn = new mysqli("localhost", "root", "", "cloudkitch");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>