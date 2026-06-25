<?php

$sname= "bh6govgpkcjkskbgqjxz-mysql.services.clever-cloud.com";
$unmae= "up3jak3pszbdhnke";
$password = "L3z5Db5uJutQDgCPVz1f";

$db_name = "bh6govgpkcjkskbgqjxz";

$conn = mysqli_connect($sname, $unmae, $password, $db_name);

if (!$conn) {
	echo "Connection failed!";
}