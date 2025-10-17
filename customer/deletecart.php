<?php

session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

if(!isset($_SESSION['login_status']) || $_SESSION['login_status'] == false){
    header("location:../shared/login.html");
    exit();
}

$cartid = isset($_GET['cartid']) ? $_GET['cartid'] : '';

if(!preg_match('/^[0-9]+(,[0-9]+)*$/', $cartid)){
    die("Invalid cart ID format");
}

include "../shared/connection.php";

$cart_ids = array_map('intval', explode(',', $cartid));

$safe_cart_ids = implode(',', $cart_ids);

$sql = "DELETE FROM cart WHERE cartid IN ($safe_cart_ids)";
$status = mysqli_query($conn, $sql);

if($status)
{
    header("location:viewcart.php");
} 
else 
{
    error_log("Delete cart error: " . mysqli_error($conn));
    echo "Error removing items from cart. Please try again.";
}

?>