<?php
session_start();

$conn = mysqli_connect("localhost","root","KDP@588g","myfundi_db");

if(!$conn){
    die("Database connection failed");
}

if(isset($_POST['upload'])){

$provider_id = $_SESSION['user_id'];

$image = $_FILES['job_image']['name'];
$tmp = $_FILES['job_image']['tmp_name'];

$path = "uploads/".$image;

move_uploaded_file($tmp,$path);

mysqli_query($conn,"INSERT INTO provider_jobs (provider_id,job_image)
VALUES ('$provider_id','$path')");

echo "<script>alert('Job uploaded successfully');</script>";

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Job</title>

<style>

body{
font-family:Segoe UI;
background:#f0fdf4;
padding:40px;
}

.box{
background:white;
padding:30px;
max-width:400px;
margin:auto;
border-radius:10px;
}

input{
margin-bottom:15px;
}

button{
padding:10px 20px;
background:#22c55e;
color:white;
border:none;
border-radius:5px;
}

</style>

</head>

<body>

<div class="box">

<h2>Upload Work Sample</h2>

<form method="POST" enctype="multipart/form-data">

<input type="file" name="job_image" required>

<br>

<button type="submit" name="upload">Upload</button>

</form>

</div>

</body>
</html>