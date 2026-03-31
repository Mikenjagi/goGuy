<?php
session_start();

$conn = mysqli_connect("localhost","root","KDP@588g","myfundi_db");

if(!$conn){
    die("Database connection failed");
}

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if($role == "provider"){
        $query = mysqli_query($conn,"SELECT * FROM providers WHERE email='$email'");
    }else{
        $query = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    }

    if(mysqli_num_rows($query) == 1){

        $user = mysqli_fetch_assoc($query);

        if(password_verify($password,$user['password'])){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $role;
            $_SESSION['email'] = $user['email'];

            if($role == "user"){
                header("Location: userdashboard.php");
            }else{
                header("Location: providerdashboard.php");
            }
            exit();

        }else{
            echo "<script>alert('Wrong password');</script>";
        }

    }else{
        echo "<script>alert('Account not found');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MyFundi Login</title>

<style>
*{
  box-sizing:border-box;
  font-family:Roboto Condensed;
}

body{
  background:url('https://hilartech.com/wp-content/uploads/2024/07/Electrician-and-Plumber-1-1280x720.png') no-repeat center center/cover;
  display:flex;
  justify-content:center;
  align-items:center;
  height:100vh;
}

.login-box{
  background:rgba(236,226,226,0.3);
  backdrop-filter:blur(10px);
  padding:40px;
  border-radius:10px;
  width:100%;
  max-width:500px;
}

input,select{
  width:100%;
  padding:10px;
  margin-bottom:20px;
  border-radius:5px;
  border:1px solid #aaa;
}

button{
  width:100%;
  padding:12px;
  background:#2E7D32;
  color:white;
  border:none;
  border-radius:5px;
}

button:hover{
  background:#256027;
}
</style>
</head>

<body>

<div class="login-box">
<h2 style="text-align:center;color:#2E7D32;">Login to goGuy</h2>

<form method="POST">

<select name="role" required>
<option value="">Select login type</option>
<option value="user">Client Login</option>
<option value="provider">Provider Login</option>
</select>

<input type="email" name="email" placeholder="Enter your registered email" required>

<input type="password" name="password" placeholder="Enter your password" required>

<button type="submit" name="login">Login</button>

</form>

<div style="text-align:center;margin-top:15px;">
<a href="signup.php">Create Account</a>
</div>

</div>

</body>
</html>