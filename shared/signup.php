<?php
include_once "connection.php";

$status = mysqli_query($conn, "insert into user(username, password, usertype) values('$_POST[username]','$_POST[password]','$_POST[usertype]')");

if($status){
    echo "<script>
        window.location.href = 'login.html?success=true';
    </script>";
}
else{
    echo "<script>
        alert('Error in signup. Please try again.');
        window.history.back();
    </script>";
}
?>