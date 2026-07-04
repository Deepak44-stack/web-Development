<?php

require_once "./index.php";



$deleteSql = "DELETE FROM users WHERE id = 1";
$conection->query($deleteSql);

echo " USER  Record deleted successfully";
