<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f5f5f5;
}

header {
    background: #fff;
    padding: 15px 40px;
    box-shadow: 0px 2px 10px rgba(0,0,0,0.1);
    display: flex;
    gap: 20px;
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
.container {
    max-width: 800px;
    margin: 40px auto;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 20px;
}

.card {
    background: #fff;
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
    margin: 10px 0 10px 0;
    font-size: 16px;
}
body{
    margin:0;
    font-family: Arial, sans-serif;
    background:#f5f5f5;
}

header{
    background:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:10px 40px;
    box-shadow:0px 2px 10px rgba(0,0,0,0.1);
}

.logo{
    font-size:22px;
    font-weight:bold;
    color:red;
}
.card button {
    padding: 6px 12px;
    border: none;
    background: red;
    color: white;
    border-radius: 5px;
    margin: 5px 3px;
    cursor: pointer;
}

.card button:hover {
    background: darkred;
}
</style>
<header>
    <div class="logo">Friendee❤️</div>
    <nav>
        <a href="dashboard.php">Home</a>
        <a href="request_recieve.php">Friend Requests</a>
        <a href="explorefriend.php">Explore Friend</a>
    </nav>
</header>
<p style="text-align:center;">
<?php
include "db.php";
$email=$_SESSION['email'];
$sql="select * from requests where reciever_email='$email' and status='Pending'";
$obj=mysqli_query($conn,$sql);
if(mysqli_num_rows($obj) == 0){
    die("No Request Recieved");
}
while($row=mysqli_fetch_assoc($obj)){
    $sender_email=$row['sender_email'];
     $sql2="select * from signup where email='$sender_email'";
     $obj2=mysqli_query($conn,$sql2);
     while($row2=mysqli_fetch_assoc($obj2)){
    $pic = $row2['pic'];
    $name = $row2['name'];
    $recieveremail = urlencode($row2['email']);
    echo "<div class='card'>";
    echo "<img src='$pic' alt='$name'>";
    echo "<h3>$name</h3>";
    echo "<a href='approve.php?senderemail=$sender_email'><button>Approve</button></a>";
    echo "<a href='ignore.php?senderemail=$sender_email'><button>Ignore</button></a>";
    echo "</div>";
     }
}
?>
</p>