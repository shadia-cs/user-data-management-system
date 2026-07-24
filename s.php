<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Data</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<h2>HTML Forms</h2>

<form action="n.php" method="get"
      style="display: flex; align-items: center; gap: 8px; margin-bottom: 20px;">

    <label for="name">Name:</label>
    <input type="text" id="name" name="name" required>

    <label for="age">Age:</label>
    <input type="number" id="age" name="age" required>

    <input type="submit" value="Submit">

</form>

<?php

$servername = "sql309.infinityfree.com";
$username = "if0_42482605";
$password = "MY_PASSWORD";
$dbname = "if0_42482605_myfirst";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT id, name, age, status FROM users";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1'>";
    echo "<tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Status</th>
            <th>Action</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . $row["name"] . "</td>";
        echo "<td>" . $row["age"] . "</td>";
        echo "<td>" . $row["status"] . "</td>";
        echo "<td>
                <a href='toggle.php?id=" . $row["id"] . "'>
                    <button>Toggle</button>
                </a>
              </td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "0 results";
}

$conn->close();

?>
</body>
</html>
