<?php

session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

if(!isset($_SESSION['login_status']) || $_SESSION['login_status'] == false)
{
    header("location:../shared/login.html");
    exit();
}

include "../shared/connection.php";

$userid = $_SESSION['userid'];

$check_cart_sql = "SELECT COUNT(*) as count FROM cart WHERE userid = ?";
$stmt = mysqli_prepare($conn, $check_cart_sql);
mysqli_stmt_bind_param($stmt, "i", $userid);
mysqli_stmt_execute($stmt);
$cart_count = mysqli_stmt_get_result($stmt)->fetch_assoc()['count'];

if($cart_count == 0)
{
    header("location:viewcart.php?error=empty");
    exit();
}

mysqli_begin_transaction($conn);

try {
    $cart_sql = "SELECT c.*, p.name, p.price, p.detail, p.owner as vendor_id 
                 FROM cart c 
                 INNER JOIN product p ON c.pid = p.pid 
                 WHERE c.userid = ?
                 ORDER BY p.owner";
    $stmt = mysqli_prepare($conn, $cart_sql);
    mysqli_stmt_bind_param($stmt, "i", $userid);
    
    if (!mysqli_stmt_execute($stmt))
    {
        throw new Exception("Error fetching cart items: " . mysqli_error($conn));
    }
    
    $cart_items = mysqli_stmt_get_result($stmt);

    $vendor_items = [];
    while($item = mysqli_fetch_assoc($cart_items)){
        $vendor_id = $item['vendor_id'];
        if (!isset($vendor_items[$vendor_id])) {
            $vendor_items[$vendor_id] = [
                'items' => [],
                'total' => 0
            ];
        }

        $vendor_items[$vendor_id]['items'][] = $item;
        $vendor_items[$vendor_id]['total'] += $item['price'];
    }

    if(empty($vendor_items))
    {
        throw new Exception("No items found in cart");
    }

    $order_ids = [];
    foreach($vendor_items as $vendor_id => $vendor_data)
    {
        $order_sql = "INSERT INTO orders (userid, vendor_id, total_amount, status) VALUES (?, ?, ?, 'pending')";
        $stmt = mysqli_prepare($conn, $order_sql);
        
        if (!$stmt)
        {
            throw new Exception("Error preparing order insert: " . mysqli_error($conn));
        }
        
        mysqli_stmt_bind_param($stmt, "iid", $userid, $vendor_id, $vendor_data['total']);
        
        if (!mysqli_stmt_execute($stmt))
        {
            throw new Exception("Error creating order: " . mysqli_error($conn));
        }
        
        $order_id = mysqli_insert_id($conn);
        $order_ids[] = $order_id;

        if (!$order_id)
        {
            throw new Exception("Failed to get order ID");
        }

        foreach($vendor_data['items'] as $item){
            $insert_item_sql = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                               VALUES (?, ?, 1, ?)";
            $stmt = mysqli_prepare($conn, $insert_item_sql);
            
            if (!$stmt)
            {
                throw new Exception("Error preparing item insert: " . mysqli_error($conn));
            }
            
            mysqli_stmt_bind_param($stmt, "iid", $order_id, $item['pid'], $item['price']);
            
            if (!mysqli_stmt_execute($stmt))
            {
                throw new Exception("Error inserting order item: " . mysqli_error($conn));
            }
        }
    }

    $clear_cart_sql = "DELETE FROM cart WHERE userid = ?";
    $stmt = mysqli_prepare($conn, $clear_cart_sql);
    mysqli_stmt_bind_param($stmt, "i", $userid);
    
    if (!mysqli_stmt_execute($stmt)) 
    {
        throw new Exception("Error clearing cart: " . mysqli_error($conn));
    }

    mysqli_commit($conn);

    header("location:orderconfirmation.php?order_id=" . $order_ids[0]);

} 
catch (Exception $e)
{
    mysqli_rollback($conn);
    
    error_log("Order placement error: " . $e->getMessage());
    
    echo "Error placing order: " . $e->getMessage();
    exit();
    
}

mysqli_close($conn);

?> 