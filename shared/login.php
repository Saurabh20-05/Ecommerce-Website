<?php

session_start();
$_SESSION['login_status']=false;

include_once "connection.php";

if($_POST['username'] === 'admin' && $_POST['password'] === 'admin123') {
    $sql_result = mysqli_query($conn, "select * from user where usertype='admin' limit 1");
    $dbrow = mysqli_fetch_assoc($sql_result);
    
    if($dbrow) {
        $_SESSION['login_status'] = true;
        $_SESSION['userid'] = $dbrow['userid'];
        $_SESSION['usertype'] = 'admin';
        $_SESSION['username'] = 'admin';
        header("location:../admin/home.php");
        exit();
    }
}

$sql_result = mysqli_query($conn, "select * from user where username='$_POST[username]' and password='$_POST[password]'");

if(mysqli_num_rows($sql_result) > 0){
    $dbrow = mysqli_fetch_assoc($sql_result);
    $_SESSION['login_status'] = true;
    $_SESSION['userid'] = $dbrow['userid'];
    $_SESSION['usertype'] = $dbrow['usertype'];
    $_SESSION['username'] = $dbrow['username'];

    if($dbrow["usertype"] == "vendor"){
        header("location:../vendor/home.php");
    }
    else if($dbrow["usertype"] == "customer"){
        header("location:../customer/home.php");
    }
}
else{
    header("location:login_failed.html");
}

?>