<?php
session_start();
include "config.php";
$email = '';
$password = '';
if(isset($_POST['email'],$_POST['password'])){
    $email = $_POST['email'];
    $password = $_POST['password'];
}

if($email != '' && $password != ''){
    $sql = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $res = mysqli_query($conn, $sql);
    if(mysqli_num_rows($res) > 0){
        session_start();
        $_SESSION['email'] = $email;
        header("location: dashboard.php");
    } else {
        echo "<script>alert('Invalid email or password');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Task Manager - Login</title>
</head>
<body>
    <div class="login-form">
        <h1>Task Manager</h1>
        <p>sign in to manage your tasks</p>
        <form method="post">
            <label for="username">Email Address</label>
            <input type="text" id="email" name="email" placeholder="Enter your email" required><br><br>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required><br><br>
            <button type="submit">Login</button>
            <button type="button" onclick="window.location.href='register.php'">Register</button>
         </form>
    </div>
</body>
</html>