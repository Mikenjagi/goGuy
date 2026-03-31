<?php
session_start();

/* TEMPORARILY DISABLED LOGIN CHECK
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
*/

$conn = mysqli_connect("localhost","root","KDP@588g","myfundi_db");

if(!$conn){
    die("Database connection failed");
}

$providers = mysqli_query($conn,"SELECT * FROM providers");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MyFundi User Dashboard</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>

body{
margin:0;
font-family:Segoe UI;
background:#f0fdf4;
display:flex;
}

.sidebar{
width:250px;
height:100vh;
background:#15803d;
color:white;
padding:20px;
}

.sidebar a{
display:block;
color:#bbf7d0;
text-decoration:none;
padding:12px;
border-radius:8px;
margin-bottom:10px;
}

.sidebar a:hover{
background:#166534;
}

.main{
flex:1;
padding:30px;
}

.search-bars{
margin-bottom:20px;
}

.search-bars input{
padding:10px;
width:220px;
margin-right:10px;
}

/* PROVIDER CARDS */

.provider-container{
display:grid;
grid-template-columns:repeat(auto-fill,minmax(250px,1fr));
gap:20px;
}

.provider-card{
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 3px 10px rgba(0,0,0,0.1);
text-align:center;
}

.provider-card h3{
margin:10px 0;
color:#15803d;
}

.provider-card p{
margin:5px 0;
}

.view-btn{
display:inline-block;
margin-top:10px;
padding:8px 15px;
background:#22c55e;
color:white;
text-decoration:none;
border-radius:6px;
}

.view-btn:hover{
background:#15803d;
}

</style>
</head>

<body>

<div class="sidebar">
<h2>MyFundi</h2>

<a href="#"><i class="fas fa-home"></i> Dashboard</a>
<a href="#"><i class="fas fa-comments"></i> Messages</a>
<a href="logout.php" style="color:red;"><i class="fas fa-sign-out-alt"></i> Logout</a>

</div>

<div class="main">

<h1>Available Providers</h1>

<div class="search-bars">
<input type="text" placeholder="Search service">
<input type="text" placeholder="Search location">
<button>Search</button>
</div>

<div class="provider-container">

<?php while($row=mysqli_fetch_assoc($providers)){ ?>

<div class="provider-card">

<h3><?php echo $row['service']; ?></h3>

<p><strong>Location:</strong> <?php echo $row['location']; ?></p>

<p><strong>Phone:</strong> <?php echo $row['phone']; ?></p>

<a class="view-btn" href="provider-profile.php?id=<?php echo $row['id']; ?>">
View Profile
</a>

</div>

<?php } ?>

</div>

</div>

</body>
</html>