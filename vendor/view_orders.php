<?php

session_start();

if(!isset($_SESSION['login_status']) || $_SESSION['login_status'] == false){
    header("location:../shared/login.html");
    exit();
}

include_once "../shared/connection.php";

$userid = (int)$_SESSION['userid'];

if(isset($_POST['order_id']) && isset($_POST['status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $update_query = "UPDATE orders SET status = '$status' WHERE order_id = $order_id AND vendor_id = $userid";
    if(mysqli_query($conn, $update_query)) {
        header("location:view_orders.php?update=success");
    } else {
        header("location:view_orders.php?update=error");
    }
    exit();
}

include "menu.html";

$query = "SELECT o.*, u.username as customer_name 
          FROM orders o 
          JOIN user u ON o.userid = u.userid 
          WHERE o.vendor_id = $userid 
          ORDER BY o.order_date DESC";
$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Orders - Vendor Dashboard</title>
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
        
        .dashboard-header p{
            color: #6c757d;
            font-size: 16px;
        }
        
        .alert{
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        
        .alert i{
            margin-right: 10px;
            font-size: 18px;
        }
        
        .alert-success{
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error{
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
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
        
        .filter-container{
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .filter-group{
            flex: 1;
            min-width: 200px;
        }
        
        .filter-group label{
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #2e384d;
        }
        
        .form-control{
            width: 100%;
            padding: 10px 15px;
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
        
        .orders-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .orders-table th,
        .orders-table td{
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e3e6f0;
        }
        
        .orders-table th{
            background-color: #f8f9fc;
            font-weight: 600;
            color: #2e384d;
        }
        
        .orders-table tr:hover {
            background-color: #f8f9fc;
        }
        
        .status-badge{
            display: inline-block;
            padding: 5px 10px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .status-pending{
            background-color: #fef3c7;
            color: #92400e;
        }
        
        .status-processing{
            background-color: #dbeafe;
            color: #1e40af;
        }
        
        .status-shipped{
            background-color: #dcfce7;
            color: #166534;
        }
        
        .status-delivered{
            background-color: #d1fae5;
            color: #065f46;
        }
        
        .status-cancelled{
            background-color: #fee2e2;
            color: #991b1b;
        }
        
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.3s;
            text-decoration: none;
        }
        
        .btn i{
            margin-right: 6px;
        }
        
        .btn-primary{
            background-color: #4e73df;
            color: white;
        }
        
        .btn-primary:hover{
            background-color: #2e59d9;
        }
        
        .btn-secondary{
            background-color: #858796;
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #717384;
        }
        
        .btn-success{
            background-color: #1cc88a;
            color: white;
        }
        
        .btn-success:hover{
            background-color: #17a673;
        }
        
        .btn-danger{
            background-color: #e74a3b;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #d52a1a;
        }
        
        .modal{
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }
        
        .modal-content{
            background-color: white;
            margin: 10% auto;
            padding: 20px;
            border-radius: 8px;
            width: 80%;
            max-width: 600px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .modal-header{
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e3e6f0;
        }
        
        .modal-header h3{
            font-size: 18px;
            color: #2e384d;
        }
        
        .close{
            font-size: 24px;
            cursor: pointer;
            color: #6c757d;
        }
        
        .close:hover {
            color: #2e384d;
        }
        
        .modal-body {
            margin-bottom: 20px;
        }
        
        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        .order-details{
            margin-top: 15px;
        }
        
        .order-details table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .order-details th,
        .order-details td{
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #e3e6f0;
        }
        
        .order-details th{
            background-color: #f8f9fc;
            font-weight: 600;
        }
        
        .no-orders {
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .no-orders i {
            font-size: 48px;
            color: #6c757d;
            margin-bottom: 20px;
        }
        
        .no-orders h2{
            color: #2e384d;
            margin-bottom: 10px;
        }
        
        .no-orders p{
            color: #6c757d;
            margin-bottom: 20px;
        }

    </style>

</head>


<body>

    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1>View Orders</h1>
            <p>Manage and track all orders for your products</p>
        </div>
        
        <?php if(isset($_GET['update']) && $_GET['update'] == 'success'): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                Order status updated successfully!
            </div>
        <?php endif; ?>
        
        <?php if(isset($_GET['update']) && $_GET['update'] == 'error'): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                Error updating order status. Please try again.
            </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-header">
                <i class="fas fa-shopping-cart"></i>
                <h2>Order Management</h2>
            </div>
            
            <div class="filter-container">
                <div class="filter-group">
                    <label for="status-filter">Filter by Status</label>
                    <select id="status-filter" class="form-control">
                        <option value="">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="shipped">Shipped</option>
                        <option value="delivered">Delivered</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="date-filter">Filter by Date</label>
                    <select id="date-filter" class="form-control">
                        <option value="">All Dates</option>
                        <option value="today">Today</option>
                        <option value="week">This Week</option>
                        <option value="month">This Month</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="search">Search Orders</label>
                    <input type="text" id="search" class="form-control" placeholder="Order ID or Customer Name">
                </div>
            </div>
            
            <?php if(mysqli_num_rows($result) > 0): ?>
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($order = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td>#<?php echo $order['order_id']; ?></td>
                                <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                                <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($order['status']); ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-primary view-order" data-order-id="<?php echo $order['order_id']; ?>">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                    <button class="btn btn-secondary update-status" data-order-id="<?php echo $order['order_id']; ?>" data-status="<?php echo $order['status']; ?>">
                                        <i class="fas fa-edit"></i> Update
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-orders">
                    <i class="fas fa-shopping-cart"></i>
                    <h2>No Orders Found</h2>
                    <p>You don't have any orders yet. They will appear here when customers purchase your products.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div id="orderModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Order Details</h3>
                <span class="close">&times;</span>
            </div>
            <div class="modal-body">
                <div id="orderDetails">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" id="closeModal">Close</button>
            </div>
        </div>
    </div>
    
    <div id="statusModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Update Order Status</h3>
                <span class="close">&times;</span>
            </div>
            <div class="modal-body">
                <form id="updateStatusForm" method="post">
                    <input type="hidden" id="order_id" name="order_id">
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" class="form-control">
                            <option value="pending">Pending</option>
                            <option value="processing">Processing</option>
                            <option value="shipped">Shipped</option>
                            <option value="delivered">Delivered</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" id="cancelStatus">Cancel</button>
                <button class="btn btn-primary" id="saveStatus">Save Changes</button>
            </div>
        </div>
    </div>
    
    <script>

        document.addEventListener('DOMContentLoaded', function()
        {
            const orderModal = document.getElementById('orderModal');
            const statusModal = document.getElementById('statusModal');
            const closeButtons = document.querySelectorAll('.close');
            const cancelStatusButton = document.getElementById('cancelStatus');
            const saveStatusButton = document.getElementById('saveStatus');
            const updateStatusForm = document.getElementById('updateStatusForm');
            
            const viewButtons = document.querySelectorAll('.view-order');
            viewButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const orderId = this.getAttribute('data-order-id');
                    
                    fetch(`get_order_details.php?order_id=${orderId}`)
                        .then(response => response.json())
                        .then(data => {
                            let orderDetailsHTML = `
                                <h4>Order #${orderId}</h4>
                                <div class="order-details">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>Quantity</th>
                                                <th>Price</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>`;
                            
                            data.items.forEach(item => {
                                orderDetailsHTML += `
                                    <tr>
                                        <td>${item.name}</td>
                                        <td>${item.quantity}</td>
                                        <td>₹${parseFloat(item.price).toFixed(2)}</td>
                                        <td>₹${(parseFloat(item.price) * parseInt(item.quantity)).toFixed(2)}</td>
                                    </tr>`;
                            });
                            
                            orderDetailsHTML += `
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="3" style="text-align: right;"><strong>Total:</strong></td>
                                                <td><strong>₹${parseFloat(data.total_amount).toFixed(2)}</strong></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>`;
                            
                            document.getElementById('orderDetails').innerHTML = orderDetailsHTML;
                            orderModal.style.display = 'block';
                        })

                        .catch(error => {
                            console.error('Error fetching order details:', error);
                            document.getElementById('orderDetails').innerHTML = `
                                <div class="alert alert-error">
                                    <i class="fas fa-exclamation-circle"></i>
                                    Error loading order details. Please try again.
                                </div>`;
                            orderModal.style.display = 'block';
                        });
                });
            });
            
            const updateButtons = document.querySelectorAll('.update-status');
            updateButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const orderId = this.getAttribute('data-order-id');
                    const currentStatus = this.getAttribute('data-status');
                    
                    document.getElementById('order_id').value = orderId;
                    document.getElementById('status').value = currentStatus;
                    statusModal.style.display = 'block';
                });
            });
            
            closeButtons.forEach(button => {
                button.addEventListener('click', function(){
                    orderModal.style.display = 'none';
                    statusModal.style.display = 'none';
                });
            });
            
            cancelStatusButton.addEventListener('click', function(){
                statusModal.style.display = 'none';
            });
            
            document.getElementById('closeModal').addEventListener('click', function(){
                orderModal.style.display = 'none';
            });
            
            saveStatusButton.addEventListener('click', function() {
                updateStatusForm.submit();
            });
            
            const statusFilter = document.getElementById('status-filter');
            const dateFilter = document.getElementById('date-filter');
            const searchInput = document.getElementById('search');
            
            function filterOrders()
            {
                const status = statusFilter.value.toLowerCase();
                const date = dateFilter.value;
                const search = searchInput.value.toLowerCase();
                
                const rows = document.querySelectorAll('.orders-table tbody tr');
                
                rows.forEach(row => {
                    const rowStatus = row.querySelector('.status-badge').textContent.trim().toLowerCase();
                    const rowCustomer = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                    const rowId = row.querySelector('td:nth-child(1)').textContent.toLowerCase();
                    
                    let statusMatch = true;
                    let dateMatch = true;
                    let searchMatch = true;
                    
                    if (status && !rowStatus.includes(status)){
                        statusMatch = false;
                    }
                    
                    if (search && !rowCustomer.includes(search) && !rowId.includes(search)) {
                        searchMatch = false;
                    }
                    
                    
                    if (statusMatch && dateMatch && searchMatch){
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }
            
            statusFilter.addEventListener('change', filterOrders);
            dateFilter.addEventListener('change', filterOrders);
            searchInput.addEventListener('input', filterOrders);
        });

    </script>

</body>
</html> 