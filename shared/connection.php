<?php

// $conn = new mysqli("localhost","root","","ecommerce",3306);





$servername = "sql113.infinityfree.com";  
$username = "if0_4018XXXX";          
$password = "*************";         
$dbname = "if0_40185813_XXXXXXXXX";   

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}




