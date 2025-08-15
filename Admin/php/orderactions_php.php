<?php
session_start();
include_once 'connection.php';

if (isset($_GET['action']) && isset($_GET['order'])) {
    $action = mysqli_real_escape_string($con, $_GET['action']);
    $order = mysqli_real_escape_string($con, $_GET['order']);

    if ($action == 1) {
        $orderlist = mysqli_query($con, "
            SELECT oi.productid, oi.orderquantity 
            FROM orderitems AS oi 
            WHERE oi.orderid = '$order'
        ");

        if ($orderlist && mysqli_num_rows($orderlist) > 0) {
            while ($row = mysqli_fetch_assoc($orderlist)) {
                $productid = $row['productid'];
                $orderquantity = $row['orderquantity'];

                $updateProduct = mysqli_query($con, "
                    UPDATE products 
                    SET productquantity = productquantity - $orderquantity 
                    WHERE productid = '$productid'
                ");
            }

            $status = "Accepted & Confirmed";
            mysqli_query($con, "UPDATE orders SET orderstatus = '$status' WHERE orderid = '$order'");
            header('location:../manageorders.php');
            exit();
        } else {
            $_SESSION['error'] = "No items found for this order.";
            header('location:../manageorders.php');
            exit();
        }
    } else {
        $status = "Order is Canceled";
        $sql = mysqli_query($con, "UPDATE orders SET orderstatus = '$status' WHERE orderid = '$order'");
        header('location:../manageorders.php');
        exit();
    }
}
