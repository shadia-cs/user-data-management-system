<?php
$servername = "sql309.infinityfree.com";
$username = "if0_42482605";
$password = "MY_PASSWORD";
$dbname = "if0_42482605_myfirst";
$name = $_GET['name'];
$age = $_GET['age'];

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "INSERT INTO users (id, name, age, status)
VALUES ('', '$name', '$age', 0)";

if ($conn->query($sql) === TRUE) {
  header("Location: s.php");
  exit();
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}
$conn->close();
?>

