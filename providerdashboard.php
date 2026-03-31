<?php
session_start();

/* DATABASE CONNECTION */
$conn = mysqli_connect("localhost", "root", "KDP@588g", "myfundi_db");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

/* PROTECT PAGE */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "provider") {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* HANDLE PROFILE UPDATE */
if (isset($_POST['update_profile'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $service = mysqli_real_escape_string($conn, $_POST['service']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $update = "UPDATE providers SET
                name='$name',
                email='$email',
                service='$service',
                location='$location',
                phone='$phone',
                description='$description'
                WHERE id='$user_id'";

    mysqli_query($conn, $update);
    header("Location: provider_dashboard.php");
    exit();
}

/* HANDLE DELETE ACCOUNT */
if (isset($_POST['delete_account'])) {
    mysqli_query($conn, "DELETE FROM providers WHERE id='$user_id'");
    session_destroy();
    header("Location: login.php");
    exit();
}

/* FETCH PROVIDER DATA */
$result = mysqli_query($conn, "SELECT * FROM providers WHERE id='$user_id'");
$provider = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Provider Dashboard - goGuy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <a href="upload-job.php">Upload Work Sample</a>
    <h3>Upload Profile Picture</h3>

<form action="upload_profile.php" method="POST" enctype="multipart/form-data">

<input type="file" name="profile_pic" required>

<br><br>

<button type="submit" name="upload">Upload Picture</button>

</form>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        .sidebar {
            width: 230px;
            height: 100vh;
            background: #1e7e34;
            position: fixed;
            color: white;
            padding-top: 20px;
        }

        .sidebar h2 {
            text-align: center;
        }

        .sidebar a {
            display: block;
            padding: 15px;
            color: white;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #145c25;
        }

        .content {
            margin-left: 250px;
            padding: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            max-width: 650px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        .btn-save {
            background: #1e7e34;
            color: white;
        }

        .btn-save:hover {
            background: #145c25;
        }

        .btn-delete {
            background: red;
            color: white;
            margin-top: 10px;
        }

        .topbar {
            text-align: right;
            margin-bottom: 20px;
        }

        .topbar a {
            color: red;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>MyFundi</h2>
    <a href="#"><i class="fas fa-home"></i> Dashboard</a>
    <a href="#"><i class="fas fa-user"></i> Profile</a>
    <a href="login.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="content">

    <div class="topbar">
        Logged in as: <strong><?php echo $provider['email']; ?></strong>
    </div>

    <div class="card">
        <h3>Edit Profile</h3>

        <form method="POST">

            <label>Full Name</label>
            <input type="text" name="name" value="<?php echo $provider['name']; ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?php echo $provider['email']; ?>" required>

            <label>Service</label>
            <input type="text" name="service" value="<?php echo $provider['service']; ?>" required>

            <label>Location</label>
            <input type="text" name="location" value="<?php echo $provider['location']; ?>" required>

            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo $provider['phone']; ?>">

            <label>Description</label>
            <textarea name="description"><?php echo $provider['description']; ?></textarea>

            <button type="submit" name="update_profile" class="btn-save">
                <i class="fas fa-save"></i> Save Changes
            </button>

        </form>

        <form method="POST">
            <button type="submit" name="delete_account" class="btn-delete">
                <i class="fas fa-trash"></i> Delete Account
            </button>
        </form>

    </div>

</div>

</body>
</html>