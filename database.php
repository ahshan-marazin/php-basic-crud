
<!-- method 1 -->
<!--mysqli Procedural style -->



<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "crud_practice_db";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

echo "Connected successfully";

?>
