<?php 
$server = "localhost"; 
$username = "root"; 
$password = ""; 
$database = "assignment"; 

$connect = new mysqli($server, $username, $password, $database);

if ($connect->connect_error) {
    die("Connection failed: " . $connect->connect_error);
}
else {
    // echo "Connection successful!";
}


?>