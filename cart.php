<?php
include_once 'header.php';
include_once 'navbar.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($con, $_GET['id']);
    $remove = mysqli_query($con, "DELETE FROM cart WHERE cartid = '$id'");
    if ($remove) {
        echo "<script>window.location.replace('cart.php');</script>";
    }
}
?>
<div class="container-fluid py-5 mb-5">
    <div class="container py-5">
        <div class="row">

            <div class="col-md-8">
                <h3 class="text-dark mb-4">Your Cart Items</h3>
                <table class="table table-bordered table-hover">
                    <thead class="text-center text-success">
                        <tr>
                            <th>SKU</th>
                            <th>Item Name</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Item Image</th>
                            <th>Remove</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $hasItems = false;
                        if (isset($_SESSION['ID'])) {
                            $userid = $_SESSION['ID'];
                            $fetch = mysqli_query($con, "SELECT * FROM cart AS c, products AS p WHERE c.userid = '$userid' AND c.productid = p.productid");
                            if ($fetch && mysqli_num_rows($fetch) > 0) {
                                $hasItems = true;
                                $total = 0;
                                while ($row = mysqli_fetch_assoc($fetch)) {
                                    $subtotal = $row['productprice'] * $row['orderquantity'];
                                    $total += $subtotal;
                        ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['productsku']) ?></td>
                                        <td><?php echo htmlspecialchars($row['productname']) ?></td>
                                        <td><?php echo htmlspecialchars($row['orderquantity']) ?></td>
                                        <td><?php echo htmlspecialchars($subtotal) ?></td>
                                        <td style="width: 20%;">
                                            <img src="Admin/php/uploads/<?php echo htmlspecialchars($row['productimage']) ?>" alt="No Image Found" style="width: 30%;">
                                        </td>
                                        <td>
                                            <a href="cart.php?id=<?php echo htmlspecialchars($row['cartid']); ?>" class="btn btn-danger ms-3">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php }
                            } else { ?>
                                <tr>
                                    <td colspan="6" class="text-danger text-center">No Item Found in Cart</td>
                                </tr>
                        <?php }
                        }
                        ?>
                    </tbody>
                </table>
            </div>


            <?php if ($hasItems): ?>
                <div class="col-md-4">
                    <div class="card shadow-lg">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0" style="color: white !important;">Checkout Summary</h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-2">Total Items: <strong><?php echo mysqli_num_rows($fetch); ?></strong></p>
                            <p class="mb-3">Total Amount: <strong class="text-success">Rs <?php echo $total; ?></strong></p>
                            <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#checkoutModal">
                                Proceed to Checkout
                            </button>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>


<div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" style="color: white !important;" id="checkoutModalLabel">Finalize Your Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="php/checkout_php.php" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="name" class="form-label">Your Name</label>
                            <input type="text" name="name" id="name" required class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label for="contact" class="form-label">Contact #</label>
                            <input type="text" name="contact" id="contact" required class="form-control">
                        </div>

                        <div class="col-md-12">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" required class="form-control">
                        </div>

                        <div class="col-md-12">
                            <label for="address" class="form-label">Delivery Address</label>
                            <textarea name="address" id="address" rows="3" required class="form-control"></textarea>
                        </div>

                        <div class="col-md-6">
                            <label for="card" class="form-label">Card Number</label>
                            <input type="text" name="card" id="card" required class="form-control" maxlength="16" placeholder="xxxx xxxx xxxx xxxx">
                        </div>

                        <div class="col-md-6">
                            <label for="cvc" class="form-label">CVC</label>
                            <input type="text" name="cvc" id="cvc" required class="form-control" maxlength="3" placeholder="xxx">
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" name="checkout" class="btn btn-success">Checkout</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
include_once 'footer.php';
?>