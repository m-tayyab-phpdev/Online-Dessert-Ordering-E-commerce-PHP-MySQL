<?php
require_once 'connection.php';

$filter = $_POST['filter'] ?? 'daily';


switch ($filter) {
    case 'weekly':
        $dateCondition = "orderdate >= CURDATE() - INTERVAL 7 DAY";
        break;
    case 'monthly':
        $dateCondition = "orderdate >= CURDATE() - INTERVAL 30 DAY";
        break;
    default:
        $dateCondition = "DATE(orderdate) = CURDATE()";
        break;
}


$orderQuery = "SELECT orderid FROM orders WHERE $dateCondition";
$orderResult = mysqli_query($con, $orderQuery);

$orderIds = [];
while ($row = mysqli_fetch_assoc($orderResult)) {
    $orderIds[] = $row['orderid'];
}

$totalSales = 0;
$products = [];

if (!empty($orderIds)) {
    $ids = implode(",", $orderIds);

   
    $salesQuery = "
        SELECT p.productname, p.productprice, SUM(oi.orderquantity) AS totalQty
        FROM orderitems oi
        JOIN products p ON oi.productid = p.productid
        WHERE oi.orderid IN ($ids)
        GROUP BY oi.productid
    ";
    $salesResult = mysqli_query($con, $salesQuery);

    echo "<h5>Total Sales: <strong>Rs. ";

    while ($row = mysqli_fetch_assoc($salesResult)) {
        $lineTotal = $row['totalQty'] * $row['productprice'];
        $totalSales += $lineTotal;

        $products[] = [
            'name' => $row['productname'],
            'qty' => $row['totalQty'],
            'price' => $row['productprice'],
            'total' => $lineTotal
        ];
    }

    echo number_format($totalSales) . "</strong></h5>";
    echo "<p class='text-muted'>Report for: <strong>" . ucfirst($filter) . "</strong></p>";

  
    echo "
    <div class='table-responsive mt-4'>
        <table class='table table-bordered'>
            <thead class='table-dark'>
                <tr>
                    <th>Product Name</th>
                    <th>Qty Sold</th>
                    <th>Unit Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>";

    foreach ($products as $p) {
        echo "<tr>
                <td>{$p['name']}</td>
                <td>{$p['qty']}</td>
                <td>Rs. {$p['price']}</td>
                <td>Rs. {$p['total']}</td>
              </tr>";
    }

    echo "</tbody></table></div>";
} else {
    echo "<h5 class='text-muted'>No sales data found for this period.</h5>";
}
?>
