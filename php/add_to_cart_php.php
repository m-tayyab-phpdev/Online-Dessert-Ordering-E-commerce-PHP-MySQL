<?php
session_start();
include_once '../Admin/php/connection.php';
if(isset($_POST['add_to_cart'])){
    $userid = mysqli_real_escape_string($con, $_POST['user_id']);
    $productid = mysqli_real_escape_string($con, $_POST['product_id']);
    $buy = mysqli_real_escape_string($con, $_POST['buy_quantity']);
    if(empty($userid)){
        $_SESSION['msg'] = "Please Login Your Account!";
        $_SESSION['color'] = "info";
        header('location:../index.php');
        exit();
    }

    $add_to_cart = mysqli_query($con, "INSERT INTO `cart`(`userid`, `productid`, `orderquantity`) VALUES ('$userid','$productid','$buy')");
    if($add_to_cart){
        $_SESSION['msg'] = "Item Added!";
        $_SESSION['color'] = "success";
    }else{
        $_SESSION['msg'] = "Error While adding into cart!";
        $_SESSION['color'] = "danger";
    }
    header('location:../index.php');
    exit();

}
?>