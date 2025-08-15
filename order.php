<?php
include_once 'header.php';
include_once 'navbar.php';

if (isset($_SESSION['msg']) && isset($_SESSION['color'])) {
    echo "<div class='alert alert-{$_SESSION['color']}'>";
    echo "<div class='text-center'>" . htmlspecialchars($_SESSION['msg']) . "</div>";
    echo "</div>";
    unset($_SESSION['msg']);
    unset($_SESSION['color']);
}

$userid = (int)$_SESSION['ID']; 

$sql = "SELECT o.orderno, o.orderstatus, p.productname
        FROM orders o
        JOIN orderitems oi ON o.orderid = oi.orderid
        JOIN products p ON oi.productid = p.productid
        WHERE o.userid = $userid 
        ORDER BY o.orderid DESC";

$result = mysqli_query($con, $sql);


$orders = [];

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $orderno = $row['orderno'];
        if (!isset($orders[$orderno])) {
            $orders[$orderno] = [
                'orderstatus' => $row['orderstatus'],
                'products' => []
            ];
        }
        $orders[$orderno]['products'][] = $row['productname'];
    }


    echo '<div class="container my-5">';
    echo '<h3 class="text-center mb-4 text-uppercase text-primary">
            <i class="fas fa-shopping-cart me-2"></i> My Orders
          </h3>';
    echo '<div class="table-responsive">';
    echo '<table class="table table-bordered text-center align-middle">';
    echo '<thead class="table-dark">';
    echo '<tr>
            <th>Order No</th>
            <th>Product Names</th>
            <th>Order Status</th>
          </tr>';
    echo '</thead>';
    echo '<tbody>';

    foreach ($orders as $orderno => $details) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($orderno) . '</td>';
        echo '<td>' . htmlspecialchars(implode(', ', $details['products'])) . '</td>';
        echo '<td>' . htmlspecialchars($details['orderstatus']) . '</td>';
        echo '</tr>';
    }

    echo '</tbody></table></div></div>';
} else {
    echo '<div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="text-center p-4 rounded" style="background-color: #f8d7da; color: white;">
                        <h4 class="mb-0">No Orders Found</h4>
                    </div>
                </div>
            </div>
          </div>';
}

include_once 'footer.php';
?>
