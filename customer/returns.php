<?php

session_start();

if(!isset($_SESSION['login_status']) || $_SESSION['login_status'] == false)
{
    header("location:../shared/login.html");
    exit();
}

include "../shared/connection.php";
include "menu.html";

if ($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

$userid = $_SESSION['userid'];

echo "<!-- Current user ID: " . $userid . " -->";

$sql = "SELECT * FROM return_requests WHERE userid = $userid ORDER BY request_date DESC";

echo "<!-- SQL Query: " . $sql . " -->";

$result = $conn->query($sql);
if (!$result) 
{
    die("Query failed: " . $conn->error);
}

$row_count = mysqli_num_rows($result);
echo "<!-- Number of rows: " . $row_count . " -->";

$return_requests = array();
if ($row_count > 0) 
{
    while ($row = $result->fetch_assoc()) 
    {
        $return_requests[] = $row;
        
        $product_sql = "SELECT name, impath FROM product WHERE pid = " . $row['product_id'];
        $product_result = $conn->query($product_sql);
        if ($product_result && $product_result->num_rows > 0) 
        {
            $product = $product_result->fetch_assoc();
            $return_requests[count($return_requests) - 1]['product_name'] = $product['name'];
            $return_requests[count($return_requests) - 1]['impath'] = $product['impath'];
        } 
        else
         {
            $return_requests[count($return_requests) - 1]['product_name'] = "Product not found";
            $return_requests[count($return_requests) - 1]['impath'] = "";
        }
        
        $order_sql = "SELECT order_date FROM orders WHERE order_id = " . $row['order_id'];
        $order_result = $conn->query($order_sql);
        if ($order_result && $order_result->num_rows > 0) {
            $order = $order_result->fetch_assoc();
            $return_requests[count($return_requests) - 1]['order_date'] = $order['order_date'];
        } 
        else{
            $return_requests[count($return_requests) - 1]['order_date'] = "";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Returns & Replacements</title>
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
        }
        
        .header h1{
            color: #2c3e50;
            font-size: 24px;
        }
        
        .back-btn{
            padding: 8px 15px;
            background-color: #6c5ce7;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .back-btn:hover{
            background-color: #5849c2;
        }
        
        .returns-grid{
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .return-card{
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .return-header{
            padding: 15px;
            background: #f8f9fa;
            border-bottom: 1px solid #eee;
        }
        
        .return-header h3{
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .return-date{
            color: #666;
            font-size: 14px;
        }
        
        .return-body{
            padding: 15px;
        }
        
        .product-info{
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .product-image{
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
        }
        
        .product-details h4{
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .request-type{
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 5px;
        }
        
        .type-return{
            background-color: #ffeaa7;
            color: #d35400;
        }
        
        .type-replacement{
            background-color: #81ecec;
            color: #00b894;
        }
        
        .return-reason{
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
        }
        
        .return-status{
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .status-pending{
            background-color: #ffeeba;
            color: #856404;
        }
        
        .status-approved{
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-rejected{
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .status-completed{
            background-color: #cce5ff;
            color: #004085;
        }
        
        .admin-response{
            margin-top: 15px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .admin-response h5{
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .no-returns{
            text-align: center;
            padding: 50px 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .no-returns i{
            font-size: 48px;
            color: #ccc;
            margin-bottom: 20px;
        }
        
        .no-returns h2{
            color: #666;
            margin-bottom: 10px;
        }
        
        .no-returns p{
            color: #999;
            margin-bottom: 20px;
        }
        
        .view-orders-btn{
            padding: 10px 20px;
            background-color: #6c5ce7;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        
        .view-orders-btn:hover{
            background-color: #5849c2;
        }

    </style>

</head>


<body>

    <div class="container">
        
        <div class="header">
            <h1>My Returns & Replacements</h1>
            <a href="vieworders.php" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Orders
            </a>
        </div>
        
        <?php if(count($return_requests) > 0): ?>
            <div class="returns-grid">
                <?php foreach($return_requests as $return): ?>
                    <div class="return-card">

                        <div class="return-header">
                            <h3>Request #<?php echo $return['request_id']; ?></h3>
                            <div class="return-date">
                                Requested on <?php echo date('M d, Y', strtotime($return['request_date'])); ?>
                            </div>
                        </div>
                        
                        <div class="return-body">

                            <div class="product-info">
                                <?php if(!empty($return['impath'])): ?>
                                    <img src="<?php echo htmlspecialchars($return['impath']); ?>" 
                                         alt="<?php echo htmlspecialchars($return['product_name']); ?>" 
                                         class="product-image">
                                <?php else: ?>
                                    <div class="product-image" style="background-color: #eee; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-image" style="color: #999; font-size: 24px;"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="product-details">
                                    <h4><?php echo htmlspecialchars($return['product_name']); ?></h4>
                                    <span class="request-type type-<?php echo $return['request_type']; ?>">
                                        <?php echo ucfirst($return['request_type']); ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="return-reason">
                                <strong>Reason:</strong> <?php echo htmlspecialchars($return['reason']); ?>
                            </div>
                            
                            <div class="return-status status-<?php echo strtolower($return['status']); ?>">
                                <?php echo ucfirst($return['status']); ?>
                            </div>
                            
                            <?php if(!empty($return['admin_comment'])): ?>
                                <div class="admin-response">
                                    <h5>Admin Response:</h5>
                                    <p><?php echo htmlspecialchars($return['admin_comment']); ?></p>
                                    <?php if(!empty($return['response_date']) && $return['response_date'] != '0000-00-00 00:00:00'): ?>
                                        <small>Responded on <?php echo date('M d, Y', strtotime($return['response_date'])); ?></small>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                        </div>

                    </div>
                <?php endforeach; ?>
            </div>

        <?php else: ?>
            <div class="no-returns">
                <i class="fas fa-undo"></i>
                <h2>No Returns or Replacements</h2>
                <p>You haven't requested any returns or replacements yet.</p>
                <a href="vieworders.php" class="view-orders-btn">View My Orders</a>
            </div>
        <?php endif; ?>

    </div>
    
</body>
</html> 