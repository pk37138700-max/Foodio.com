<?php

$host = "localhost"; 
$port = 3306;         
$user = "root";      
$password = "";       
$dbname = "foodio";   


$con = new mysqli($host, $user, $password, $dbname, $port);


if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
?>
