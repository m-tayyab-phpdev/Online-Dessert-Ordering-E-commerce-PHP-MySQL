<?php
session_start();
include_once 'connection.php';

if (isset($_GET['id'])) {
    $catid = mysqli_real_escape_string($con, $_GET['id']);
    if (!empty($catid)) {
        $insert = mysqli_query($con, "DELETE FROM `categories` WHERE `catid` = '$catid'");
        if ($insert) {
            $_SESSION['msg'] = "Category Removed successfully!";
            $_SESSION['color'] = "success";
        } else {
            $_SESSION['msg'] = "Failed to remove category!";
            $_SESSION['color'] = "danger";
        }
    } else {
        $_SESSION['msg'] = "Internal Server error";
        $_SESSION['color'] = "warning";
    }
    header("Location: ../addcategory.php");
    exit();
}
?>