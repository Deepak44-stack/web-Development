<?php 
require_once "index.php";

// $searchQUERY = "a%";
// $selectsql = "SELECT * FROM users WHERE fullname LIKE '$searchQUERY'";

// $result = $connection->query($selectsql);
// if($result === false) {
//     die("Query failed: " . $connection->error);
// }
// if($result->num_rows === 0){
//     die("No records found");
// }
// while($row = $result->fetch_assoc()){
//     echo "<pre>";
//     print_r($row);
//     echo "</pre>";
// }

$searchQUERY = "John" ."%";
$selectsql = "SELECT * FROM users WHERE fullname LIKE ?"; // corrected column

$preparedStmt = $connection->prepare($selectsql);
$preparedStmt->bind_param("s", $searchQUERY);
$preparedStmt->execute();

$result = $preparedStmt->get_result();

if($result->num_rows === 0){
    die("No records found");
}

while($row = $result->fetch_assoc()){
    echo "<pre>";
    print_r($row);
    echo "</pre>";
}


?>