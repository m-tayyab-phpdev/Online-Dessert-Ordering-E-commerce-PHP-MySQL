<?php
include_once 'connection.php';

if (isset($_POST['btn-add-dessert'])) {
    $productname = mysqli_real_escape_string($con, $_POST['dessert_name']);
    $productprice = mysqli_real_escape_string($con, $_POST['dessert_price']);
    $productquantity = mysqli_real_escape_string($con, $_POST['dessert_quantity']);
    $productcategory = mysqli_real_escape_string($con, $_POST['dessert_category']);
    $dessertDescription = mysqli_real_escape_string($con, $_POST['dessert_description']);
    $productsku = 'DPK-' . mt_rand(100000, 999999);
    $imageName = $_FILES['dessert_image']['name'];
    $imageTmp = $_FILES['dessert_image']['tmp_name'];
    $targetDir = "uploads/";
    $uniqueName = uniqid() . basename($imageName);
    $targetFile = $targetDir . $uniqueName;

    if (move_uploaded_file($imageTmp, $targetFile)) {
        $insert = mysqli_query($con, "INSERT INTO products (productsku, productname, productprice, productquantity, productimage, productcategory, productdescription) 
        VALUES ('$productsku', '$productname', '$productprice', '$productquantity', '$uniqueName', '$productcategory', '$dessertDescription')");

        if ($insert) {
            $_SESSION['msg'] = "New Dessert added successfully!";
            $_SESSION['color'] = "success";
        } else {
            $_SESSION['msg'] = "Failed to add Dessert!";
            $_SESSION['color'] = "danger";
        }
    } else {
        $_SESSION['msg'] = "Server Uploading Failed";
        $_SESSION['color'] = "danger";
    }
    header('Location: ../addproduct.php');
    exit();
}
?>
