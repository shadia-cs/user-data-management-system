<?php

$servername = "sql309.infinityfree.com";
$username = "if0_42482605";
$password = "MY_PASSWORD";
$dbname = "if0_42482605_myfirst";

$id = $_GET["id"];

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Change status from 0 to 1 or from 1 to 0
$sql = "UPDATE users
        SET status = IF(status = 0, 1, 0)
        WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    header("Location: s.php");
    exit();
} else {
    echo "Error updating record: " . $conn->error;
}

$conn->close();

?>