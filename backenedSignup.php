<?php
session_start();
if(isset($_POST['name'])){ 
    $conn = mysqli_connect("localhost","root","","loginsystem");
    $name =$_POST['name'];
    $email =$_POST['email'];
    $number =$_POST['number'];
    $checkemail="select * from signup where email='$email'";
    $objcheck=mysqli_query($conn,$checkemail);
    if(mysqli_num_rows($objcheck)){
        die("User Already Exist");
    }
    $password =$_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $picname = $_FILES['picture']['name'];
    $from = $_FILES['picture']['tmp_name'];
    $to = "pics/";
    $pic = $to . $picname;
    if($password === $confirm_password){
    $sql = "INSERT INTO signup(name,email,password,pic,phonenumber) VALUES('$name','$email','$password','$pic','$number')";
    $obj = mysqli_query($conn, $sql);
    
    if($obj){
        move_uploaded_file($from, $pic);
        echo "Sign-up Successfully";
    }
    } else {
        echo "Password mismatch😵‍💫!";
    }
}
?>