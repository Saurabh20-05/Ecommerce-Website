<?php

session_start();

if(!isset($_SESSION['login_status']) || $_SESSION['login_status'] == false){
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit();
}

if(!isset($_SESSION['userid'])){
    echo json_encode(['success' => false, 'message' => 'User session not found']);
    exit();
}

if(!isset($_POST['pid']) || !isset($_POST['action'])){
    echo json_encode(['success' => false, 'message' => 'Missing parameters']);
    exit();
}

include "../shared/connection.php";

$userid = $_SESSION['userid'];
$pid = $_POST['pid'];
$action = $_POST['action'];

$sql = "SELECT cartid FROM cart WHERE userid=$userid AND pid=$pid";
$result = mysqli_query($conn, $sql);

if(!$result) 
{
    echo json_encode(['success' => false, 'message' => 'Database error']);
    exit();
}

$cart_items = [];
while($row = mysqli_fetch_assoc($result)) 
{
    $cart_items[] = $row['cartid'];
}

$sql = "SELECT price FROM product WHERE pid=$pid";
$result = mysqli_query($conn, $sql);
if(!$result || mysqli_num_rows($result) == 0) {
    echo json_encode(['success' => false, 'message' => 'Product not found']);
    exit();
}

$product = mysqli_fetch_assoc($result);
$price = $product['price'];

if($action == 'increase') 
{
    $sql = "INSERT INTO cart (userid, pid) VALUES ($userid, $pid)";
    if(mysqli_query($conn, $sql)) 
    {
        $sql = "SELECT COUNT(*) as count FROM cart WHERE userid=$userid AND pid=$pid";
        $result = mysqli_query($conn, $sql);
        $count = mysqli_fetch_assoc($result)['count'];
        
        $sql = "SELECT SUM(p.price) as total FROM cart c 
                JOIN product p ON c.pid = p.pid 
                WHERE c.userid = $userid";
        $result = mysqli_query($conn, $sql);
        $total = mysqli_fetch_assoc($result)['total'];
        
        echo json_encode([
            'success' => true, 
            'message' => 'Quantity increased', 
            'quantity' => $count,
            'total' => $total,
            'removed' => false
        ]);
    } 
    else 
    {
        echo json_encode(['success' => false, 'message' => 'Failed to update quantity']);
    }
} 
else if($action == 'decrease') 
{
    if(count($cart_items) > 0) 
    {
        $cartid = $cart_items[0];
        $sql = "DELETE FROM cart WHERE cartid=$cartid";
        if(mysqli_query($conn, $sql)) 
        {
            $sql = "SELECT COUNT(*) as count FROM cart WHERE userid=$userid AND pid=$pid";
            $result = mysqli_query($conn, $sql);
            $count = mysqli_fetch_assoc($result)['count'];
            
            $sql = "SELECT SUM(p.price) as total FROM cart c 
                    JOIN product p ON c.pid = p.pid 
                    WHERE c.userid = $userid";
            $result = mysqli_query($conn, $sql);
            $total = mysqli_fetch_assoc($result)['total'];
            
            $removed = ($count == 0);
            
            echo json_encode([
                'success' => true, 
                'message' => 'Quantity decreased', 
                'quantity' => $count,
                'total' => $total,
                'removed' => $removed
            ]);
        } 
        else 
        {
            echo json_encode(['success' => false, 'message' => 'Failed to update quantity']);
        }
    } 
    else 
    {
        echo json_encode(['success' => false, 'message' => 'No items to decrease']);
    }
} 
else 
{
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

?> 