<?php
session_start();

if(!isset($_SESSION['login_status']) || $_SESSION['login_status'] == false || $_SESSION['usertype'] != 'admin'){
    header("location:../shared/login.html");
    exit();
}

include_once "../shared/connection.php";

if(isset($_GET['id'])) {
    $userId = $_GET['id'];
    
    $userResult = mysqli_query($conn, "SELECT usertype, username FROM user WHERE userid = $userId");
    $userData = mysqli_fetch_assoc($userResult);
    $userType = $userData['usertype'];
    $username = $userData['username'];
    
    if($userType == 'vendor'){
        mysqli_query($conn, "DELETE FROM product WHERE owner = $userId");
    }
    else if($userType == 'customer'){
        mysqli_query($conn, "DELETE FROM orders WHERE userid = $userId");
    }
    
    $status = mysqli_query($conn, "DELETE FROM user WHERE userid = $userId");
    
    if($status){
        echo json_encode([
            'success' => true,
            'message' => ucfirst($userType) . " '" . $username . "' removed successfully",
            'userType' => $userType
        ]);
    }
    else{
        echo json_encode([
            'success' => false,
            'message' => 'Error removing user'
        ]);
    }
} 
else{
    header("location:home.php");
}