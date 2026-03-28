<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Explore Friends</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f5f5f5;
}

header{
    background:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:10px 40px;
    box-shadow:0px 2px 10px rgba(0,0,0,0.1);
}

header a {
    text-decoration: none;
    color: #333;
    font-weight: bold;
    padding: 8px 15px;
    border-radius: 5px;
}

header a:hover {
    background: red;
    color: white;
}

.logo{
    font-size:22px;
    font-weight:bold;
    color:red;
}
.container {
    max-width: 900px;
    margin: 40px auto;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 20px;
}

.card {
    background: white;
    padding: 15px;
    text-align: center;
    border-radius: 10px;
    box-shadow: 0px 0px 10px rgba(0,0,0,0.15);
}

.card img {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid red;
}

.card h3 {
    margin: 10px 0;
}

.card button {
    padding: 8px 14px;
    border: none;
    background: red;
    color: white;
    border-radius: 5px;
    cursor: pointer;
}

.card button:hover {
    background: darkred;
}
</style>
</head>
<header>
    <div class="logo">Friendee❤️</div>
    <nav>
        <a href="dashboard.php">Home</a>
        <a href="request_recieve.php">Friend Requests</a>
        <a href="explorefriend.php">Explore Friend</a>
    </nav>
</header>
<body>
<div class="container">
<?php
include "db.php";
$email = $_SESSION["email"];

$sql = "SELECT * FROM signup WHERE email != '$email'";
$obj = mysqli_query($conn, $sql);

$found = false;

while($row = mysqli_fetch_assoc($obj)){
    $pic = $row['pic'];
    $name = $row['name'];
    $recieveremail = $row['email'];

    $check = "SELECT * FROM requests 
              WHERE ((sender_email='$email' AND reciever_email='$recieveremail')
              OR (sender_email='$recieveremail' AND reciever_email='$email'))";

    $check_obj = mysqli_query($conn, $check);

    if(mysqli_num_rows($check_obj) > 0){
        continue;
    }

    $found = true;

    echo "<div class='card'>";
    echo "<img src='$pic' alt='$name'>";
    echo "<h3>$name</h3>";
    echo "<a href='connect.php?reciever_email=$recieveremail'><button>Connect</button></a>";
    echo "</div>";
}

if(!$found){
    echo "<p style='text-align:center; font-size:18px; color:#555;'>No user found</p>";
}
?>
</div>

</body>
</html>