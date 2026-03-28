<?php
include "db.php";
$reciever_email=$_REQUEST['reciever_email'];
$sender_email=$_SESSION['email'];
$sql="insert into requests (sender_email,reciever_email) values ('$sender_email','$reciever_email')";
$obj=mysqli_query($conn,$sql);
if($obj){
    header("location:explorefriend.php");
}
?>