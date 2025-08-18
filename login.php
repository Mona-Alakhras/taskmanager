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
<<<<<<< HEAD
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Task Manager - Login</title>
=======
<head>   
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Task Manager - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
>>>>>>> b12633bce7cead9def9dd0a53304df52418b7283
</head>
<!-- login and register page -->
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-purple-50">

    <div class="bg-white shadow-lg rounded-xl p-8 w-full max-w-md">
  
        <h1 class="text-2xl font-bold text-center">Task Manager</h1>
        <p class="text-gray-500 text-center mb-6">Sign in to manage your tasks</p>

        <div class="flex justify-evenly mb-6 bg-gray-200 rounded-lg  p-2 ">
            <button id="loginTab"  class=" w-1/2 px-4 py-2 bg-white rounded-lg border border-gray-200  text-blue-600 font-medium border-b-2">Login</button>
            <button id="registerTab" class="px-4 py-2 text-gray-500 font-medium  hover:text-blue-600 w-1/2  rounded-lg " >Register</button>
        </div>

       <div id="loginForm">
        <form action="#" method="POST" class="space-y-4">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email"
                    class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:outline-none focus:border-blue-500  " />
            </div>
        
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password"
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:outline-none focus:border-blue-500 " />
            </div>
        
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 rounded-lg shadow">
                Sign In
            </button>
        </form>

       </div>
        <div id="registerForm" class="hidden">
            <label for="email" class="block text-sm font-medium text-gray-700 p-2">Full Name</label>
            <input type="text" placeholder="Full Name"
                class="w-full p-2 mb-3 border rounded-lg focus:border-blue-500  focus:outline-none">
            <label for="email" class="block text-sm font-medium text-gray-700 p-2">Email Address</label>

            <input type="email" placeholder="Email"
                class="w-full p-2 mb-3 border rounded-lg focus:border-blue-500  focus:outline-none">
            <label for="password" class="block text-sm font-medium text-gray-700 p-2">Password</label>
            <input type="password" placeholder="Password"
                class="w-full p-2 mb-3 border rounded-lg focus:border-blue-500  focus:outline-none">
            <label for="email" class="block text-sm font-medium text-gray-700 p-2">Role</label>
            <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 
                 text-gray-700 shadow-sm focus:border-blue-500  focus:outline-none">
                <option class="font-bold">Team Member</option>
                <option class="font-bold">Manager</option>
            </select>


            <button class="w-full mt-2 bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600">Create Account</button>
            <p> Already have an account ? <a href="login.php"> Sign in</a></p>
        </div>
    </div>
    <script src="./assets/login.js"></script>

</body>
</html>

