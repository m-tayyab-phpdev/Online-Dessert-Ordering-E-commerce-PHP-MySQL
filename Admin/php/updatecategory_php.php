<?php
session_start();
include_once 'connection.php';

if (isset($_POST['update-category'])) {
    $catname = mysqli_real_escape_string($con, $_POST['catname']);
    $catid = mysqli_real_escape_string($con, $_POST['catid']);
    if (!empty($catname)) {
        $insert = mysqli_query($con, "UPDATE `categories` SET `catname` = '$catname' WHERE `catid` = '$catid'");
        if ($insert) {
            $_SESSION['msg'] = "Category Updated successfully!";
            $_SESSION['color'] = "success";
        } else {
            $_SESSION['msg'] = "Failed to update category!";
            $_SESSION['color'] = "danger";
        }
    } else {
        $_SESSION['msg'] = "Category name is required!";
        $_SESSION['color'] = "warning";
    }
    header("Location: ../addcategory.php");
    exit();
}
?>