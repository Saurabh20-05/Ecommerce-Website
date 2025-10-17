<?php

session_start();

if(!isset($_SESSION['login_status']) || $_SESSION['login_status'] == false){
    header("location:../shared/login.html");
    exit();
}

include "../shared/connection.php";

$userid = $_SESSION['userid'];
$product_id = isset($_GET['pid']) ? intval($_GET['pid']) : 0;

if($product_id <= 0) 
{
    header("location:home.php");
    exit();
}

$product_sql = "SELECT * FROM product WHERE pid = ?";
$stmt = mysqli_prepare($conn, $product_sql);
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$product_result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($product_result);

if(!$product) 
{
    header("location:home.php");
    exit();
}

$purchase_sql = "SELECT oi.* FROM order_items oi 
                 INNER JOIN orders o ON oi.order_id = o.order_id 
                 WHERE o.userid = ? AND oi.product_id = ?";
$stmt = mysqli_prepare($conn, $purchase_sql);
mysqli_stmt_bind_param($stmt, "ii", $userid, $product_id);
mysqli_stmt_execute($stmt);
$purchase_result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($purchase_result) == 0) 
{
    header("location:home.php");
    exit();
}

$review_check_sql = "SELECT * FROM reviews WHERE userid = ? AND product_id = ?";
$stmt = mysqli_prepare($conn, $review_check_sql);
mysqli_stmt_bind_param($stmt, "ii", $userid, $product_id);
mysqli_stmt_execute($stmt);
$review_check_result = mysqli_stmt_get_result($stmt);
$existing_review = mysqli_fetch_assoc($review_check_result);

if($_SERVER['REQUEST_METHOD'] == 'POST') 
{
    $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
    $comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
    
    if($rating >= 1 && $rating <= 5 && !empty($comment)) 
    {
        if($existing_review) 
        {
            $update_sql = "UPDATE reviews SET rating = ?, comment = ? WHERE userid = ? AND product_id = ?";
            $stmt = mysqli_prepare($conn, $update_sql);
            mysqli_stmt_bind_param($stmt, "isii", $rating, $comment, $userid, $product_id);
        } 
        else{
            $insert_sql = "INSERT INTO reviews (userid, product_id, rating, comment) VALUES (?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $insert_sql);
            mysqli_stmt_bind_param($stmt, "iiis", $userid, $product_id, $rating, $comment);
        }
        
        if(mysqli_stmt_execute($stmt)) 
        {
            header("location:product_reviews.php?pid=" . $product_id);
            exit();
        }
    }
    
    $error = "Please provide a valid rating (1-5) and comment.";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Write a Review</title>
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
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header{
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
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
        
        .review-form{
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            padding: 30px;
        }
        
        .form-group{
            margin-bottom: 20px;
        }
        
        .form-group label{
            display: block;
            margin-bottom: 10px;
            color: #2c3e50;
            font-weight: 500;
        }
        
        .rating-input{
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 5px;
        }
        
        .rating-input input{
            display: none;
        }
        
        .rating-input label{
            cursor: pointer;
            font-size: 30px;
            color: #ddd;
            transition: color 0.3s;
        }
        
        .rating-input label:hover,
        .rating-input label:hover ~ label,
        .rating-input input:checked ~ label {
            color: #f1c40f;
        }
        
        .comment-input{
            width: 100%;
            min-height: 150px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            resize: vertical;
            font-size: 16px;
        }
        
        .comment-input:focus{
            outline: none;
            border-color: #3498db;
        }
        
        .submit-btn{
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 12px 25px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .submit-btn:hover{
            background-color: #2980b9;
        }
        
        .error-message{
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

    </style>

</head>


<body>

    <div class="container">

        <div class="header">

        
            <h1>Write a Review</h1>
            <a href="product_reviews.php?pid=<?php echo $product_id; ?>" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Reviews
            </a>
        </div>
        
        <div class="product-card">

            <img src="<?php echo htmlspecialchars($product['impath']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
            <div class="product-details">
                <h2><?php echo htmlspecialchars($product['name']); ?></h2>
                <div class="product-price">₹<?php echo number_format($product['price'], 2); ?></div>
                <div class="product-description"><?php echo htmlspecialchars($product['detail']); ?></div>
            </div>
        </div>
        
        <div class="review-form">

            <?php if(isset($error)): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Your Rating</label>
                    <div class="rating-input">
                        <input type="radio" id="star5" name="rating" value="5" <?php echo ($existing_review && $existing_review['rating'] == 5) ? 'checked' : ''; ?>>
                        <label for="star5"><i class="fas fa-star"></i></label>
                        <input type="radio" id="star4" name="rating" value="4" <?php echo ($existing_review && $existing_review['rating'] == 4) ? 'checked' : ''; ?>>
                        <label for="star4"><i class="fas fa-star"></i></label>
                        <input type="radio" id="star3" name="rating" value="3" <?php echo ($existing_review && $existing_review['rating'] == 3) ? 'checked' : ''; ?>>
                        <label for="star3"><i class="fas fa-star"></i></label>
                        <input type="radio" id="star2" name="rating" value="2" <?php echo ($existing_review && $existing_review['rating'] == 2) ? 'checked' : ''; ?>>
                        <label for="star2"><i class="fas fa-star"></i></label>
                        <input type="radio" id="star1" name="rating" value="1" <?php echo ($existing_review && $existing_review['rating'] == 1) ? 'checked' : ''; ?>>
                        <label for="star1"><i class="fas fa-star"></i></label>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="comment">Your Review</label>
                    <textarea id="comment" name="comment" class="comment-input" placeholder="Share your experience with this product..." required><?php echo $existing_review ? htmlspecialchars($existing_review['comment']) : ''; ?></textarea>
                </div>
                
                <button type="submit" class="submit-btn">
                    <?php echo $existing_review ? 'Update Review' : 'Submit Review'; ?>
                </button>

            </form>

        </div>
    </div>
    
</body>
</html> 