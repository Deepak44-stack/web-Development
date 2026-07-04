<?php

$host = "localhost";
$username = "root";
$password = "8848";
$dbname = "web";


$connection = mysqli_connect($host, $username, $password, $dbname, 3306);
if (!$connection) {
    die("connection failed: " . mysqli_connect_error());

}
echo "connected successfully";

?>