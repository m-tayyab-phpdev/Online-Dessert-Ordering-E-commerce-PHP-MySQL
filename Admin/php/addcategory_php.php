<?php
session_start();
include_once 'connection.php';

if (isset($_POST['btn-add-category'])) {
    $catname = mysqli_real_escape_string($con, $_POST['catname']);
    if (!empty($catname)) {
        $insert = mysqli_query($con, "INSERT INTO categories (catname) VALUES ('$catname')");
        if ($insert) {
            $_SESSION['msg'] = "Category added successfully!";
            $_SESSION['color'] = "success";
        } else {
            $_SESSION['msg'] = "Failed to add category!";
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