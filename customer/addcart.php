<?php

session_start();

$userid=$_SESSION['userid'];
$pid=$_GET['pid'];

include "../shared/connection.php";

$status = mysqli_query($conn, "insert into cart(userid, pid) values($userid, $pid)");

if($status)
{
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <title>Product Added to Cart</title>

        <style>

            body{
                font-family: Arial, sans-serif;
                text-align: center;
                margin-top: 50px;
            }

            .message{
                font-size: 24px;
                margin-bottom: 30px;
            }

            .buttons{
                margin-top: 20px;
            }

            .button{
                display: inline-block;
                padding: 10px 20px;
                margin: 0 10px;
                background-color: #4CAF50;
                color: white;
                text-decoration: none;
                border-radius: 5px;
            }

            .button:hover{
                background-color: #45a049;
            }

        </style>

    </head>


    <body>

        <div class="message">Product Added to Cart Successfully!</div>
        <div class="buttons">
            <a href="home.php" class="button">Continue Shopping</a>
            <a href="viewcart.php" class="button">View Cart</a>
        </div>

    </body>

    </html>
    <?php
    
}

?>