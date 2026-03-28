<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
</head>
<body>

<div class="container">
    <form method="post">
        <h1>Login</h1>
        <input type="email" name="email" placeholder="Enter Your Email" required><br>
        <input type="password" name="password" placeholder="Enter Your Password" required><br>
        <button type="submit">Login</button>
    </form>
<p style="text-align:center;">Don't have account? <a href="signup.php">Sign Up</a></p>
</div>
</body>
</html>
<?php
session_start();
include "signup-login.php";
$conn = mysqli_connect("localhost","root","","loginsystem");
@$email=$_REQUEST['email'];
@$password=$_REQUEST['password'];
$sql="select * from signup where email='$email' and password='$password'";
$obj=mysqli_query($conn,$sql);
$check=mysqli_num_rows($obj);

if($check>0){
    $data = mysqli_fetch_assoc($obj);
    $_SESSION['email'] = $data['email'];
    header("Location: dashboard.php");
    exit();
}
else{
    echo "";
}
?>