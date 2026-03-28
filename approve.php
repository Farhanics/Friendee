<?php
include "db.php";
$reciever_email=$_SESSION['email'];
$sender_email=$_REQUEST['senderemail'];
$sql="update requests set status='Approve' where reciever_email='$reciever_email' and sender_email='$sender_email'";
$obj=mysqli_query($conn,$sql);
if($obj){
    header("location:request_recieve.php");
}
?>