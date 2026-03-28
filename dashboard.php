<?php
session_start();

if (!isset($_SESSION['email']) || $_SESSION['email'] == "") {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "loginsystem");

$email = $_SESSION['email'];

$sql = "SELECT * FROM signup WHERE email='$email'";
$obj = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($obj);

$name = $data['name'];
$pic = $data['pic'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>

<style>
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


.main{
    display:flex;
    gap:30px;
    padding:30px;
}

.left-side{
    width:300px;
}

.container{
    background:white;
    padding:20px;
    border-radius:10px;
    text-align:center;
    box-shadow:0px 0px 15px rgba(0,0,0,0.2);
}

.container img{
    width:120px;
    height:120px;
    border-radius:50%;
    border:3px solid red;
    object-fit:cover;
}

.links{
    margin-top:15px;
    display:flex;
    flex-direction:column;
    gap:10px;
}

.links a{
    text-decoration:none;
    padding:10px;
    background:red;
    color:white;
    border-radius:5px;
    text-align:center;
}

.links a:hover{
    background:darkred;
}

.right-side{
    flex:1;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0px 0px 15px rgba(0,0,0,0.2);
}
.whatsapp-btn{
    background:green;
}

.whatsapp-btn:hover{
    background:darkgreen;
}

.remove-btn{
    background:red;
}

.remove-btn:hover{
    background:darkred;
}
.friend-card {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px;
    border-radius: 10px;
    background: #fff;
    box-shadow: 0 3px 8px rgba(0,0,0,0.08);
}

.friend-card img {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #ff4b5c;
}

.friend-card h3 {
    margin: 0;
    font-size: 16px;
    font-weight: 500;
}

.friend-card button {
    padding: 6px 12px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

.whatsapp-btn { background: #25D366; color: white; }
.remove-btn { background: #ff4b5c; color: white; }
.whatsapp-btn:hover { background: #1da851; }
.remove-btn:hover { background: #e04352; }
</style>
</head>

<body>

<header>
    <div class="logo">Friendee❤️</div>
    <nav>
        <a href="dashboard.php">Home</a>
        <a href="request_recieve.php">Friend Requests</a>
        <a href="explorefriend.php">Explore Friend</a>
    </nav>
</header>

<div class="main">

    <div class="left-side">
        <div class="container">
            <img src="<?php echo $pic; ?>">
            <h2><?php echo $name; ?></h2>
            <p><?php echo $email; ?></p>        
            <div class="links">
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>

    <div class="right-side">
        <h2>My Friends</h2>

<?php
$sql2 = "SELECT * FROM requests 
         WHERE (sender_email='$email' OR reciever_email='$email')
         AND status='Approve'";

$obj2 = mysqli_query($conn, $sql2);

$friend_found = false;

while($row = mysqli_fetch_assoc($obj2)){
    
    $friend_found = true;

    if($row['sender_email'] == $email){
        $friend_email = $row['reciever_email'];
    } else {
        $friend_email = $row['sender_email'];
    }

    $sql3 = "SELECT * FROM signup WHERE email='$friend_email'";
    $obj3 = mysqli_query($conn, $sql3);
    $friend = mysqli_fetch_assoc($obj3);

    echo "<div class='friend-card'>";
    echo "<img src='".$friend['pic']."'>";
    echo "<h3>".$friend['name']."</h3>";
    echo "<a href='https://wa.me/".$friend['phonenumber']."' target='_blank'><button class='whatsapp-btn'>WhatsApp</button></a> ";
echo "<a href='remove_friend.php?friend_email=".$friend_email."'><button class='remove-btn'>Remove Friend</button></a>";
    echo "</div>";
}

if(!$friend_found){
    echo "<div style='text-align:center; margin-top:50px;'>";
    echo "<h3>No friends found</h3>";
    echo "<a href='explorefriend.php'><button style='padding:10px 20px; background:red; color:white; border:none; border-radius:5px;'>Add New Friends</button></a>";
    echo "</div>";
}
?>
    </div>

</div>

</body>
</html>