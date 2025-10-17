<?php

session_start();

if(!isset($_SESSION['login_status']) || $_SESSION['login_status'] == false){
    header("location:../shared/login.html");
    exit();
}

include "../shared/connection.php";

$product_id = isset($_GET['pid']) ? intval($_GET['pid']) : 0;

if($product_id <= 0) {
    header("location:home.php");
    exit();
}

$product_sql = "SELECT * FROM product WHERE pid = ?";
$stmt = mysqli_prepare($conn, $product_sql);
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$product_result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($product_result);

if(!$product) {
    header("location:home.php");
    exit();
}

$reviews_sql = "SELECT r.*, u.username 
                FROM reviews r 
                INNER JOIN user u ON r.userid = u.userid 
                WHERE r.product_id = ? 
                ORDER BY r.review_date DESC";
$stmt = mysqli_prepare($conn, $reviews_sql);
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$reviews_result = mysqli_stmt_get_result($stmt);

$avg_rating_sql = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews 
                   FROM reviews 
                   WHERE product_id = ?";
$stmt = mysqli_prepare($conn, $avg_rating_sql);
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$avg_rating_result = mysqli_stmt_get_result($stmt);
$rating_data = mysqli_fetch_assoc($avg_rating_result);

$avg_rating = $rating_data['avg_rating'] ? round($rating_data['avg_rating'], 1) : 0;
$total_reviews = $rating_data['total_reviews'];

$userid = $_SESSION['userid'];
$purchase_sql = "SELECT oi.* FROM order_items oi 
                 INNER JOIN orders o ON oi.order_id = o.order_id 
                 WHERE o.userid = ? AND oi.product_id = ?";
$stmt = mysqli_prepare($conn, $purchase_sql);
mysqli_stmt_bind_param($stmt, "ii", $userid, $product_id);
mysqli_stmt_execute($stmt);
$purchase_result = mysqli_stmt_get_result($stmt);
$has_purchased = mysqli_num_rows($purchase_result) > 0;

