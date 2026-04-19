<?php
$conn = new mysqli("localhost", "root", "", "cloudkitch");
if ($conn->connect_error) {
    echo "Connection Failed: " . $conn->connect_error;
} else {
    echo "Database Connected Successfully! ✅";
}
?>