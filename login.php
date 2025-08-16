<?php
include "config.php";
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