$review_check_sql = "SELECT * FROM reviews WHERE userid = ? AND product_id = ?";
$stmt = mysqli_prepare($conn, $review_check_sql);
mysqli_stmt_bind_param($stmt, "ii", $userid, $product_id);
mysqli_stmt_execute($stmt);
$review_check_result = mysqli_stmt_get_result($stmt);
$has_reviewed = mysqli_num_rows($review_check_result) > 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Reviews</title>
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
            max-width: 1000px;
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
        
        .product-card{
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            padding: 30px;
            margin-bottom: 30px;
            display: flex;
            gap: 30px;
        }
        
        .product-image{
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 5px;
        }
        
        .product-details{
            flex-grow: 1;
        }
        
        .product-details h2{
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 24px;
        }
        
        .product-price{
            color: #3498db;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .product-description{
            color: #666;
            margin-bottom: 20px;
        }
        
        .rating-summary{
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .average-rating{
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .rating-number{
            font-size: 36px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .rating-stars{
            color: #f1c40f;
            font-size: 20px;
        }
        
        .total-reviews{
            color: #666;
            font-size: 14px;
        }
        
        .rating-bars{
            flex-grow: 1;
        }
        
        .rating-bar{
            display: flex;
            align-items: center;
            margin-bottom: 5px;
        }
        
        .rating-label{
            width: 80px;
            color: #666;
            font-size: 14px;
        }
        
        .rating-progress{
            flex-grow: 1;
            height: 8px;
            background-color: #eee;
            border-radius: 4px;
            overflow: hidden;
            margin: 0 10px;
        }
        
        .rating-fill{
            height: 100%;
            background-color: #f1c40f;
        }
        
        .rating-count{
            width: 40px;
            color: #666;
            font-size: 14px;
            text-align: right;
        }
        
        .review-btn{
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .review-btn:hover{
            background-color: #2980b9;
        }
        
        .reviews-section{
            margin-top: 30px;
        }
        
        .reviews-header{
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .reviews-header h2{
            color: #2c3e50;
            font-size: 20px;
        }
        
        .review-card{
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .review-header{
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }
        
        .reviewer{
            font-weight: 600;
            color: #2c3e50;
        }
        
        .review-date{
            color: #666;
            font-size: 14px;
        }
        
        .review-rating{
            color: #f1c40f;
            margin-bottom: 10px;
        }
        
        .review-comment{
            color: #333;
            line-height: 1.6;
        }
        
        .no-reviews{
            text-align: center;
            padding: 50px 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .no-reviews i{
            font-size: 48px;
            color: #ccc;
            margin-bottom: 20px;
        }
        
        .no-reviews h3{
            color: #666;
            margin-bottom: 10px;
        }
        
        .no-reviews p{
            color: #999;
            margin-bottom: 20px;
        }

    </style>

</head>


<body>

    <div class="container">
        <div class="header">
            <h1>Product Reviews</h1>
            <a href="home.php" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Shop
            </a>
        </div>
        
        <div class="product-card">
            <img src="<?php echo htmlspecialchars($product['impath']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
            <div class="product-details">
                <h2><?php echo htmlspecialchars($product['name']); ?></h2>
                <div class="product-price">₹<?php echo number_format($product['price'], 2); ?></div>
                <div class="product-description"><?php echo htmlspecialchars($product['detail']); ?></div>
                
                <div class="rating-summary">
                    <div class="average-rating">
                        <div class="rating-number"><?php echo $avg_rating; ?></div>
                        <div class="rating-stars">
                            <?php
                            $full_stars = floor($avg_rating);
                            $half_star = $avg_rating - $full_stars >= 0.5;
                            
                            for($i = 1; $i <= 5; $i++)
                            {
                                if($i <= $full_stars) 
                                {
                                    echo '<i class="fas fa-star"></i>';
                                } 
                                elseif($i == $full_stars + 1 && $half_star) 
                                {
                                    echo '<i class="fas fa-star-half-alt"></i>';
                                } 
                                else 
                                {
                                    echo '<i class="far fa-star"></i>';
                                }
                            }
                            ?>
                        </div>
                        <div class="total-reviews"><?php echo $total_reviews; ?> reviews</div>
                    </div>
                    
                    <div class="rating-bars">
                        <?php
                        $rating_dist_sql = "SELECT rating, COUNT(*) as count 
                                          FROM reviews 
                                          WHERE product_id = ? 
                                          GROUP BY rating 
                                          ORDER BY rating DESC";
                        $stmt = mysqli_prepare($conn, $rating_dist_sql);
                        mysqli_stmt_bind_param($stmt, "i", $product_id);
                        mysqli_stmt_execute($stmt);
                        $rating_dist_result = mysqli_stmt_get_result($stmt);
                        
                        $rating_counts = [];
                        while($row = mysqli_fetch_assoc($rating_dist_result)) 
                        {
                            $rating_counts[$row['rating']] = $row['count'];
                        }
                        
                        for($i = 5; $i >= 1; $i--) 
                        {
                            $count = isset($rating_counts[$i]) ? $rating_counts[$i] : 0;
                            $percentage = $total_reviews > 0 ? ($count / $total_reviews) * 100 : 0;
                            ?>
                            <div class="rating-bar">
                                <div class="rating-label"><?php echo $i; ?> stars</div>
                                <div class="rating-progress">
                                    <div class="rating-fill" style="width: <?php echo $percentage; ?>%"></div>
                                </div>
                                <div class="rating-count"><?php echo $count; ?></div>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>
                
                <?php if($has_purchased && !$has_reviewed): ?>
                    <a href="submit_review.php?pid=<?php echo $product_id; ?>" class="review-btn">
                        <i class="fas fa-star"></i> Write a Review
                    </a>

                <?php elseif($has_reviewed): ?>
                    <a href="submit_review.php?pid=<?php echo $product_id; ?>" class="review-btn">
                        <i class="fas fa-edit"></i> Edit Your Review
                    </a>
                <?php endif; ?>

            </div>
        </div>
        
        <div class="reviews-section">
            <div class="reviews-header">
                <h2>Customer Reviews</h2>

                <?php if($has_purchased && !$has_reviewed): ?>
                    <a href="submit_review.php?pid=<?php echo $product_id; ?>" class="review-btn">
                        <i class="fas fa-star"></i> Write a Review
                    </a>
                <?php endif; ?>
            </div>
            
            <?php if(mysqli_num_rows($reviews_result) > 0): ?>
                <?php while($review = mysqli_fetch_assoc($reviews_result)): ?>
                    <div class="review-card">
                        <div class="review-header">
                            <div class="reviewer"><?php echo htmlspecialchars($review['username']); ?></div>
                            <div class="review-date"><?php echo date('M d, Y', strtotime($review['review_date'])); ?></div>
                        </div>
                        <div class="review-rating">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star" style="color: <?php echo $i <= $review['rating'] ? '#f1c40f' : '#ddd'; ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <div class="review-comment">
                            <?php echo nl2br(htmlspecialchars($review['comment'])); ?>
                        </div>
                    </div>
                <?php endwhile; ?>
                
            <?php else: ?>

                <div class="no-reviews">
                    <i class="far fa-comment-alt"></i>
                    <h3>No Reviews Yet</h3>
                    <p>Be the first to review this product!</p>
                    <?php if($has_purchased && !$has_reviewed): ?>
                        <a href="submit_review.php?pid=<?php echo $product_id; ?>" class="review-btn">
                            <i class="fas fa-star"></i> Write a Review
                        </a>
                    <?php endif; ?>

                    
                </div>
            <?php endif; ?>
        </div>
        
    </div>

</body>
</html> 