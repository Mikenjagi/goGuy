<?php

$conn = mysqli_connect("localhost","root","KDP@588g","myfundi_db");

if(!$conn){
    die("Database connection failed");
}

if(!isset($_GET['id'])){
    echo "Provider not found";
    exit();
}

$id = $_GET['id'];

$query = mysqli_query($conn,"SELECT * FROM providers WHERE id='$id'");
$provider = mysqli_fetch_assoc($query);

?>
<!DOCTYPE html>
<html>
<head>
<title>Provider Profile</title>

<style>

body{
font-family:Segoe UI;
background:#f0fdf4;
margin:0;
padding:40px;
}

.profile-box{
background:white;
padding:30px;
max-width:700px;
margin:auto;
border-radius:10px;
box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

.profile-box h2{
color:#15803d;
}

.profile-box p{
font-size:18px;
}

.profile-img{
width:120px;
height:120px;
border-radius:50%;
background:#ddd;
margin-bottom:20px;
}

.message-btn{
display:inline-block;
padding:10px 20px;
background:#22c55e;
color:white;
text-decoration:none;
border-radius:6px;
margin-top:10px;
}

</style>
</head>

<body>

<div class="profile-box">

<div class="profile-img"></div>

<h2><?php echo $provider['name']; ?></h2>

<p><strong>Service:</strong> <?php echo $provider['service']; ?></p>

<p><strong>Location:</strong> <?php echo $provider['location']; ?></p>

<p><strong>Phone:</strong> <?php echo $provider['phone']; ?></p>

<p><strong>Description:</strong> <?php echo $provider['description']; ?></p>

<a class="message-btn" href="#">Message Provider</a>
<a href="upload-job.php">Upload Work Sample</a>

</div>

</body>
</html>