<?php

session_start();

if(!isset($_SESSION['login_status']) || $_SESSION['login_status'] == false || $_SESSION['usertype'] != 'vendor'){
    header("location:../shared/login.html");
    exit();
}

include "../shared/connection.php";
include "menu.html";

$vendor_id = $_SESSION['userid'];

$reviews_sql = "SELECT r.*, p.name as product_name, p.impath, u.username 
                FROM reviews r 
                INNER JOIN product p ON r.product_id = p.pid 
                INNER JOIN user u ON r.userid = u.userid 
                WHERE p.owner = ? 
                ORDER BY r.review_date DESC";
$stmt = mysqli_prepare($conn, $reviews_sql);
mysqli_stmt_bind_param($stmt, "i", $vendor_id);
mysqli_stmt_execute($stmt);
$reviews_result = mysqli_stmt_get_result($stmt);

$avg_rating_sql = "SELECT AVG(r.rating) as avg_rating, COUNT(*) as total_reviews 
                   FROM reviews r 
                   INNER JOIN product p ON r.product_id = p.pid 
                   WHERE p.owner = ?";
$stmt = mysqli_prepare($conn, $avg_rating_sql);
mysqli_stmt_bind_param($stmt, "i", $vendor_id);
mysqli_stmt_execute($stmt);
$avg_rating_result = mysqli_stmt_get_result($stmt);
$rating_data = mysqli_fetch_assoc($avg_rating_result);

$avg_rating = $rating_data['avg_rating'] ? round($rating_data['avg_rating'], 1) : 0;
$total_reviews = $rating_data['total_reviews'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Reviews - Vendor Dashboard</title>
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
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .header h1{
            color: #2c3e50;
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        .stats{
            display: flex;
            gap: 30px;
            margin-top: 20px;
        }
        
        .stat-card{
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            flex: 1;
            text-align: center;
        }
        
        .stat-number{
            font-size: 36px;
            font-weight: 600;
            color: #3498db;
            margin-bottom: 5px;
        }
        
        .stat-label{
            color: #666;
            font-size: 14px;
        }
        
        .reviews-grid{
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .review-card{
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .review-header{
            padding: 15px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .product-info{
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .product-image{
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 5px;
        }
        
        .product-name{
            font-weight: 600;
            color: #2c3e50;
        }
        
        .review-date{
            color: #666;
            font-size: 14px;
        }
        
        .review-content{
            padding: 15px;
        }
        
        .reviewer{
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .rating{
            color: #f1c40f;
            margin-bottom: 10px;
        }
        
        .comment{
            color: #666;
            font-size: 14px;
            line-height: 1.6;
        }
        
        .no-reviews{
            text-align: center;
            padding: 50px 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            grid-column: 1 / -1;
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
        }
        
        .filters{
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .filter-group{
            flex: 1;
        }
        
        .filter-label{
            display: block;
            margin-bottom: 5px;
            color: #666;
            font-size: 14px;
        }
        
        .filter-select{
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: white;
        }

    </style>

</head>


<body>

    <div class="container">

        <div class="header">
            <h1>Product Reviews</h1>
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_reviews; ?></div>
                    <div class="stat-label">Total Reviews</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $avg_rating; ?></div>
                    <div class="stat-label">Average Rating</div>
                </div>
            </div>
        </div>
        
        <div class="filters">
            <div class="filter-group">
                <label class="filter-label">Sort By</label>
                <select class="filter-select" id="sort-select">
                    <option value="newest">Newest First</option>
                    <option value="oldest">Oldest First</option>
                    <option value="highest">Highest Rating</option>
                    <option value="lowest">Lowest Rating</option>
                </select>
            </div>
            <div class="filter-group">
                <label class="filter-label">Filter By Rating</label>
                <select class="filter-select" id="rating-select">
                    <option value="all">All Ratings</option>
                    <option value="5">5 Stars</option>
                    <option value="4">4 Stars</option>
                    <option value="3">3 Stars</option>
                    <option value="2">2 Stars</option>
                    <option value="1">1 Star</option>
                </select>
            </div>
        </div>
        
        <div class="reviews-grid">

            <?php if(mysqli_num_rows($reviews_result) > 0): ?>
                <?php while($review = mysqli_fetch_assoc($reviews_result)): ?>
                    <div class="review-card">
                        <div class="review-header">
                            <div class="product-info">
                                <img src="<?php echo htmlspecialchars($review['impath']); ?>" alt="<?php echo htmlspecialchars($review['product_name']); ?>" class="product-image">
                                <div class="product-name"><?php echo htmlspecialchars($review['product_name']); ?></div>
                            </div>
                            <div class="review-date"><?php echo date('M d, Y', strtotime($review['review_date'])); ?></div>
                        </div>
                        <div class="review-content">
                            <div class="reviewer"><?php echo htmlspecialchars($review['username']); ?></div>
                            <div class="rating">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star" style="color: <?php echo $i <= $review['rating'] ? '#f1c40f' : '#ddd'; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <div class="comment">
                                <?php echo nl2br(htmlspecialchars($review['comment'])); ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>

            <?php else: ?>
                <div class="no-reviews">
                    <i class="far fa-comment-alt"></i>
                    <h3>No Reviews Yet</h3>
                    <p>Reviews from your customers will appear here.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>

        document.getElementById('sort-select').addEventListener('change', function() {
        });
        
        document.getElementById('rating-select').addEventListener('change', function() {
        });

    </script>
    
</body>
</html> 