<?php

session_start();

if(!isset($_SESSION['login_status']) || $_SESSION['login_status'] == false){
    header("location:../shared/login.html");
    exit();
}

include "menu.html";
include_once "../shared/connection.php";

$userid = (int)$_SESSION['userid'];
$sql_result = mysqli_query($conn, "select * from product where owner=$userid order by name asc");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Vendor Dashboard</title>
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
        
        .products-grid{
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }
        
        .product-card{
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .product-card:hover{
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        
        .product-image-container{
            position: relative;
            width: 100%;
            padding-top: 75%;
            overflow: hidden;
        }
        
        .product-image{
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover; 
        }
        
        .product-details {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .product-name{
            font-size: 18px;
            font-weight: 600;
            color: #2e384d;
            margin-bottom: 10px;
        }
        
        .product-price {
            font-size: 20px;
            color: #4e73df;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .product-price::before{
            content: "₹";
            font-size: 16px;
            margin-right: 2px;
        }
        
        .product-description{
            color: #6c757d;
            font-size: 14px;
            margin-bottom: 15px;
            flex-grow: 1;
        }
        
        .product-actions{
            display: flex;
            gap: 10px;
            margin-top: auto;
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
            flex: 1;
        }
        
        .btn i {
            margin-right: 6px;
        }
        
        .btn-edit{
            background-color: #4e73df;
            color: white;
        }
        
        .btn-edit:hover{
            background-color: #2e59d9;
        }
        
        .btn-delete{
            background-color: #e74a3b;
            color: white;
        }
        
        .btn-delete:hover{
            background-color: #d52a1a;
        }
        
        .no-products{
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .no-products i{
            font-size: 48px;
            color: #6c757d;
            margin-bottom: 20px;
        }
        
        .no-products h2{
            color: #2e384d;
            margin-bottom: 10px;
        }
        
        .no-products p{
            color: #6c757d;
            margin-bottom: 20px;
        }
        
        .btn-add-product{
            background-color: #4e73df;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }
        
        .btn-add-product i{
            margin-right: 8px;
        }
        
        .btn-add-product:hover{
            background-color: #2e59d9;
        }

    </style>

</head>


<body>

    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1>Manage Products</h1>
            <p>View and manage all your products in one place</p>
        </div>
        
        <?php if(isset($_GET['edit']) && $_GET['edit'] == 'success'): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                Product updated successfully!
            </div>
        <?php endif; ?>
        
        <?php if(isset($_GET['delete']) && $_GET['delete'] == 'success'): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                Product deleted successfully!
            </div>
        <?php endif; ?>
        
        <?php if(isset($_GET['delete']) && $_GET['delete'] == 'error'): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                Error deleting product. Please try again.
            </div>
        <?php endif; ?>
        
        <?php if(mysqli_num_rows($sql_result) > 0): ?>
            <div class="products-grid">
                <?php while($dbrow = mysqli_fetch_assoc($sql_result)): ?>
                    <div class="product-card">
                        <div class="product-image-container">
                            <img src="<?php echo htmlspecialchars($dbrow['impath']); ?>" alt="<?php echo htmlspecialchars($dbrow['name']); ?>" class="product-image">
                        </div>
                        <div class="product-details">
                            <h3 class="product-name"><?php echo htmlspecialchars($dbrow['name']); ?></h3>
                            <div class="product-price"><?php echo number_format($dbrow['price'], 2); ?></div>
                            <p class="product-description"><?php echo htmlspecialchars($dbrow['detail']); ?></p>
                            <div class="product-actions">
                                <a href="edit_product.php?id=<?php echo $dbrow['pid']; ?>" class="btn btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="delete_product.php?id=<?php echo $dbrow['pid']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this product?')">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

        <?php else: ?>
            <div class="no-products">
                <i class="fas fa-box-open"></i>
                <h2>No Products Found</h2>
                <p>You haven't added any products yet. Start by adding your first product!</p>
                <a href="home.php" class="btn-add-product">
                    <i class="fas fa-plus"></i> Add Product
                </a>
            </div>
        <?php endif; ?>
    </div>

    
    <script>

        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.btn-delete');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    if (!confirm('Are you sure you want to delete this product?')) {
                        e.preventDefault();
                    }
                });
            });
        });

    </script>
    
</body>
</html>