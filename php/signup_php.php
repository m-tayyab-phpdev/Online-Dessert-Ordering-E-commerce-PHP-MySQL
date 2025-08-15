<?php
session_start();
include_once '../Admin/php/connection.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $username = mysqli_real_escape_string($con, $_POST['name']);
    $useremail = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($con, $_POST['confirm_password']);

    if (empty($username) || empty($useremail) || empty($password) || empty($confirm_password)) {
        $_SESSION['msg'] = "Please fill in all fields!";
        $_SESSION['color'] = "danger";
        header('Location: ../account.php'); 
        exit();
    }

    if (!filter_var($useremail, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['msg'] = "Invalid email format!";
        $_SESSION['color'] = "danger";
        header('Location: ../account.php');
        exit();
    }

    if ($password !== $confirm_password) {
        $_SESSION['msg'] = "Passwords do not match!";
        $_SESSION['color'] = "danger";
        header('Location: ../account.php');
        exit();
    }

 
    $checkEmail = mysqli_query($con, "SELECT * FROM users WHERE useremail = '$useremail'");
    if (mysqli_num_rows($checkEmail) > 0) {
        $_SESSION['msg'] = "Email already registered!";
        $_SESSION['color'] = "danger";
        header('Location: ../account.php');
        exit();
    }


    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $insertUser = mysqli_query($con, "INSERT INTO users (username, useremail, userpassword) VALUES ('$username', '$useremail', '$hashedPassword')");

    if ($insertUser) {
        $_SESSION['msg'] = "Signup successful! Please login.";
        $_SESSION['color'] = "success";
        header('Location: ../account.php');
        exit();
    } else {
        $_SESSION['msg'] = "Error during signup!";
        $_SESSION['color'] = "danger";
        header('Location: ../account.php');
        exit();
    }

} else {
    $_SESSION['msg'] = "Invalid Request!";
    $_SESSION['color'] = "danger";
    header('Location: ../account.php');
    exit();
}
?>
