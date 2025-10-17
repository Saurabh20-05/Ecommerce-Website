<?php

session_start();

if(!isset($_SESSION['login_status']) || $_SESSION['login_status'] == false){
    header("location:../shared/login.html");
    exit();
}

include "../shared/connection.php";
include "menu.html";

$userid = $_SESSION['userid'];

$query = "SELECT rr.*, p.name as product_name, p.pdt_img, o.order_date 
          FROM return_requests rr 
          JOIN product p ON rr.product_id = p.pid 
          JOIN orders o ON rr.order_id = o.order_id 
          WHERE rr.userid = ? 
          ORDER BY rr.request_date DESC";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $userid);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Return/Replacement Requests</title>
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
        
        .container{
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .page-header{
            margin-bottom: 30px;
        }
        
        .page-header h1{
            font-size: 28px;
            color: #2e384d;
            margin-bottom: 10px;
        }
        
        .page-header p{
            color: #6c757d;
            font-size: 16px;
        }
        
        .card{
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .card-header{
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .card-header i{
            font-size: 24px;
            color: #4e73df;
            margin-right: 15px;
        }
        
        .card-header h2{
            font-size: 20px;
            color: #2e384d;
        }
        
        .return-item{
            display: flex;
            padding: 20px;
            border-bottom: 1px solid #e3e6f0;
        }
        
        .return-item:last-child{
            border-bottom: none;
        }
        
        .product-image{
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
            margin-right: 20px;
        }
        
        .return-details{
            flex: 1;
        }
        
        .return-details h3{
            font-size: 18px;
            margin-bottom: 5px;
            color: #2e384d;
        }
        
        .return-details p{
            color: #6c757d;
            margin-bottom: 5px;
            font-size: 14px;
        }
        
        .return-details .reason{
            margin-top: 10px;
            font-style: italic;
        }
        
        .return-status{
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: center;
            min-width: 120px;
        }
        
        .status-badge{
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 10px;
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
        
        .return-date{
            font-size: 12px;
            color: #858796;
        }
        
        .admin-response{
            margin-top: 10px;
            padding: 10px;
            background-color: #f8f9fc;
            border-radius: 5px;
            border-left: 4px solid #4e73df;
            font-size: 14px;
        }
        
        .admin-response h4{
            font-size: 14px;
            margin-bottom: 5px;
            color: #2e384d;
        }
        
        .admin-response p{
            color: #6c757d;
        }
        
        .admin-response .date{
            font-size: 12px;
            color: #858796;
            margin-top: 5px;
        }
        
        .no-returns{
            text-align: center;
            padding: 40px 0;
            color: #6c757d;
        }
        
        .no-returns i{
            font-size: 48px;
            color: #d1d3e2;
            margin-bottom: 20px;
        }
        
        .no-returns p{
            font-size: 16px;
            margin-bottom: 20px;
        }
        
        .btn{
            display: inline-block;
            background-color: #4e73df;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 8px 15px;
            font-size: 14px;
            cursor: pointer;
            transition: background-color 0.3s;
            text-decoration: none;
        }
        
        .btn:hover{
            background-color: #2e59d9;
        }
        
        .btn i{
            margin-right: 5px;
        }
        
        .btn-outline{
            background-color: transparent;
            color: #4e73df;
            border: 1px solid #4e73df;
        }
        
        .btn-outline:hover{
            background-color: #4e73df;
            color: white;
        }
        
        .filters{
            display: flex;
            margin-bottom: 20px;
            gap: 10px;
        }
        
        .filter-btn{
            padding: 8px 15px;
            background-color: #f8f9fc;
            border: 1px solid #e3e6f0;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            color: #6c757d;
            transition: all 0.3s;
        }
        
        .filter-btn:hover, .filter-btn.active{
            background-color: #4e73df;
            color: white;
            border-color: #4e73df;
        }

    </style>

</head>


<body>

    <div class="container">

        <div class="page-header">
            <h1>My Return/Replacement Requests</h1>
            <p>View and manage your return and replacement requests.</p>
        </div>
        
        <div class="card">
            <div class="card-header">
                <i class="fas fa-undo-alt"></i>
                <h2>Return Requests</h2>
            </div>
            
            <div class="filters">
                <button class="filter-btn active" data-filter="all">All Requests</button>
                <button class="filter-btn" data-filter="pending">Pending</button>
                <button class="filter-btn" data-filter="approved">Approved</button>
                <button class="filter-btn" data-filter="rejected">Rejected</button>
                <button class="filter-btn" data-filter="completed">Completed</button>
            </div>
            
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($request = mysqli_fetch_assoc($result)): ?>
                    <div class="return-item" data-status="<?php echo $request['status']; ?>">
                        <img src="../<?php echo $request['pdt_img']; ?>" alt="<?php echo $request['product_name']; ?>" class="product-image">
                        <div class="return-details">
                            <h3><?php echo $request['product_name']; ?></h3>
                            <p>Order #<?php echo $request['order_id']; ?> • <?php echo date('F j, Y', strtotime($request['order_date'])); ?></p>
                            <p>Request Type: <strong><?php echo ucfirst($request['request_type']); ?></strong></p>
                            <p class="reason">Reason: <?php echo $request['reason']; ?></p>
                            
                            <?php if($request['admin_comment']): ?>
                                <div class="admin-response">
                                    <h4>Admin Response</h4>
                                    <p><?php echo $request['admin_comment']; ?></p>
                                    <?php if($request['response_date']): ?>
                                        <p class="date">Responded on: <?php echo date('F j, Y', strtotime($request['response_date'])); ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="return-status">
                            <span class="status-badge status-<?php echo $request['status']; ?>">
                                <?php echo ucfirst($request['status']); ?>
                            </span>
                            <span class="return-date">
                                <?php echo date('M j, Y', strtotime($request['request_date'])); ?>
                            </span>
                            
                            <?php if($request['status'] == 'pending'): ?>
                                <a href="request_return.php?order_id=<?php echo $request['order_id']; ?>&product_id=<?php echo $request['product_id']; ?>" class="btn btn-outline">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>

            <?php else: ?>
                <div class="no-returns">
                    <i class="fas fa-undo-alt"></i>
                    <p>You haven't submitted any return or replacement requests yet.</p>
                    <a href="vieworders.php" class="btn">
                        <i class="fas fa-shopping-bag"></i> View Orders
                    </a>
                </div>
            <?php endif; ?>
        </div>

    </div>

    
    <script>

        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            const returnItems = document.querySelectorAll('.return-item');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    
                    this.classList.add('active');
                    
                    const filter = this.getAttribute('data-filter');
                    
                    returnItems.forEach(item => {
                        if(filter === 'all' || item.getAttribute('data-status') === filter) {
                            item.style.display = 'flex';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            });
        });

    </script>
    
</body>
</html> 