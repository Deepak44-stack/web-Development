<?php

$searchQuery =$_GET['q'] ?? "";


$connection =new mysqli("127.0.0.1","root","8848","ecommerce",3306);

if($connection->connect_error){
    die("Connection failed: " . $connection->connect_error);
}
$fetchProductsQuery = "SELECT * FROM products WHERE name LIKE ? LIMIT 10";

$stmt = $connection->prepare($fetchProductsQuery);



$searchConditionvalue  = $searchQuery . "%";
$stmt->bind_param("s", $searchConditionvalue);
$stmt->execute();
$result = $stmt->get_result();


$products =$result->fetch_all(MYSQLI_ASSOC);
echo json_encode($products);



