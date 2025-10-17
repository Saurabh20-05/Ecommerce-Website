<?php

session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

if(!isset($_SESSION['login_status']) || $_SESSION['login_status'] == false){
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit();
}

$userid = $_SESSION['userid'];
$pid = isset($_GET['pid']) ? intval($_GET['pid']) : 0;
$quantity = isset($_GET['quantity']) ? intval($_GET['quantity']) : 1;

error_log("Add to cart - User ID: $userid, Product ID: $pid, Quantity: $quantity");

if($pid <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
    exit();
}

if($quantity < 1)
{
    $quantity = 1;
}

include "../shared/connection.php";

if ($conn->connect_error)
{
    error_log("Database connection failed: " . $conn->connect_error);
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

$success = true;
for($i = 0; $i < $quantity; $i++){
    $sql = "INSERT INTO cart (userid, pid) VALUES ($userid, $pid)";
    if(!mysqli_query($conn, $sql)){
        $success = false;
        error_log("SQL Error: " . mysqli_error($conn));
        break;
    }
}

if($success)
{
    echo json_encode(['success' => true, 'message' => '<i class="fas fa-check-circle"></i> Product added to cart successfully']);
} 
else{
    echo json_encode(['success' => false, 'message' => 'Failed to add product to cart']);
}

?> 