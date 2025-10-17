<?php

session_start();

if(!isset($_SESSION['login_status']) || $_SESSION['login_status'] == false){
    header("location:../shared/login.html");
    exit();
}

include "../shared/connection.php";
include "menu.html";

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;

if($order_id <= 0 || $product_id <= 0) 
{
    echo "<div class='alert alert-danger'>Invalid request parameters.</div>";
    exit();
}

$userid = $_SESSION['userid'];
$check_query = "SELECT o.order_id, oi.product_id, p.name, p.impath, oi.quantity, oi.price 
                FROM orders o 
                JOIN order_items oi ON o.order_id = oi.order_id 
                JOIN product p ON oi.product_id = p.pid 
                WHERE o.order_id = ? AND oi.product_id = ? AND o.userid = ?";
$check_stmt = mysqli_prepare($conn, $check_query);
mysqli_stmt_bind_param($check_stmt, "iii", $order_id, $product_id, $userid);
mysqli_stmt_execute($check_stmt);
$result = mysqli_stmt_get_result($check_stmt);

if(mysqli_num_rows($result) == 0) {
    echo "<div class='alert alert-danger'>You don't have permission to return this product.</div>";
    exit();
}

$product = mysqli_fetch_assoc($result);

$check_request_query = "SELECT * FROM return_requests WHERE order_id = ? AND product_id = ? AND userid = ?";
$check_request_stmt = mysqli_prepare($conn, $check_request_query);
mysqli_stmt_bind_param($check_request_stmt, "iii", $order_id, $product_id, $userid);
mysqli_stmt_execute($check_request_stmt);
$request_result = mysqli_stmt_get_result($check_request_stmt);

$existing_request = mysqli_fetch_assoc($request_result);
$has_existing_request = mysqli_num_rows($request_result) > 0;

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $request_type = $_POST['request_type'];
    $reason = $_POST['reason'];
    
    if($has_existing_request) 
    {

        $update_query = "UPDATE return_requests SET request_type = ?, reason = ?, status = 'pending' WHERE request_id = ?";
        $update_stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($update_stmt, "ssi", $request_type, $reason, $existing_request['request_id']);
        
        if(mysqli_stmt_execute($update_stmt)) {
            $success_message = "Return request updated successfully!";
        } else {
            $error_message = "Error updating return request: " . mysqli_error($conn);
        }
    } 
    else
    {
        $insert_query = "INSERT INTO return_requests (order_id, product_id, userid, request_type, reason) VALUES (?, ?, ?, ?, ?)";
        $insert_stmt = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($insert_stmt, "iiiss", $order_id, $product_id, $userid, $request_type, $reason);
        
        if(mysqli_stmt_execute($insert_stmt)) 
        {
            $success_message = "Return request submitted successfully!";
            $has_existing_request = true;
            $existing_request = [
                'request_id' => mysqli_insert_id($conn),
                'request_type' => $request_type,
                'reason' => $reason,
                'status' => 'pending'
            ];
        } 
        else 
        {
            $error_message = "Error submitting return request: " . mysqli_error($conn);
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Return/Replacement</title>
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
        
        .product-details{
            display: flex;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e3e6f0;
        }
        
        .product-image{
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 5px;
            margin-right: 20px;
        }
        
        .product-info h3{
            font-size: 18px;
            margin-bottom: 5px;
            color: #2e384d;
        }
        
        .product-info p{
            color: #6c757d;
            margin-bottom: 5px;
        }
        
        .form-group{
            margin-bottom: 20px;
        }
        
        .form-group label{
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #2e384d;
        }
        
        .form-control{
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #d1d3e2;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        .form-control:focus{
            border-color: #4e73df;
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }
        
        textarea.form-control{
            min-height: 120px;
            resize: vertical;
        }
        
        .radio-group{
            display: flex;
            gap: 20px;
            margin-top: 10px;
        }
        
        .radio-option{
            display: flex;
            align-items: center;
            cursor: pointer;
        }
        
        .radio-option input[type="radio"]{
            margin-right: 8px;
        }
        
        .btn{
            background-color: #4e73df;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 12px 20px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .btn:hover{
            background-color: #2e59d9;
        }
        
        .btn i{
            margin-right: 8px;
        }
        
        .alert{
            padding: 15px;
            border-radius: 5px;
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
        
        .status-badge{
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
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
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f9fc;
            border-radius: 5px;
            border-left: 4px solid #4e73df;
        }
        
        .admin-response h4{
            font-size: 16px;
            margin-bottom: 10px;
            color: #2e384d;
        }
        
        .admin-response p{
            color: #6c757d;
        }
        
        .admin-response .date{
            font-size: 12px;
            color: #858796;
            margin-top: 10px;
        }

    </style>

</head>


<body>

    <div class="container">

        <div class="page-header">
            <h1>Request Return/Replacement</h1>
            <p>Submit a request to return or replace a product from your order.</p>
        </div>
        
        <?php if(isset($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($error_message)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-header">
                <i class="fas fa-box"></i>
                <h2>Product Details</h2>
            </div>
            
            <div class="product-details">
                <img src="<?php echo $product['impath']; ?>" alt="<?php echo $product['name']; ?>" class="product-image">
                <div class="product-info">
                    <h3><?php echo $product['name']; ?></h3>
                    <p>Order ID: #<?php echo $order_id; ?></p>
                    <p>Quantity: <?php echo $product['quantity']; ?></p>
                    <p>Price: ₹<?php echo $product['price']; ?></p>
                </div>
            </div>
            
            <?php if($has_existing_request): ?>
                <div class="existing-request">
                    <h3>Your Return Request</h3>
                    <p>
                        <strong>Type:</strong> 
                        <?php echo ucfirst($existing_request['request_type']); ?>
                    </p>
                    <p>
                        <strong>Status:</strong> 
                        <span class="status-badge status-<?php echo $existing_request['status']; ?>">
                            <?php echo ucfirst($existing_request['status']); ?>
                        </span>
                    </p>
                    <p>
                        <strong>Reason:</strong> <?php echo $existing_request['reason']; ?>
                    </p>
                    
                    <?php if(isset($existing_request['admin_comment']) && $existing_request['admin_comment']): ?>
                        <div class="admin-response">
                            <h4>Admin Response</h4>
                            <p><?php echo $existing_request['admin_comment']; ?></p>
                            <?php if(isset($existing_request['response_date']) && $existing_request['response_date']): ?>
                                <p class="date">Responded on: <?php echo date('F j, Y', strtotime($existing_request['response_date'])); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if($existing_request['status'] == 'pending'): ?>
                        <p class="mt-3">You can update your request below:</p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <?php if(!$has_existing_request || $existing_request['status'] == 'pending'): ?>
                <form method="post" action="">
                    <div class="form-group">
                        <label>Request Type</label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="request_type" value="return" <?php echo ($has_existing_request && $existing_request['request_type'] == 'return') ? 'checked' : ''; ?> required>
                                Return for Refund
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="request_type" value="replacement" <?php echo ($has_existing_request && $existing_request['request_type'] == 'replacement') ? 'checked' : ''; ?> required>
                                Request Replacement
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="reason">Reason for <?php echo $has_existing_request ? 'Updating' : 'Submitting'; ?> Request</label>
                        <textarea id="reason" name="reason" class="form-control" required><?php echo $has_existing_request ? $existing_request['reason'] : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn">
                        <i class="fas fa-paper-plane"></i> 
                        <?php echo $has_existing_request ? 'Update Request' : 'Submit Request'; ?>
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
    
</body>
</html> 