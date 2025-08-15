<?php
session_start();
include_once '../Admin/php/connection.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;


function EMAILAPI($customeremail, $customername, $transactionid)
{
    require 'PHPMailer/Exception.php';
    require 'PHPMailer/PHPMailer.php';
    require 'PHPMailer/SMTP.php';


    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'mt9101850@gmail.com';
        $mail->Password   = 'gysv ukfq byjm kqxe';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        $mail->setFrom('mt9101850@gmail.com', 'Dessertistan');
        $mail->addAddress($customeremail, $customername);


        $mail->isHTML(true);
        $mail->Subject = 'Dessertistan Payment Confirmation';
        $mail->Body = '
<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
            font-family: "Segoe UI", sans-serif;
        }
        .card {
            max-width: 600px;
            margin: auto;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .card-header {
            background-color: #E88F2A;
            color: white;
            padding: 20px;
            font-size: 22px;
            font-weight: bold;
            text-align: center;
        }
        .card-body {
            padding: 25px;
            color: #333;
            font-size: 16px;
            line-height: 1.6;
        }
        .highlight {
            background-color: #fff3e0;
            border-left: 5px solid #E88F2A;
            padding: 10px 15px;
            margin: 15px 0;
            font-weight: bold;
        }
        .card-footer {
            background-color: #fafafa;
            padding: 20px;
            text-align: center;
            font-size: 14px;
            color: #999;
            border-top: 1px solid #eee;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header">
            Order Confirmation
        </div>
        <div class="card-body">
            <p>Hi <strong>' . htmlspecialchars($customername) . '</strong>,</p>
            <p>Thank you for your order! We are pleased to inform you that your order has been successfully placed and is currently being processed.</p>
            <div class="highlight">
                Transaction ID: ' . htmlspecialchars($transactionid) . '
            </div>
            <p>You will receive another email once your items are shipped. In the meantime, you can view your order status by logging into your account.</p>
            <p>If you have any questions, feel free to contact our support team.</p>
            <p style="margin-top: 30px;">Warm regards,<br><strong>Dessertistan</strong></p>
        </div>
        <div class="card-footer">
            &copy; ' . date('Y') . ' Dessertistan. All rights reserved.
        </div>
    </div>
</body>
</html>';


        $mail->send();
        return 1;
    } catch (Exception $e) {
        return 0;
    }
}



$userid = $_SESSION['ID'];
$customername = mysqli_real_escape_string($con, $_POST['name']);
$customercontact = mysqli_real_escape_string($con, $_POST['contact']);
$customeremail = mysqli_real_escape_string($con, $_POST['email']);
$customeraddress = mysqli_real_escape_string($con, $_POST['address']);
$fetch_cart = mysqli_query($con, "SELECT * FROM cart WHERE userid = '$userid'");
if ($fetch_cart && mysqli_num_rows($fetch_cart) > 0) {
    $orderid = "ODR#" . rand(1000000, 99999999);
    $transactionid = "TX#" . rand(10000000000, 9999999999999);
    date_default_timezone_set("Asia/Karachi");
    $todaysdate =  date("Y-m-d");
    $create_order = mysqli_query($con, "INSERT INTO `orders`(`orderno`, `userid`, `customername`, `customercontact`, `customeraddress`, `customeremail`, `transactionid`, `orderdate`) VALUES ('$orderid','$userid', '$customername','$customercontact','$customeraddress','$customeremail','$transactionid', '$todaysdate')");
    if ($create_order) {
        $dynamic_order_id = mysqli_insert_id($con);
        while ($row_cart = mysqli_fetch_assoc($fetch_cart)) {
            $productid = $row_cart['productid'];
            $orderquantity = $row_cart['orderquantity'];
            $finalize_order = mysqli_query($con, "INSERT INTO `orderitems`(`orderid`, `productid`, `orderquantity`) VALUES ('$dynamic_order_id','$productid','$orderquantity')");
        }
        $empty_cart = mysqli_query($con, "DELETE FROM cart WHERE userid = '$userid'");
        if ($empty_cart) {
            if (EMAILAPI($customeremail, $customername, $transactionid)) {
                $_SESSION['msg'] = "Order Placed, Check your Email!";
                $_SESSION['color'] = "success";
                header('location:../order.php');
                exit();
            } else {
                $_SESSION['msg'] = "We did not confirm your payment yet please contact admin";
                $_SESSION['color'] = "danger";
                header('location:../order.php');
                exit();
            }
        } else {
            $_SESSION['msg'] = "Cart is Already Empty";
            $_SESSION['color'] = "danger";
            header('location:../cart.php');
            exit();
        }
    } else {
        $_SESSION['msg'] = "Error While Makeing Order";
        $_SESSION['color'] = "danger";
        header('location:../cart.php');
        exit();
    }
}
