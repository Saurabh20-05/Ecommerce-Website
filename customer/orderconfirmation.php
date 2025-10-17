<?php

session_start();

if(!isset($_SESSION['login_status']) || $_SESSION['login_status'] == false){
    header("location:../shared/login.html");
    exit();
}

include "menu.html";
include "../shared/connection.php";

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

if($order_id <= 0) {
    header("location:home.php");
    exit();
}

$order_sql = "SELECT o.*, u.username 
              FROM orders o 
              INNER JOIN user u ON o.userid = u.userid 
              WHERE o.order_id = ? AND o.userid = ?";
$stmt = mysqli_prepare($conn, $order_sql);
mysqli_stmt_bind_param($stmt, "ii", $order_id, $_SESSION['userid']);
mysqli_stmt_execute($stmt);
$order = mysqli_stmt_get_result($stmt)->fetch_assoc();

if(!$order)
{
    header("location:home.php");
    exit();
}

$items_sql = "SELECT oi.*, p.name, p.impath 
              FROM order_items oi 
              INNER JOIN product p ON oi.product_id = p.pid 
              WHERE oi.order_id = ?";
$stmt = mysqli_prepare($conn, $items_sql);
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$items_result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
   
   <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body{
            background-color: #f8f9fc;
            color: #333;
            line-height: 1.6;
        }

        .confirmation-container{
            max-width: 800px;
            margin: 30px auto;
            padding: 20px;
        }

        .confirmation-header{
            text-align: center;
            margin-bottom: 30px;
        }

        .confirmation-header i{
            font-size: 48px;
            color: #4ecdc4;
            margin-bottom: 20px;
        }

        .confirmation-header h1{
            color: #2e384d;
            margin-bottom: 10px;
        }

        .order-details{
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .order-info{
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        .order-info p{
            margin: 10px 0;
            color: #6c757d;
        }

        .order-info strong{
            color: #2e384d;
        }

        .order-items{
            margin-top: 20px;
        }

        .order-item{
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .item-image{
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
            margin-right: 15px;
        }

        .item-details{
            flex-grow: 1;
        }

        .item-name{
            font-weight: 600;
            color: #2e384d;
            margin-bottom: 5px;
        }

        .item-price{
            color: #4e73df;
            font-weight: 600;
        }

        .total-amount{
            text-align: right;
            margin-top: 20px;
            font-size: 1.2em;
            color: #2e384d;
        }

        .action-buttons{
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }

        .action-button{
            padding: 12px 25px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            transition: background-color 0.3s;
        }

        .continue-shopping{
            background-color: #4ecdc4;
            color: white;
        }

        .continue-shopping:hover{
            background-color: #45b7b0;
        }

        .view-orders{
            background-color: #4e73df;
            color: white;
        }

        .view-orders:hover{
            background-color: #2e59d9;
        }

    </style>

</head>


<body>

    <div class="confirmation-container">
        <div class="confirmation-header">
            <i class="fas fa-check-circle"></i>
            <h1>Order Confirmed!</h1>
            <p>Thank you for your purchase</p>
        </div>

        <div class="order-details">
            <div class="order-info">
                <p><strong>Order ID:</strong> #<?php echo $order_id; ?></p>
                <p><strong>Order Date:</strong> <?php echo date('F j, Y, g:i a', strtotime($order['order_date'])); ?></p>
                <p><strong>Customer Name:</strong> <?php echo htmlspecialchars($order['username']); ?></p>
            </div>

            <div class="order-items">
                <h2>Order Items</h2>
                <?php while($item = mysqli_fetch_assoc($items_result)): ?>
                    <div class="order-item">
                        <img src="<?php echo htmlspecialchars($item['impath']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="item-image">
                        <div class="item-details">
                            <div class="item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                            <div class="item-price">₹<?php echo number_format($item['price'], 2); ?></div>
                            <div class="item-quantity">Quantity: <?php echo $item['quantity']; ?></div>
                        </div>
                    </div>
                <?php endwhile; ?>

                <div class="total-amount">
                    <strong>Total Amount:</strong> ₹<?php echo number_format($order['total_amount'], 2); ?>
                </div>
            </div>
        </div>

        <div class="action-buttons">
            <a href="home.php" class="action-button continue-shopping">Continue Shopping</a>
            <a href="vieworders.php" class="action-button view-orders">View Orders</a>
        </div>
    </div>
    
</body>
</html> 