<?php



require_once "index.php";
$fullName = "John Doe";
$email = "john.doe@example.com";
$password = "ABC123";
$insertsql ="INSERT INTO users (full_name, email, password) 
VALUES (?, ?, ?)";


$preparedStmt = $connection->prepare($insertSql);
$preparedStmt->bind_param("sss", $fullName, $email, $password);
$preparedStmt->execute();

echo "<br>New record created successfully</br>";




