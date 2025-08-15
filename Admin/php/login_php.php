<?php
session_start();
if(isset($_POST['btn-log'])){
    include_once 'connection.php';
    $var_email = mysqli_real_escape_string($con, $_POST['email']);
    $var_pass = mysqli_real_escape_string($con, $_POST['pass']);
    if($var_email === "" || $var_pass === ""){
        $_SESSION['msg'] = "Filled the required fields";
        $_SESSION['color'] = "danger";
        header('location:../index.php');
        exit();
    }else{
        $sql = mysqli_query($con, "SELECT * FROM `users` WHERE `useremail` = '".$var_email."'");
        if($sql && mysqli_num_rows($sql) == "1"){
            $row = mysqli_fetch_assoc($sql);
            $hash = $row['userpassword'];
            if(password_verify($var_pass, $hash)){
                    $_SESSION['NAME'] = $row['username'];
                    $_SESSION['ID'] = $row['userid']; 
                    header('location:../dashboard.php');
                    exit();   
            }else{
                $_SESSION['msg'] = "Invalid email or password";
                $_SESSION['color'] = "warning";
                header('location:../index.php');
                exit();
            }
        }else{
            $_SESSION['msg'] = "Invalid email or password";
            $_SESSION['color'] = "warning";
            header('location:../index.php');
            exit();
        }
    }
}
?>