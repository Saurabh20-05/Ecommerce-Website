<?php

session_start();

if(!isset($_SESSION['login_status']) || $_SESSION['login_status'] == false){
    header("location:../shared/login.html");
    exit();
}

include "menu.html";
include_once "../shared/connection.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce - Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body{
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        .container{
            max-width: 100%;
            margin: 0 auto;
            padding: 20px 15px;
        }
        
        /* Main Banner */
        .main-banner{
            position: relative;
            margin-bottom: 40px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .main-banner img{
            width: 100%;
            height: 400px;
            object-fit: cover;
        }
        
        .banner-content{
            position: absolute;
            bottom: 60px;
            left: 50px;
            color: white;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        
        .banner-content h2{
            font-size: 2.8rem;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .banner-content p{
            font-size: 1.2rem;
            margin-bottom: 20px;
            max-width: 500px;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.6);
        }
        
        .banner-btn{
            display: inline-block;
            background-color: transparent;
            color: white;
            padding: 12px 30px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
            text-shadow: none;
            border: 2px solid white;
        }
        
        .banner-btn:hover{
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        
        .category-banners {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            gap: 20px;
        }
        
        .category-banner{
            flex: 1;
            height: 200px;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }
        
        .category-banner:hover{
            transform: translateY(-5px);
        }
        
        .category-banner img{
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .category-content{
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 15px;
            background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
            color: white;
        }
        
        .category-content h3{
            font-size: 1.5rem;
            margin-bottom: 5px;
        }
        
        .section-title {
            font-size: 2rem;
            margin-bottom: 20px;
            color: #2e384d;
            position: relative;
            padding-bottom: 10px;
        }
        
        .section-title::after{
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background-color: #ff6b6b;
        }
        
        .products-grid{
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .product-card{
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }
        
        .product-card:hover{
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        .product-img{
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .product-info{
            padding: 15px;
        }
        
        .product-name{
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 10px;
            color: #2e384d;
        }
        
        .product-price{
            font-size: 1.3rem;
            color: #4e73df;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        .product-price::after{
            content: " Rs";
            font-size: 0.9rem;
        }
        
        .product-detail{
            font-size: 0.9rem;
            color: #6c757d;
            margin-bottom: 15px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .product-actions{
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .quantity-control{
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 5px;
        }
        
        .quantity-btn{
            background-color: #f0f0f0;
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            font-size: 16px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.3s;
        }
        
        .quantity-btn:hover {
            background-color: #e0e0e0;
        }
        
        .quantity {
            font-weight: bold;
            min-width: 20px;
            text-align: center;
        }
        
        .add-to-cart{
            display: block;
            width: 100%;
            background-color: #ffd93d;
            color: #333;
            border: none;
            padding: 10px;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
            text-align: center;
            text-decoration: none;
        }
        
        .add-to-cart:hover {
            background-color: #ffc93d;
        }
        
        .features {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            gap: 20px;
        }
        
        .feature{
            flex: 1;
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s;
        }
        
        .feature:hover{
            transform: translateY(-5px);
        }
        
        .feature i{
            font-size: 2.5rem;
            color: #6c5ce7;
            margin-bottom: 15px;
        }
        
        .feature h3{
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: #2e384d;
        }
        
        .feature p{
            color: #6c757d;
        }
        
        .promo-banner{
            position: relative;
            margin: 20px auto 40px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            max-width: 1200px;
        }
        
        .promo-banner img{
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
        }
        
        .promo-content{
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: white;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.6);
            width: 90%;
            padding: 20px;
            background: rgba(0,0,0,0.3);
            border-radius: 8px;
        }
        
        .promo-content h2{
            font-size: 2.2rem;
            margin-bottom: 12px;
            font-weight: bold;
        }
        
        .promo-content p{
            font-size: 1.1rem;
            line-height: 1.5;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .newsletter{
            background-color: #a8e6cf;
            color: #2e384d;
            padding: 40px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
        }
        
        .newsletter h2{
            font-size: 2rem;
            margin-bottom: 15px;
        }
        
        .newsletter p{
            margin-bottom: 25px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .newsletter-form{
            display: flex;
            max-width: 500px;
            margin: 0 auto;
        }
        
        .newsletter-input{
            flex: 1;
            padding: 12px 15px;
            border: none;
            border-radius: 5px 0 0 5px;
            font-size: 1rem;
        }
        
        .newsletter-btn{
            background-color: #ff6b6b;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 0 5px 5px 0;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .newsletter-btn:hover{
            background-color: #ff5252;
        }
        
        .footer {
            background-color: #2d3436;
            color: white;
            padding: 60px 0 30px;
            margin-top: 20px;
        }
        
        .footer-content{
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            max-width: 100%;
            margin: 0 auto;
            padding: 0 15px;
            gap: 30px;
        }
        
        .footer-column{
            flex: 1;
            min-width: 200px;
            margin-bottom: 30px;
        }
        
        .footer-column h3{
            font-size: 1.3rem;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }
        
        .footer-column h3::after{
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 30px;
            height: 2px;
            background-color: #ff6b6b;
        }
        
        .footer-links{
            list-style: none;
        }
        
        .footer-links li{
            margin-bottom: 10px;
        }
        
        .footer-links a{
            color: #a8b2bc;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-links a:hover{
            color: white;
        }
        
        .social-links{
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-links a{
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            transition: background-color 0.3s;
            text-decoration: none;
        }
        
        .social-links a:hover{
            background-color: #ff6b6b;
        }
        
        .footer-bottom{
            text-align: center;
            padding-top: 30px;
            margin-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            max-width: 100%;
            margin-left: auto;
            margin-right: auto;
            padding-left: 15px;
            padding-right: 15px;
        }
        
        .footer-bottom p{
            color: #a8b2bc;
        }
        
        @media (max-width: 768px){
            .hero-banner{
                height: 400px;
            }
            
            .hero-content{
                left: 30px;
                max-width: 80%;
            }
            
            .hero-content h1{
                font-size: 2.2rem;
            }
            
            .category-banners{
                flex-direction: column;
            }
            
            .features{
                flex-direction: column;
            }
            
            .newsletter-form{
                flex-direction: column;
            }
            
            .newsletter-input{
                border-radius: 5px;
                margin-bottom: 10px;
            }
            
            .newsletter-btn{
                border-radius: 5px;
            }
        }
        
        .modal{
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            overflow: auto;
        }
        
        .modal-content{
            background-color: white;
            margin: 5% auto;
            width: 80%;
            max-width: 900px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: row;
        }
        
        .modal-image{
            flex: 1;
            min-height: 400px;
            background-color: #f5f7fa;
        }
        
        .modal-image img{
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        .modal-details {
            flex: 1;
            padding: 30px;
            display: flex;
            flex-direction: column;
        }
        
        .modal-title {
            font-size: 1.8rem;
            font-weight: bold;
            margin-bottom: 15px;
            color: #2e384d;
        }
        
        .modal-price {
            font-size: 1.5rem;
            font-weight: bold;
            color: #ff6b6b;
            margin-bottom: 20px;
        }
        
        .modal-description {
            color: #6c757d;
            line-height: 1.6;
            margin-bottom: 30px;
            flex-grow: 1;
        }
    
        .modal-actions{
            display: flex;
            gap: 15px;
        }
        
        .modal-btn{
            flex: 1;
            padding: 12px 20px;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        
        .modal-add-cart{
            background-color: #ffd93d;
            color: #333;
            border: none;
        }
        
        .modal-add-cart:hover{
            background-color: #ffc93d;
        }
        
        .modal-close {
            background-color: #f5f7fa;
            color: #2e384d;
            border: 1px solid #e0e0e0;
        }
        
        .modal-close:hover{
            background-color: #e0e0e0;
        }
        
        .close-modal{
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 24px;
            color: white;
            cursor: pointer;
            z-index: 1001;
        }
        
        .cart-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #4ecdc4;
            color: white;
            padding: 15px 25px;
            border-radius: 5px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            z-index: 2000;
            display: none;
            animation: slideIn 0.3s ease-out;
        }
        
        @keyframes slideIn{
            from{
                transform: translateX(100%);
                opacity: 0;
            }
            to{
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        .cart-notification i{
        }

    </style>
    
</head>


<body>

    <div id="cartNotification" class="cart-notification">
        <span id="cartMessage">Product added to cart successfully!</span>
    </div>
    
    <div class="container">
        <div class="main-banner">
            <img src="../banners/zbanner2.jpg" alt="Main Banner">
            <div class="banner-content">
                <h2>Your Style, Your Way</h2>
                <p>Discover the latest trends and exclusive deals on fashion, electronics, and more. Shop smarter with us!</p>
                <a href="#products" class="banner-btn">Shop Now</a>
            </div>
        </div>
        
        <div class="category-banners">
            <div class="category-banner">
                <img src="https://images.unsplash.com/photo-1498049794561-7780e7231661?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Category 1">
                <div class="category-content">
                    <h3>Electronics</h3>
                    <p>Latest gadgets and tech</p>
                </div>
            </div>
            <div class="category-banner">
                <img src="https://images.unsplash.com/photo-1445205170230-053b83016050?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2071&q=80" alt="Category 2">
                <div class="category-content">
                    <h3>Fashion</h3>
                    <p>Trendy styles for everyone</p>
                </div>
            </div>
            <div class="category-banner">
                <img src="https://images.unsplash.com/photo-1484101403633-562f891dc89a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2074&q=80" alt="Category 3">
                <div class="category-content">
                    <h3>Home & Living</h3>
                    <p>Make your home beautiful</p>
                </div>
            </div>
        </div>
        
        <h2 class="section-title" id="products">Products</h2>
        <div class="products-grid">

<?php

            $sql_result = mysqli_query($conn, "SELECT * FROM product ORDER BY pid DESC LIMIT 8");

while($dbrow = mysqli_fetch_assoc($sql_result)){
                echo "<div class='product-card' onclick='openProductModal($dbrow[pid], \"$dbrow[name]\", $dbrow[price], \"$dbrow[detail]\", \"$dbrow[impath]\")'>
                    <img class='product-img' src='$dbrow[impath]' alt='$dbrow[name]'>
                    <div class='product-info'>
                        <div class='product-name'>$dbrow[name]</div>
                        <div class='product-price'>$dbrow[price]</div>
                        <div class='product-detail'>$dbrow[detail]</div>
                        <div class='product-actions'>
                            <div class='quantity-control'>
                                <button class='quantity-btn' onclick='decreaseQuantity($dbrow[pid], event)'>-</button>
                                <span class='quantity' id='quantity-$dbrow[pid]'>1</span>
                                <button class='quantity-btn' onclick='increaseQuantity($dbrow[pid], event)'>+</button>
                            </div>
                            <a href='javascript:void(0)' class='add-to-cart' onclick='addToCart($dbrow[pid], event)'>
                                <i class='fas fa-shopping-cart'></i> Add to Cart
                            </a>
                        </div>
                    </div>
                </div>";
            }
            ?>
        </div>
        
        <div class="features">
            <div class="feature">
                <i class="fas fa-truck"></i>
                <h3>Free Shipping</h3>
                <p>On all orders over Rs. 1000</p>
            </div>
            <div class="feature">
                <i class="fas fa-undo"></i>
                <h3>Easy Returns</h3>
                <p>30-day return policy</p>
            </div>
            <div class="feature">
                <i class="fas fa-lock"></i>
                <h3>Secure Payment</h3>
                <p>100% secure checkout</p>
            </div>
            <div class="feature">
                <i class="fas fa-headset"></i>
                <h3>24/7 Support</h3>
                <p>Dedicated support team</p>
            </div>
        </div>
        
        <div class="promo-banner">
            <img src="../banners/zbanner3.jpg" alt="Special Offer">
            <div class="promo-content">
                <h2>Love What You've Seen?</h2>
                <p>Join our newsletter community to stay updated with new arrivals and exclusive offers!</p>
            </div>
        </div>
        
        <div class="newsletter">
            <h2>Subscribe to Our Newsletter</h2>
            <p>Stay updated with our latest products and exclusive offers.</p>
            <form class="newsletter-form">
                <input type="email" class="newsletter-input" placeholder="Enter your email address" required>
                <button type="submit" class="newsletter-btn">Subscribe</button>
            </form>
        </div>
    </div>
    
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-column">
                <h3>About Us</h3>
                <p>We are dedicated to providing the best shopping experience with quality products and excellent customer service.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="footer-column">
                <h3>Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="home.php">Home</a></li>
                    <li><a href="viewcart.php">Cart</a></li>
                    <li><a href="vieworders.php">Track Orders</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact Us</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Customer Service</h3>
                <ul class="footer-links">
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Shipping Policy</a></li>
                    <li><a href="#">Return Policy</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Contact Info</h3>
                <ul class="footer-links">
                    <li><i class="fas fa-map-marker-alt"></i> 123 Delhi, Delhi, India</li>
                    <li><i class="fas fa-phone"></i> +91 9876543210</li>
                    <li><i class="fas fa-envelope"></i> saurabh@gmail.com</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 E-Commerce. All Rights Reserved.</p>
        </div>
    </footer>
    
    <div id="productModal" class="modal">
        <span class="close-modal" onclick="closeProductModal()">&times;</span>
        <div class="modal-content">
            <div class="modal-image">
                <img id="modalProductImage" src="" alt="Product Image">
            </div>
            <div class="modal-details">
                <h2 id="modalProductName" class="modal-title"></h2>
                <div id="modalProductPrice" class="modal-price"></div>
                <p id="modalProductDescription" class="modal-description"></p>
                <div class="modal-actions">
                    <a id="modalAddToCart" href="#" class="modal-btn modal-add-cart">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </a>
                    <a id="modalViewReviews" href="#" class="modal-btn modal-add-cart" style="background-color: #6c5ce7;">
                        <i class="fas fa-star"></i> View Reviews
                    </a>
                    <button onclick="closeProductModal()" class="modal-btn modal-close">Close</button>
                </div>
            </div>
        </div>
    </div>
    

    <script>

        function openProductModal(pid, name, price, description, imagePath) {
            document.getElementById('modalProductImage').src = imagePath;
            document.getElementById('modalProductName').textContent = name;
            document.getElementById('modalProductPrice').textContent = '₹' + price;
            document.getElementById('modalProductDescription').textContent = description;
            document.getElementById('modalAddToCart').href = 'javascript:void(0)';
            document.getElementById('modalAddToCart').onclick = function() { addToCart(pid, event); };
            document.getElementById('modalViewReviews').href = 'product_reviews.php?pid=' + pid;
            document.getElementById('productModal').style.display = 'block';
            document.body.style.overflow = 'hidden'; 
        }
        
        function closeProductModal() {
            document.getElementById('productModal').style.display = 'none';
            document.body.style.overflow = 'auto'; 
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('productModal');
            if (event.target == modal) {
                closeProductModal();
            }
        }
        
        function increaseQuantity(pid, event) {
            event.stopPropagation(); 
            const quantityElement = document.getElementById(`quantity-${pid}`);
            let quantity = parseInt(quantityElement.textContent);
            quantityElement.textContent = quantity + 1;
        }
        
        function decreaseQuantity(pid, event) {
            event.stopPropagation(); 
            const quantityElement = document.getElementById(`quantity-${pid}`);
            let quantity = parseInt(quantityElement.textContent);
            if (quantity > 1) {
                quantityElement.textContent = quantity - 1;
            }
        }
        
        function addToCart(pid, event) {
            event.stopPropagation(); 

            const quantityElement = document.getElementById(`quantity-${pid}`);
            const quantity = parseInt(quantityElement.textContent);
            
            const notification = document.getElementById('cartNotification');
            const message = document.getElementById('cartMessage');
            message.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding to cart...';
            notification.style.display = 'block';
            
            closeProductModal();
            
            fetch('add_to_cart.php?pid=' + pid + '&quantity=' + quantity)
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    message.innerHTML = data.message;
                    setTimeout(() => {
                        notification.style.display = 'none';
                    }, 3000);
                } else {
                    message.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + data.message;
                    setTimeout(() => {
                        notification.style.display = 'none';
                    }, 3000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                message.innerHTML = '<i class="fas fa-exclamation-circle"></i> Error adding to cart';
                setTimeout(() => {
                    notification.style.display = 'none';
                }, 3000);
            });
        }

    </script>
    
</body>
</html>
