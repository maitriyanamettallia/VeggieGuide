<?php
session_start();
$conn = new mysqli("localhost", "root", "", "veggieguide");

if(isset($_SESSION['admin_logged_in'])) {
    header("Location: admin.php");
    exit;
}

$error = "";

if(isset($_POST['login'])) {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    
    // Mengubah input password menjadi MD5
    $password_hashed = md5($password);

    $sql = "SELECT * FROM admins WHERE username='$username' AND password='$password_hashed'";
    $result = $conn->query($sql);

    if($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_name'] = $row['nama_lengkap']; 
        $_SESSION['admin_username'] = $row['username']; 
        
        header("Location: admin.php");
        exit;
    } else {
        $error = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Login - VeggieGuide</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css?family=Muli:700|Nunito');
        body { background: #f4fcf9; font-family: 'Nunito', sans-serif; }
        .login-navbar { background: #fff; padding: 15px 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; }
        .login-wrapper { display: flex; align-items: center; justify-content: center; min-height: 90vh; }
        .login-box { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); width: 100%; max-width: 400px; text-align: center; }
        .form-control { border-radius: 50px; margin-bottom: 15px; height: 45px; }
        .btn-login { background: #29ca8e; color: white; width: 100%; border-radius: 50px; height: 45px; border: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="login-navbar">
        <a href="index.html" style="color:#29ca8e; font-size:24px; font-weight:bold; text-decoration:none;"><i class="fa fa-leaf"></i> VeggieGuide</a>
        <a href="index.html" class="btn btn-default btn-sm" style="border-radius:50px;">Back</a>
    </div>
    <div class="login-wrapper">
        <div class="login-box">
            <h2 style="color:#29ca8e; font-family:'Muli';">Admin Login</h2>
            <?php if($error): ?>
                <div class='alert alert-danger'><?= $error ?></div>
            <?php endif; ?>
            <form method="POST">
                <input type="text" name="username" class="form-control" placeholder="Username" required>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
                <button type="submit" name="login" class="btn btn-login">LOGIN</button>
            </form>
        </div>
    </div>
</body>
</html>