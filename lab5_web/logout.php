<?php
session_start();

if($_SERVER ['REQUEST_METHOD'] === 'POST') {

    session_destroy(); // destroy the session
    // Redirect to the login page after logout
    header("Location: login.php");
    exit();

}



?>

