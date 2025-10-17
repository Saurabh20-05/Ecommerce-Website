<?php
session_start();

if(!isset($_SESSION['login_status']) || $_SESSION['login_status'] == false || $_SESSION['usertype'] != 'admin'){
    header("location:../shared/login.html");
    exit();
}

include_once "../shared/connection.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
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

        .navbar{
            background-color: #2d3436;
            padding: 15px 0;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .nav-content{
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .nav-title{
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .logout-btn{
            background-color: #ff6b6b;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .logout-btn:hover{
            background-color: #ff5252;
        }

        .main-container{
            display: flex;
            margin-top: 60px;
            min-height: calc(100vh - 60px);
        }

        .sidebar{
            width: 300px;
            background-color: white;
            position: fixed;
            left: 0;
            top: 60px;
            bottom: 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
        }

        .admin-info{
            flex: 1;
            display: flex;
            flex-direction: column;
            padding: 20px;
        }

        .admin-photo{
            width: 100%;
            height: 350px;
            border-radius: 10px;
            object-fit: cover;
            margin-bottom: 20px;
            border: 3px solid #ffd93d;
        }

        .admin-name{
            font-size: 1.8rem;
            font-weight: bold;
            color: #2d3436;
            margin-bottom: 5px;
            text-align: center;
        }

        .admin-title{
            color: #6c757d;
            font-size: 1.2rem;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .content{
            flex: 1;
            margin-left: 300px;
            padding: 20px;
        }

        .stats-container{
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card{
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .stat-value{
            font-size: 2rem;
            font-weight: bold;
            color: #2d3436;
            margin-bottom: 5px;
        }

        .stat-label{
            color: #6c757d;
            font-size: 1rem;
        }

        .users-section{
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .section-header{
            padding: 20px;
            border-bottom: 1px solid #e9ecef;
        }

        .section-title{
            font-size: 1.3rem;
            color: #2d3436;
            margin-bottom: 0;
        }

        .user-list{
            padding: 20px;
        }

        .user-item{
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #e9ecef;
        }

        .user-item:last-child{
            border-bottom: none;
        }

        .user-info{
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-details{
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .user-name{
            font-weight: 600;
            color: #2d3436;
            font-size: 1.1rem;
        }

        .user-joined{
            color: #6c757d;
            font-size: 0.9rem;
            border-bottom: 1px solid #e9ecef;
            padding-bottom: 5px;
            margin-bottom: 5px;
        }

        .user-meta{
            color: #6c757d;
            font-size: 0.95rem;
        }

        .delete-btn{
            background-color: #ff6b6b;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .delete-btn:hover{
            background-color: #ff5252;
        }

        .notification{
            position: fixed;
            top: 70px;
            right: -500px;
            padding: 12px 25px;
            background-color: #00b894;
            color: white;
            border-radius: 4px;
            transition: right 0.3s ease-in-out;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            white-space: nowrap;
        }

        .notification.show{
            right: 20px; 
        }

        .notification-message{
            font-size: 0.95rem;
            margin: 0;
            color: white;
        }
    </style>

</head>


<body>

    <nav class="navbar">
        <div class="nav-content">
            <div class="nav-title">Admin Panel</div>
            <a href="../shared/logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </nav>

    <div id="notification" class="notification">
        <p class="notification-message"></p>
    </div>

    <div class="main-container">
        <div class="sidebar">
            <div class="admin-info">
                <img src="personal_photo.jpg" alt="Admin" class="admin-photo">
                <div class="admin-name">SAURABH</div>
                <div class="admin-title">Admin</div>
            </div>
        </div>

        <div class="content">
            <div class="stats-container">
                <?php
                $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM user WHERE usertype='customer'");
                $customers = mysqli_fetch_assoc($result)['count'];
                
                $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM user WHERE usertype='vendor'");
                $vendors = mysqli_fetch_assoc($result)['count'];
                
                $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM product");
                $products = mysqli_fetch_assoc($result)['count'];
                ?>
                
                <div class="stat-card">
                    <div class="stat-value"><span class="customer-count"><?php echo $customers; ?></span></div>
                    <div class="stat-label">Customers</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-value"><span class="vendor-count"><?php echo $vendors; ?></span></div>
                    <div class="stat-label">Vendors</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-value"><?php echo $products; ?></div>
                    <div class="stat-label">Products</div>
                </div>
            </div>

            <div class="users-section">
                <div class="section-header">
                    <h2 class="section-title">Vendors</h2>
                </div>
                <div class="user-list">
                    <?php
                    $result = mysqli_query($conn, "SELECT u.*, 
                        (SELECT COUNT(*) FROM product WHERE userid = u.userid) as product_count,
                        DATE_FORMAT(u.created_date, '%M %d, %Y') as join_date 
                        FROM user u 
                        WHERE usertype='vendor' 
                        ORDER BY username");
                    
                    while($row = mysqli_fetch_assoc($result))
                    {
                        echo "<div class='user-item' data-userid='" . $row['userid'] . "'>
                            <div class='user-info'>
                                <div class='user-details'>
                                    <span class='user-name'>" . $row['username'] . "</span>
                                    <span class='user-joined'>Joined: " . $row['join_date'] . "</span>
                                    <span class='user-meta'>Total Products: " . $row['product_count'] . "</span>
                                </div>
                            </div>
                            <button class='delete-btn' onclick='deleteUser(" . $row['userid'] . ")'>
                                <i class='fas fa-trash'></i> Remove
                            </button>
                        </div>";
                    }
                    ?>
                </div>
            </div>

            <div class="users-section">
                <div class="section-header">
                    <h2 class="section-title">Customers</h2>
                </div>
                <div class="user-list">
                    <?php
                    $result = mysqli_query($conn, "SELECT u.*, 
                        (SELECT COUNT(*) FROM orders WHERE userid = u.userid) as order_count,
                        DATE_FORMAT(u.created_date, '%M %d, %Y') as join_date 
                        FROM user u 
                        WHERE usertype='customer' 
                        ORDER BY username");
                    
                    while($row = mysqli_fetch_assoc($result))
                    {
                        echo "<div class='user-item' data-userid='" . $row['userid'] . "'>
                            <div class='user-info'>
                                <div class='user-details'>
                                    <span class='user-name'>" . $row['username'] . "</span>
                                    <span class='user-joined'>Joined: " . $row['join_date'] . "</span>
                                    <span class='user-meta'>Total Orders: " . $row['order_count'] . "</span>
                                </div>
                            </div>
                            <button class='delete-btn' onclick='deleteUser(" . $row['userid'] . ")'>
                                <i class='fas fa-trash'></i> Remove
                            </button>
                        </div>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>


    <script>
    function showNotification(message, type = 'success')
    {
        const notification = document.getElementById('notification');
        const messageEl = notification.querySelector('.notification-message');
        
        messageEl.textContent = message;
        
        notification.classList.add('show');
        
        setTimeout(() => {
            notification.classList.remove('show');
        }, 3000);
    }

    function deleteUser(userId)
    {
        if(confirm('Are you sure you want to remove this user?')){
            fetch('delete_user.php?id=' + userId)
                .then(response => response.json())
                .then(data => {
                    if(data.success){
                        showNotification(data.message, 'success');
                        const userElement = document.querySelector(`[data-userid="${userId}"]`);
                        if(userElement) {
                            userElement.remove();
                        }
                        const statElement = document.querySelector(`.${data.userType}-count`);
                        if(statElement) {
                            let count = parseInt(statElement.textContent) - 1;
                            statElement.textContent = count;
                        }
                    } else {
                        showNotification(data.message, 'error');
                    }
                })
                .catch(error =>{
                    showNotification('Error removing user', 'error');
                });
        }
    }

    </script>

</body>
</html>