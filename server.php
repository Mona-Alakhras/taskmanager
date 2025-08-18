<?php
session_start();
include 'config.php';

$full_name = '';
$email_address ='';
$password = '';
$role = '';
$errors = array();
$login_errors = array();


if(isset($_POST['register'])){
    $full_name = mysqli_real_escape_string($conn , $_POST['full-name']);
    $email_address = mysqli_real_escape_string($conn , $_POST['email']);
    $password = mysqli_real_escape_string($conn , $_POST['password']);
    $role = mysqli_real_escape_string($conn , $_POST['role']);

    if(empty($full_name)){array_push($errors , "full name is required");}
    if(empty($email_address)){array_push($errors , "email address is required");}
    if(empty($password)){array_push($errors , "password is required");}
    if(empty($role)){array_push($errors , "role is required");}

    #check if the email already exists
    $check_email = "SELECT * FROM users WHERE email='$email_address' LIMIT 1";
    $res_email = mysqli_query($conn, $check_email);
    if(mysqli_num_rows($res_email) > 0){
        array_push($errors, "Email already exists");
    }

    if(count($errors) == 0){
        $password = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO users (name, email, password, role, created_at) 
          VALUES ('$full_name', '$email_address', '$password', '$role', NOW())";
          if(mysqli_query($conn, $query)){
            $_SESSION['name'] = $full_name;
            $_SESSION['role'] = $role;
            $_SESSION['success'] = "Register Successful";
            if($role == 'member'){
                header('location: member/dashboard.php');
                exit();
                } elseif($role == 'manager') {
                    header('location: manager/dashboard.php');
                    exit();
                }
            }else {
                array_push($errors, "Database error: " . mysqli_error($conn));
            }
    }
    
}

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    if(empty($email)){array_push($login_errors, "Email is required");}
    if(empty($password)){array_push($login_errors, "Password is required");}

    if(count($login_errors) == 0){
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $res = mysqli_query($conn, $sql);

    if(!$res){
    die("Query Error: " . mysqli_error($conn));
    }

    if(mysqli_num_rows($res) > 0){
        $user = mysqli_fetch_assoc($res);
        if(password_verify($password, $user['password'])){
            $_SESSION['email'] = $email;
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            if($user['role'] == 'member'){
            header("location: member/dashboard.php");
        } elseif($user['role'] == 'manager') {
            header("location: manager/dashboard.php");
        } else {
            header("location: login.php");
        }
        exit();
    } else {   
            array_push($login_errors, "Invalid password");
        }
    }else {
        array_push($login_errors, "Invalid email");
    }
    }  
}

?>