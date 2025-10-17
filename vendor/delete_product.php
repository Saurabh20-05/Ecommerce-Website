<?php
session_start();

if(!isset($_SESSION['login_status']) || $_SESSION['login_status'] == false)
{
    header("location:../shared/login.html");
    exit();
}

include_once "../shared/connection.php";

if(!isset($_GET['id']))
{
    header("location:view.php");
    exit();
}

$pid = (int)$_GET['id'];
$userid = (int)$_SESSION['userid'];

$query = "SELECT * FROM product WHERE pid = $pid AND owner = $userid";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0)
{
    header("location:view.php");
    exit();
}

$product = mysqli_fetch_assoc($result);

$delete_query = "DELETE FROM product WHERE pid = $pid AND owner = $userid";
if(mysqli_query($conn, $delete_query))
{
    if(file_exists($product['impath']))
    {
        unlink($product['impath']);
    }
    header("location:view.php?delete=success");
}
else
{
    header("location:view.php?delete=error");
}
exit();
?> 