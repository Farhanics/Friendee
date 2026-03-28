<?php
session_start();
include "db.php";

$email = $_SESSION['email'];
$friend_email = $_GET['friend_email'];

$sql = "DELETE FROM requests 
        WHERE ((sender_email='$email' AND reciever_email='$friend_email')
        OR (sender_email='$friend_email' AND reciever_email='$email'))
        AND status='Approve'";

mysqli_query($conn, $sql);

header("Location: dashboard.php");
exit();
?>