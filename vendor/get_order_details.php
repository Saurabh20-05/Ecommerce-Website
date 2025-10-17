<?php
session_start();

if(!isset($_SESSION['login_status']) || $_SESSION['login_status'] == false){
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Not logged in']);
    exit();
}

include_once "../shared/connection.php";

$vendor_id = (int)$_SESSION['userid'];

if(!isset($_GET['order_id'])){
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Order ID not provided']);
    exit();
}

$order_id = (int)$_GET['order_id'];

$verify_query = "SELECT order_id FROM orders WHERE order_id = $order_id AND vendor_id = $vendor_id";
$verify_result = mysqli_query($conn, $verify_query);

if(mysqli_num_rows($verify_result) == 0){
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Order not found or unauthorized']);
    exit();
}

$order_query = "SELECT * FROM orders WHERE order_id = $order_id";
$order_result = mysqli_query($conn, $order_query);
$order = mysqli_fetch_assoc($order_result);

$items_query = "SELECT oi.*, p.name, p.impath 
                FROM order_items oi 
                INNER JOIN product p ON oi.product_id = p.pid 
                WHERE oi.order_id = $order_id";
$items_result = mysqli_query($conn, $items_query);

$items = [];

while($item = mysqli_fetch_assoc($items_result)){
    $items[] = [
        'product_id' => $item['product_id'],
        'name' => $item['name'],
        'quantity' => $item['quantity'],
        'price' => $item['price'],
        'impath' => $item['impath']
    ];
}

$response = [
    'order_id' => $order_id,
    'order_date' => $order['order_date'],
    'status' => $order['status'],
    'total_amount' => $order['total_amount'],
    'items' => $items
];

header('Content-Type: application/json');
echo json_encode($response);
?> 