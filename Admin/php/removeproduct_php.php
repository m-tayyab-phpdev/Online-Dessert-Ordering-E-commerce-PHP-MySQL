<?php
session_start();
include_once 'connection.php';

if (isset($_GET['id'])) {
    $productid = mysqli_real_escape_string($con, $_GET['id']);
    if (!empty($productid)) {
        $insert = mysqli_query($con, "DELETE FROM `products` WHERE `productid` = '$productid'");
        if ($insert) {
            $_SESSION['msg'] = "Product Removed successfully!";
            $_SESSION['color'] = "success";
        } else {
            $_SESSION['msg'] = "Failed to remove Product!";
            $_SESSION['color'] = "danger";
        }
    } else {
        $_SESSION['msg'] = "Internal Server error";
        $_SESSION['color'] = "warning";
    }
    header("Location: ../addproduct.php");
    exit();
}
?>