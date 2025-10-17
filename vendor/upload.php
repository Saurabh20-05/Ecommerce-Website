<?php

session_start();

if(!isset($_SESSION['login_status']) || $_SESSION['login_status'] == false){
    header("location:../shared/login.html");
    exit();
}

if(!isset($_FILES['pdt_img']) || !isset($_POST['name']) || !isset($_POST['price']) || !isset($_POST['details'])){
    header("location:home.php");
    exit();
}

$source_path = $_FILES['pdt_img']['tmp_name'];
$target = "../shared/images/".$_FILES['pdt_img']['name'];

move_uploaded_file($source_path, $target);

include_once "../shared/connection.php";

$name = mysqli_real_escape_string($conn, $_POST['name']);
$price = (float)$_POST['price'];
$details = mysqli_real_escape_string($conn, $_POST['details']);
$userid = (int)$_SESSION['userid'];

$query = "insert into product(name, price, detail, impath, owner) values('$name', $price, '$details', '$target', $userid)";

$status = mysqli_query($conn, $query);

if($status)
{
    header("location:home.php?upload=success");
}
else
{
    header("location:home.php?upload=error");
}

?>