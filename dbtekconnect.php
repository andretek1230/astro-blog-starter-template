<?php
$servername = "bh6govgpkcjkskbgqjxz-mysql.services.clever-cloud.com";
$username = "up3jak3pszbdhnke";
$password = "L3z5Db5uJutQDgCPVz1f";
$dbname = "bh6govgpkcjkskbgqjxz";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
// echo "Connected successfully";
?>
