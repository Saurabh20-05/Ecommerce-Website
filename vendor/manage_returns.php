<?php

session_start();
if(!isset($_SESSION['login_status']) || $_SESSION['login_status'] == false){
    header("location:../shared/login.html");
    exit();
}

include "menu.html";
include "../shared/connection.php";

$vendor_id = $_SESSION['userid'];

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['request_id'])){
    $request_id = intval($_POST['request_id']);
    $status = $_POST['status'];
    $admin_comment = $_POST['admin_comment'];
    
    $update_query = "UPDATE return_requests SET status = ?, admin_comment = ?, response_date = NOW() WHERE request_id = ?";
    $update_stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($update_stmt, "ssi", $status, $admin_comment, $request_id);
    
    if(mysqli_stmt_execute($update_stmt)){
        $success_message = "Return request updated successfully!";
    }
    else{
        $error_message = "Error updating return request: " . mysqli_error($conn);
    }
}

$query = "SELECT rr.*, p.name as product_name, p.impath as product_image, p.price as product_price,
          u.username, o.order_date, oi.quantity
          FROM return_requests rr 
          JOIN product p ON rr.product_id = p.pid 
          JOIN user u ON rr.userid = u.userid 
          JOIN orders o ON rr.order_id = o.order_id 
          JOIN order_items oi ON (o.order_id = oi.order_id AND p.pid = oi.product_id)
          WHERE p.owner = ? 
          ORDER BY 
            CASE 
                WHEN rr.status = 'pending' THEN 1
                WHEN rr.status = 'processing' THEN 2
                WHEN rr.status = 'approved' THEN 3
                WHEN rr.status = 'rejected' THEN 4
                WHEN rr.status = 'completed' THEN 5
            END,
            rr.request_date DESC";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $vendor_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Returns & Replacements - Vendor Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
 
    <style>

        * {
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
        
        .dashboard-container{
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
        }
        
        .dashboard-header{
            margin-bottom: 30px;
        }
        
        .dashboard-header h1{
            font-size: 28px;
            color: #2e384d;
            margin-bottom: 10px;
        }
        
        .request-card{
            background: #fff;
            border: 1px solid #e3e6f0;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .request-header{
            background-color: #f8f9fa;
            padding: 15px 20px;
            border-bottom: 1px solid #e3e6f0;
            border-radius: 8px 8px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .request-body{
            padding: 20px;
        }
        
        .product-image{
            max-width: 100px;
            height: auto;
            border-radius: 4px;
            border: 1px solid #e3e6f0;
        }
        
        .status-badge{
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 0.9em;
            font-weight: 500;
        }
        
        .status-pending { background-color: #fff3cd; color: #856404; }
        .status-processing { background-color: #cce5ff; color: #004085; }
        .status-approved { background-color: #d4edda; color: #155724; }
        .status-rejected { background-color: #f8d7da; color: #721c24; }
        .status-completed { background-color: #e2e3e5; color: #383d41; }
        
        .stats-card{
            background: #fff;
            border: 1px solid #e3e6f0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .stats-grid{
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
            text-align: center;
        }
        
        .stat-item h5{
            color: #5a5c69;
            font-size: 0.9em;
            margin-bottom: 8px;
        }
        
        .stat-item h3{
            font-size: 1.8em;
            margin: 0;
        }
        
        .form-group{
            margin-bottom: 1rem;
        }
        
        .form-control{
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #d1d3e2;
            border-radius: 4px;
            font-size: 0.9rem;
        }
        
        .btn{
            display: inline-block;
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
            font-weight: 500;
            text-align: center;
            border: 1px solid transparent;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .btn-primary{
            background-color: #4e73df;
            color: #fff;
        }
        
        .btn-primary:hover{
            background-color: #2e59d9;
        }
        
        .timeline{
            position: relative;
            padding-left: 30px;
            margin-top: 20px;
        }
        
        .timeline::before{
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 2px;
            background-color: #e3e6f0;
        }
        
        .timeline-item{
            position: relative;
            margin-bottom: 15px;
        }
        
        .timeline-item::before{
            content: '';
            position: absolute;
            left: -34px;
            top: 0;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: #4e73df;
        }
        
        .alert{
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        
        .alert-success{
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-danger{
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert-info{
            background-color: #cce5ff;
            color: #004085;
            border: 1px solid #b8daff;
        }
    </style>

</head>


<body>

    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1>Returns & Replacements</h1>
        </div>
        
        <?php if(isset($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        
        <?php if(isset($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <div class="stats-card">
            <div class="stats-grid">
                <div class="stat-item">
                    <h5>Pending</h5>
                    <h3 class="text-warning"><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT * FROM return_requests rr JOIN product p ON rr.product_id = p.pid WHERE p.owner = $vendor_id AND rr.status = 'pending'")); ?></h3>
                </div>
                <div class="stat-item">
                    <h5>Processing</h5>
                    <h3 class="text-primary"><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT * FROM return_requests rr JOIN product p ON rr.product_id = p.pid WHERE p.owner = $vendor_id AND rr.status = 'processing'")); ?></h3>
                </div>
                <div class="stat-item">
                    <h5>Approved</h5>
                    <h3 class="text-success"><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT * FROM return_requests rr JOIN product p ON rr.product_id = p.pid WHERE p.owner = $vendor_id AND rr.status = 'approved'")); ?></h3>
                </div>
                <div class="stat-item">
                    <h5>Rejected</h5>
                    <h3 class="text-danger"><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT * FROM return_requests rr JOIN product p ON rr.product_id = p.pid WHERE p.owner = $vendor_id AND rr.status = 'rejected'")); ?></h3>
                </div>
                <div class="stat-item">
                    <h5>Completed</h5>
                    <h3 class="text-secondary"><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT * FROM return_requests rr JOIN product p ON rr.product_id = p.pid WHERE p.owner = $vendor_id AND rr.status = 'completed'")); ?></h3>
                </div>
            </div>
        </div>

        <?php while($request = mysqli_fetch_assoc($result)): ?>
            <div class="request-card">

                <div class="request-header">

                    <div>
                        <h3 class="mb-0">Request #<?php echo $request['request_id']; ?></h3>
                        <small class="text-muted">Submitted on <?php echo date('M d, Y', strtotime($request['request_date'])); ?></small>
                    </div>
                    <span class="status-badge status-<?php echo strtolower($request['status']); ?>">
                        <?php echo ucfirst($request['status']); ?>
                    </span>

                </div>

                <div class="request-body">

                    <div style="display: grid; grid-template-columns: 120px 1fr; gap: 20px;">

                        <div>
                            <img src="<?php echo $request['product_image']; ?>" alt="<?php echo $request['product_name']; ?>" class="product-image">
                        </div>

                        <div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                                <div>
                                    <h3><?php echo $request['product_name']; ?></h3>
                                    <p><strong>Customer:</strong> <?php echo $request['username']; ?></p>
                                    <p><strong>Order Date:</strong> <?php echo date('M d, Y', strtotime($request['order_date'])); ?></p>
                                    <p><strong>Quantity:</strong> <?php echo $request['quantity']; ?></p>
                                    <p><strong>Price:</strong> ₹<?php echo number_format($request['product_price'], 2); ?></p>
                                </div>
                                <div>
                                    <h4>Request Details</h4>
                                    <p><strong>Type:</strong> <?php echo ucfirst($request['request_type']); ?></p>
                                    <p><strong>Reason:</strong> <?php echo $request['reason']; ?></p>
                                </div>
                            </div>
                            
                            <?php if($request['status'] == 'pending'): ?>
                                <form method="POST" action="" style="display: grid; grid-template-columns: 2fr 3fr 1fr; gap: 10px; align-items: start;">
                                    <input type="hidden" name="request_id" value="<?php echo $request['request_id']; ?>">
                                    <select name="status" class="form-control" required>
                                        <option value="">Select Action</option>
                                        <option value="processing">Mark as Processing</option>
                                        <option value="approved">Approve Request</option>
                                        <option value="rejected">Reject Request</option>
                                    </select>
                                    <input type="text" name="admin_comment" class="form-control" placeholder="Add a comment (optional)">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </form>

                            <?php elseif($request['status'] == 'processing'): ?>
                                <form method="POST" action="" style="display: grid; grid-template-columns: 2fr 3fr 1fr; gap: 10px; align-items: start;">
                                    <input type="hidden" name="request_id" value="<?php echo $request['request_id']; ?>">
                                    <select name="status" class="form-control" required>
                                        <option value="">Select Action</option>
                                        <option value="approved">Approve Request</option>
                                        <option value="rejected">Reject Request</option>
                                    </select>
                                    <input type="text" name="admin_comment" class="form-control" placeholder="Add a comment (optional)">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </form>
                            <?php endif; ?>

                            <?php if($request['admin_comment']): ?>
                                <div style="margin-top: 20px;">
                                    <h4>Vendor's Comment:</h4>
                                    <p><?php echo $request['admin_comment']; ?></p>
                                </div>
                            <?php endif; ?>

                            <div class="timeline">
                                <div class="timeline-item">
                                    <strong>Request Submitted</strong><br>
                                    <small class="text-muted"><?php echo date('M d, Y H:i', strtotime($request['request_date'])); ?></small>
                                </div>
                                <?php if($request['status'] != 'pending'): ?>
                                    <div class="timeline-item">
                                        <strong>Status Updated to <?php echo ucfirst($request['status']); ?></strong><br>
                                        <small class="text-muted"><?php echo date('M d, Y H:i', strtotime($request['response_date'])); ?></small>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>

        <?php if(mysqli_num_rows($result) == 0): ?>
            <div class="alert alert-info">
                No return or replacement requests found.
            </div>
        <?php endif; ?>
    </div>

</body>
</html>