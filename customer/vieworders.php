<?php

session_start();

if(!isset($_SESSION['login_status']) || $_SESSION['login_status'] == false){
    header("location:../shared/login.html");
    exit();
}

include "../shared/connection.php";

$userid = $_SESSION['userid'];

$order_sql = "SELECT o.*, u.username as vendor_name 
              FROM orders o 
              INNER JOIN user u ON o.vendor_id = u.userid 
              WHERE o.userid = ? 
              ORDER BY o.order_date DESC";
$stmt = mysqli_prepare($conn, $order_sql);
mysqli_stmt_bind_param($stmt, "i", $userid);
mysqli_stmt_execute($stmt);
$orders = mysqli_stmt_get_result($stmt);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body{
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }
        
        .container{
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header{
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .header h1{
            color: #2c3e50;
            font-size: 24px;
        }
        
        .back-btn{
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .back-btn:hover{
            background-color: #2980b9;
        }
        
        .order-card{
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            overflow: hidden;
        }
        
        .order-header{
            padding: 15px 20px;
            background-color: #f8f9fa;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .order-info{
            display: flex;
            gap: 20px;
        }
        
        .order-info span{
            color: #666;
        }
        
        .order-status{
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .status-pending{
            background-color: #ffeeba;
            color: #856404;
        }
        
        .status-processing{
            background-color: #cce5ff;
            color: #004085;
        }
        
        .status-shipped{
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-delivered{
            background-color: #d1e7dd;
            color: #0f5132;
        }
        
        .order-items{
            padding: 20px;
        }
        
        .item{
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        
        .item:last-child{
            border-bottom: none;
        }
        
        .item-details{
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .item-image{
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }
        
        .item-info h3{
            font-size: 16px;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .item-price{
            color: #666;
            font-size: 14px;
        }
        
        .item-quantity{
            color: #666;
            font-size: 14px;
        }
        
        .order-total{
            padding: 15px 20px;
            background-color: #f8f9fa;
            border-top: 1px solid #eee;
            text-align: right;
            font-weight: 500;
        }
        
        .no-orders{
            text-align: center;
            padding: 50px 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .no-orders i{
            font-size: 48px;
            color: #ccc;
            margin-bottom: 20px;
        }
        
        .no-orders h2{
            color: #666;
            margin-bottom: 10px;
        }
        
        .no-orders p{
            color: #999;
            margin-bottom: 20px;
        }
        
        .shop-btn{
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        
        .shop-btn:hover{
            background-color: #2980b9;
        }
        
        .item-actions{
            margin-left: 20px;
        }
        
        .return-btn{
            padding: 5px 10px;
            background-color: #6c5ce7;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .return-btn:hover{
            background-color: #5849c2;
        }

    </style>

</head>


<body>

    <div class="container">

        <div class="header">
            <h1>My Orders</h1>
            <a href="home.php" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Shop
            </a>
        </div>
        
        <?php if(mysqli_num_rows($orders) > 0): ?>

            <?php while($order = mysqli_fetch_assoc($orders)): ?>

                <div class="order-card">

                    <div class="order-header">
                        <div class="order-info">
                            <span>Order #<?php echo $order['order_id']; ?></span>
                            <span>Vendor: <?php echo htmlspecialchars($order['vendor_name']); ?></span>
                            <span>Date: <?php echo date('M d, Y', strtotime($order['order_date'])); ?></span>
                        </div>
                        <div class="order-status status-<?php echo strtolower($order['status']); ?>">
                            <?php echo ucfirst($order['status']); ?>
                        </div>
                    </div>
                    
                    <div class="order-items">
                        <?php

                        $items_sql = "SELECT oi.*, p.name, p.impath 
                                    FROM order_items oi 
                                    INNER JOIN product p ON oi.product_id = p.pid 
                                    WHERE oi.order_id = ?";
                        $items_stmt = mysqli_prepare($conn, $items_sql);
                        mysqli_stmt_bind_param($items_stmt, "i", $order['order_id']);
                        mysqli_stmt_execute($items_stmt);
                        $items = mysqli_stmt_get_result($items_stmt);
                        
                        while($item = mysqli_fetch_assoc($items)):
                        ?>
                            <div class="item">
                                <div class="item-details">
                                    <img src="<?php echo htmlspecialchars($item['impath']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="item-image">
                                    <div class="item-info">
                                        <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                        <div class="item-price">₹<?php echo number_format($item['price'], 2); ?></div>
                                    </div>
                                </div>

                                <div class="item-quantity">
                                    Qty: <?php echo $item['quantity']; ?>
                                </div>

                                <?php if($order['status'] == 'delivered'): ?>
                                    <div class="item-actions">
                                        <a href="request_return.php?order_id=<?php echo $order['order_id']; ?>&product_id=<?php echo $item['product_id']; ?>" class="return-btn">
                                            <i class="fas fa-undo"></i> Request Return/Replacement
                                        </a>
                                    </div>
                                <?php endif; ?>

                            </div>
                        <?php endwhile; ?>
                    </div>
                    
                    <div class="order-total">
                        Total: ₹<?php echo number_format($order['total_amount'], 2); ?>
                    </div>

                </div>
            <?php endwhile; ?>

        <?php else: ?>
            <div class="no-orders">
                <i class="fas fa-shopping-bag"></i>
                <h2>No Orders Yet</h2>
                <p>You haven't placed any orders yet. Start shopping to see your orders here!</p>
                <a href="home.php" class="shop-btn">Start Shopping</a>
            </div>
        <?php endif; ?>
        
    </div>

</body>
</html> 