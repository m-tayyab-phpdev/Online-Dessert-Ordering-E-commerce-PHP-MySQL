<?php
include_once 'header.php';
?>
<div id="layoutSidenav_content">
    <div class="container-fluid px-4">
        <div class="row mt-3 mb-3">
            <main>
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i>
                        Orders List
                    </div>
                    <div class="card-body">
                        <table id="datatablesSimple">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer Name</th>
                                    <th>Order Status</th>
                                    <th>View Order Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT * 
          FROM orders AS o 
          JOIN users AS u ON o.userid = u.userid 
          ORDER BY o.orderid DESC";
                                $result = mysqli_query($con, $query);

                                if ($result && mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo '<tr>';
                                        echo '<td>' . htmlspecialchars($row['orderno']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['username']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['orderstatus']) . '</td>';
                                        if ($row['orderstatus'] === 'Pending') {
                                            echo '<td><a href="vieworder.php?id=' . $row['orderid'] . '" class="btn btn-sm btn-primary">View Details</a></td>';
                                        } else {
                                            echo '<td></td>';
                                        }
                                        echo '</tr>';
                                    }
                                } else {
                                    echo '<tr><td colspan="4" class="text-center text-danger">No orders found</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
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