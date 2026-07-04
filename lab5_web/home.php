<?php
session_start(); // start the session
if(!isset($_SESSION['islogin']) || $_SESSION['islogin'] !== true){ 
    header("Location: login.php");
  exit(0);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


<h1>Homepage of our APP</h1>

<form action="logout.php" method="post">
<button type="submit">Logout</button>
    </form>



</body>
</html>