<?php

session_start();

if(!isset($_SESSION['login_status']) || $_SESSION['login_status'] == false){
    header("location:../shared/login.html");
    exit();
}

include "menu.html";
include "../shared/connection.php";

if(!isset($_SESSION['userid']))
{
    $error_message = "Error: User session not found";
    $error_type = "session";
} 
else 
{
    $userid = $_SESSION['userid'];
    $sql_result = mysqli_query($conn, "select * from cart inner join product on cart.pid=product.pid where userid=$userid");

    if(!$sql_result) 
    {
        $error_message = "Error: Could not fetch cart items";
        $error_type = "database";
    }
}

$total = 0;
$has_items = false;
$cart_items = [];
$grouped_items = [];

if(!isset($error_message)) 
{
    while($dbrow = mysqli_fetch_assoc($sql_result)){
        $has_items = true;
        $cart_items[] = $dbrow;
    }
    
    foreach($cart_items as $item){
        $pid = $item['pid'];
        if(!isset($grouped_items[$pid])) {
            $grouped_items[$pid] = [
                'name' => $item['name'],
                'price' => $item['price'],
                'detail' => $item['detail'],
                'impath' => $item['impath'],
                'quantity' => 1,
                'cartids' => [$item['cartid']]
            ];
        } 
        else {
            $grouped_items[$pid]['quantity']++;
            $grouped_items[$pid]['cartids'][] = $item['cartid'];
        }
        $total += $item['price'];
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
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

        .cart-container{
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .cart-header{
            margin-bottom: 30px;
            text-align: center;
        }

        .cart-header h1{
            font-size: 28px;
            color: #2e384d;
            margin-bottom: 10px;
        }

        .cart-items{
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .cart-item{
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .cart-item:hover{
            transform: translateY(-5px);
        }

        .item-image{
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .item-details{
            padding: 15px;
        }

        .item-name{
            font-size: 18px;
            font-weight: 600;
            color: #2e384d;
            margin-bottom: 10px;
        }

        .item-price{
            font-size: 20px;
            color: #4e73df;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .item-description{
            color: #6c757d;
            font-size: 14px;
            margin-bottom: 15px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .quantity-control{
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            justify-content: center;
        }

        .quantity-btn{
            background-color: #f8f9fc;
            border: 1px solid #d1d3e2;
            color: #4e73df;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s;
        }

        .quantity-btn:hover{
            background-color: #4e73df;
            color: white;
            border-color: #4e73df;
        }

        .quantity-display{
            margin: 0 15px;
            font-size: 18px;
            font-weight: 600;
            color: #2e384d;
            min-width: 30px;
            text-align: center;
        }

        .remove-btn{
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            width: 100%;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }

        .remove-btn:hover{
            background-color: #c82333;
        }

        .order-summary{
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 20px;
            text-align: center;
            margin-top: 30px;
        }

        .order-summary h2{
            color: #2e384d;
            margin-bottom: 15px;
        }

        .total-amount{
            font-size: 24px;
            color: #4e73df;
            font-weight: 600;
            margin: 15px 0;
        }

        .place-order-btn{
            background-color: #4e73df;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
        }

        .place-order-btn:hover{
            background-color: #2e59d9;
        }

        .continue-shopping-btn{
            background-color: #6c757d;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
        }

        .continue-shopping-btn:hover{
            background-color: #5a6268;
        }

        .empty-cart{
            text-align: center;
            padding: 50px 20px;
        }

        .empty-cart i{
            font-size: 48px;
            color: #6c757d;
            margin-bottom: 20px;
        }

        .empty-cart h2{
            color: #2e384d;
            margin-bottom: 15px;
        }

        .empty-cart p{
            color: #6c757d;
            margin-bottom: 20px;
        }

        @media (max-width: 768px){
            .cart-items {
                grid-template-columns: 1fr;
            }
        }

    </style>

</head>


<body>

    <div class="cart-container">

        <div class="cart-header">
            <h1>Your Shopping Cart</h1>
        </div>

        <?php if(isset($error_message)): ?>
            <div class="empty-cart">
                <i class="fas fa-exclamation-circle"></i>
                <h2><?php echo $error_message; ?></h2>
                <a href="home.php" class="continue-shopping-btn">
                    <i class="fas fa-arrow-left"></i> Return to Home
                </a>
            </div>
        <?php else: ?>

            <div class="cart-items">
                <?php foreach($grouped_items as $pid => $item): ?>
                    <div class="cart-item">
                        <img class="item-image" src="<?php echo $item['impath']; ?>" alt="<?php echo $item['name']; ?>">
                        <div class="item-details">
                            <div class="item-name"><?php echo $item['name']; ?></div>
                            <div class="item-price">₹<?php echo $item['price']; ?></div>
                            <div class="item-description"><?php echo $item['detail']; ?></div>
                            
                            <div class="quantity-control">
                                <button class="quantity-btn" onclick="updateQuantity(<?php echo $pid; ?>, 'decrease')">-</button>
                                <div class="quantity-display" id="quantity-<?php echo $pid; ?>"><?php echo $item['quantity']; ?></div>
                                <button class="quantity-btn" onclick="updateQuantity(<?php echo $pid; ?>, 'increase')">+</button>
                            </div>
                            
                            <a href="deletecart.php?cartid=<?php echo implode(',', $item['cartids']); ?>" class="remove-btn">
                                <i class="fas fa-trash"></i> Remove from Cart
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if($has_items): ?>
                <div class="order-summary">
                    <h2>Order Summary</h2>
                    <div class="total-amount">Total: ₹<?php echo $total; ?></div>
                    <a href="placeorder.php" class="place-order-btn">
                        <i class="fas fa-shopping-bag"></i> Place Order
                    </a>
                </div>

            <?php else: ?>
                <div class="empty-cart">
                    <i class="fas fa-shopping-cart"></i>
                    <h2>Your cart is empty</h2>
                    <p>Looks like you haven't added any items to your cart yet.</p>
                    <a href="home.php" class="continue-shopping-btn">
                        Continue Shopping
                    </a>
                </div>

            <?php endif; ?>
        <?php endif; ?>

        <?php if(isset($_GET['error'])): ?>
            <?php if($_GET['error'] == 'empty'): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>Your cart is empty. Please add items before placing an order.</span>
                </div>

            <?php elseif($_GET['error'] == 'failed'): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>Failed to place order. Please try again.</span>
                </div>
            <?php endif; ?>
        <?php endif; ?>

    </div>


    <script>

        function updateQuantity(pid, action){
            const quantityElement = document.getElementById(`quantity-${pid}`);
            const totalElement = document.querySelector('.total-amount');
            
            quantityElement.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            
            fetch('update_cart_quantity.php',{
                method: 'POST',
                headers:{
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `pid=${pid}&action=${action}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success){
                    quantityElement.textContent = data.quantity;
                    
                    if (totalElement) 
                    {
                        totalElement.textContent = `Total: ₹${data.total}`;
                    }
                    
                    if (data.quantity === 0 || data.removed) 
                    {
                        const cartItem = quantityElement.closest('.cart-item');
                        if (cartItem) 
                        {
                            cartItem.remove();
                            
                            const cartItems = document.querySelectorAll('.cart-item');
                            if (cartItems.length === 0)
                            {
                                location.reload(); 
                            }
                        }
                    }
                }
                else 
                {
                    alert(data.message || 'Error updating quantity');
                    location.reload(); 
                }
            })

            .catch(error => {
                console.error('Error:', error);
                alert('Error updating quantity. Please try again.');
                location.reload(); 
            });
        }

    </script>
    
</body>
</html>