<?php
$servername = "192.168.56.10";
$username = "webuser";
$password = "1234";
$dbname = "devops_labs";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
die ("connect failed: " . $conn->connect_error);
}
$result = $conn->query ("SELECT * FROM users");
if ($result->num_rows > 0) {
while($row = $result->fetch_assoc()) {
 echo "ID: " . $row["id"]. " | Name: " . $row["name"]. " | Email: " . $row["email"]. "<br>";
 }
} else {
 echo "No users found in database.";
} 
$conn->close();
?>

