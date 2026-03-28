<?php
include "db.php";
$reciever_email=$_SESSION['email'];
$sender_email=$_REQUEST['senderemail'];
$sql="delete from requests where sender_email='$sender_email' and reciever_email='$reciever_email'";
$obj=mysqli_query($conn,$sql);
if($obj){
    header("location:request_recieve.php");
}
?>