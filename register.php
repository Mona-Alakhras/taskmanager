<?php
include "config.php";
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Task Manager - Register</title>
    </head>
    <body>
        <div>
            <h1>Task Manager</h1>
            <p>Create your account</p>
            <form method="POST" action="register.php">
                <div>
                    <label>Full Name</label>
                    <input type="text" name="fullname" placeholder="Enter your full name" required><br><br>
                </div>
                
                <div>
                    <label>Role</label>
                    <select name="role" required>
                         <option value="manager">Manager</option>
                         <option value="member">Member</option>
                    </select><br><br>
                </div>

                <div>
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Enter your email" required><br><br>
                </div>

                <div>
                     <label>Password</label>
                     <input type="password" name="password" placeholder="Enter your password" required><br><br>
                </div>

                <div>
                    <button type="submit" name="Create account">Create Account</button>
                </div>
                <p>
                    Already have an account ? <a href="login.php"> Sign in</a>
                </p>
            </form>
        </div>
    </body>
</html>