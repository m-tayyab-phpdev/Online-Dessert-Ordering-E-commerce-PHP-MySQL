<?php
include_once 'header.php';
?>
<div id="layoutSidenav_content">
    <div class="container-fluid px-4">
        <div class="row mt-3 mb-3">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i>
                        Order Details
                    </div>
                    <div class="card-body">
                        <table id="datatablesSimple">
                            <thead>
                                <tr>
                                    <th>Sr No.</th>
                                    <th>Item Name</th>
                                    <th>Ordered Quantity</th>
                                    <th>Total Amount</th>
                                    <th>Item Picture</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $grandTotal = 0;
                                $customerData = null;
                                if (isset($_GET['id'])) {
                                    $orderid = mysqli_real_escape_string($con, $_GET['id']);

                                    $query = "SELECT 
                                        oi.orderitemid, oi.orderquantity,
                                        p.productname, p.productprice, p.productimage,
                                        o.customername, o.customercontact, o.customeraddress, 
                                        o.customeremail, o.transactionid, o.paymentstatus, o.orderid
                                        FROM orderitems AS oi
                                        JOIN products AS p ON oi.productid = p.productid
                                        JOIN orders AS o ON oi.orderid = o.orderid
                                        WHERE oi.orderid = '$orderid'";

                                    $result = mysqli_query($con, $query);
                                    $sr = 1;

                                    if ($result && mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            $subtotal = $row['productprice'] * $row['orderquantity'];
                                            $grandTotal += $subtotal;

                                            if ($customerData === null) {
                                                $customerData = $row;
                                            }
                                ?>
                                            <tr>
                                                <td><?php echo $sr++; ?></td>
                                                <td><?php echo htmlspecialchars($row['productname']); ?></td>
                                                <td><?php echo htmlspecialchars($row['orderquantity']); ?></td>
                                                <td><strong>Rs <?php echo $subtotal; ?></strong></td>
                                                <td><img src="php/uploads/<?php echo htmlspecialchars($row['productimage']); ?>" alt="Image" width="60"></td>
                                            </tr>
                                <?php
                                        }
                                    } else {
                                        echo '<tr><td colspan="5" class="text-center text-danger">No items found for this order.</td></tr>';
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <?php if ($customerData): ?>
                    <div class="card shadow">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Customer Summary</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Name:</strong> <?php echo htmlspecialchars($customerData['customername']); ?></p>
                            <p><strong>Contact:</strong> <?php echo htmlspecialchars($customerData['customercontact']); ?></p>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($customerData['customeremail']); ?></p>
                            <p><strong>Address:</strong> <?php echo htmlspecialchars($customerData['customeraddress']); ?></p>
                            <hr>
                            <p><strong>Total Paid:</strong> <span class="text-success">Rs <?php echo $grandTotal; ?></span></p>
                            <p><strong>Payment Status:</strong>
                                <span class="badge bg-<?php echo $customerData['paymentstatus'] == 'Paid' ? 'success' : 'warning'; ?>">
                                    <?php echo htmlspecialchars($customerData['paymentstatus']); ?>
                                </span>
                            </p>
                            <p><strong>Transaction ID:</strong> <?php echo htmlspecialchars($customerData['transactionid']); ?></p>
                            <hr>
                            <h5>Actions</h5>
                            <div class="d-flex">
                                <a href="php/orderactions_php.php?action=1&order=<?php echo htmlspecialchars($customerData['orderid'])?>" class="btn btn-success me-2">Accept & Complete Order</a>
                                <a href="php/orderactions_php.php?action=0&order=<?php echo htmlspecialchars($customerData['orderid'])?>" class="btn btn-danger">Cancel Order</a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>


    <footer class="py-4 bg-light mt-auto">
        <div class="container-fluid px-4">
            <div class="d-flex align-items-center justify-content-between small">
                <div class="text-muted">Copyright &copy; Your Website 2023</div>
                <div>
                    <a href="#">Privacy Policy</a>
                    &middot;
                    <a href="#">Terms &amp; Conditions</a>
                </div>
            </div>
        </div>
    </footer>
</div>

<?php
include_once 'footer.php';
?>