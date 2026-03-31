<?php
$conn = mysqli_connect("localhost", "root", "KDP@588g", "myfundi_db");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (isset($_POST['signup'])) {

    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $role = $_POST['role'];
    $service = mysqli_real_escape_string($conn, $_POST['service']);

    // Check if email already exists
    $checkUsers = mysqli_query($conn,"SELECT email FROM users WHERE email='$email'");
    $checkProviders = mysqli_query($conn,"SELECT email FROM providers WHERE email='$email'");

    if(mysqli_num_rows($checkUsers) > 0 || mysqli_num_rows($checkProviders) > 0){

        echo "<script>
        alert('Email already exists!');
        </script>";

        exit();
    }

    // Insert into correct table
    if($role == "provider"){

        $sql = "INSERT INTO providers
        (name,email,password,phone,location,service)
        VALUES
        ('$fullname','$email','$password','$phone','$location','$service')";

    }else{

        $sql = "INSERT INTO users
        (name,email,password,phone,location)
        VALUES
        ('$fullname','$email','$password','$phone','$location')";
    }

    if(mysqli_query($conn,$sql)){
        echo "<script>
        alert('Signup successful! Please login.');
        window.location='login.php';
        </script>";
    }
    else{
        echo "<script>alert('Signup failed');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Signup</title>

<style>
* { margin: 0; padding: 0; box-sizing: border-box; }

body {
  font-family: 'Segoe UI', Roboto, Arial, sans-serif;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}

#bg-video {
  position: fixed;
  top: 0;
  left: 0;
  min-width: 100vw;
  min-height: 100vh;
  z-index: -1;
  object-fit: cover;
}

.signup-box {
  background: rgba(236, 226, 226, 0.3);
  backdrop-filter: blur(10px);
  padding: 40px;
  border-radius: 10px;
  max-width: 400px;
  width: 100%;
  color: #fff;
}

.signup-box h2 {
  text-align: center;
  margin-bottom: 20px;
}

input, select {
  width: 100%;
  padding: 12px;
  margin-bottom: 15px;
  border-radius: 5px;
  border: none;
}

button {
  width: 100%;
  padding: 12px;
  background-color: #2E7D32;
  color: white;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

button:hover {
  background-color: #1e5a24;
}
</style>
</head>
<body>

<video autoplay muted loop id="bg-video">
  <source src="https://assets.mixkit.co/videos/41375/41375-720.mp4" type="video/mp4">
</video>

<div class="signup-box">
  <h2>Create Account</h2>

  <form method="POST">

<input type="text" name="fullname" placeholder="Enter your full name" required>

<input type="email" name="email" placeholder="Enter your email address" required>

<input type="password" name="password" placeholder="Create a strong password" required>

<input type="text" name="phone" placeholder="Enter phone number (e.g 0712345678)" required>

<input type="text" name="location" placeholder="Enter your location" required>

<select name="role" required>
<option value="">-- Select Role --</option>
<option value="user">User</option>
<option value="provider">Service Provider</option>
</select>

<input type="text" name="service" placeholder="Service (if provider)">

<<button type="submit" name="signup" value="1">Sign Up</button>

</form>
</div>

</body>
</html>