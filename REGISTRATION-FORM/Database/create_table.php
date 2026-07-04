<?php
 require_once "index.php";


 $tablesql = "CREATE TABLE if not exists users(
   id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255),
    email varchar(255),
    password varchar(255),
    verified_at DATETIME NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP

 )";
 $results = $connection->query($tablesql);

 if ($results === false) {
    echo "Error creating table: " . $connection->error;
 } else {
    echo "Table created successfully";
 }

?>


