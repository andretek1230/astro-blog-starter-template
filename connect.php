<?php

$username = filter_input(INPUT_POST, 'username');
$password = filter_input(INPUT_POST, 'password');
if (!empty($username)){
$host = "bjcu6lcqothnpccppfck-mysql.services.clever-cloud.com";
$dbusername = "ubm93gv1nwdrohbg";
$dbpassword = "IIdA1QWlsulBNLAgZeCC";
$dbname = "bjcu6lcqothnpccppfck";

// Create connection
$conn = new mysqli ($host, $dbusername, $dbpassword, $dbname);

if (mysqli_connect_error()){
	die('Connect Error ('. mysqli_connect_errno() .')' mysqli_connect_error());
}
else{
$sql = "INSERT INTO 'registration' (username, password) values ('$username','$password')";
if ($conn->query($sql)){
	href="dashboard.php"
echo "LOGIN SUCCESSFULY";
}
else{
echo "Error: ". $sql ."<br>". $conn->error;
}
$conn->close();
}
}
else{
echo "Password should not be empty";
die();
}

else{
echo "Username should not be empty";
die();
}
?>