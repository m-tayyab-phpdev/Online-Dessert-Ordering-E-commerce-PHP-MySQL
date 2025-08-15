<?php
include_once 'header.php';
include_once 'navbar.php';
?>

<?php
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($con, $_GET['id']);
    $sql = mysqli_query($con, "SELECT * FROM products WHERE productcategory = '$id' ORDER BY productid DESC");
    if ($sql && mysqli_num_rows($sql) > 0) { ?>
        <div class="container-fluid about py-5">
            <div class="container">
                <div class="section-title position-relative text-center mx-auto mb-5 pb-3" style="max-width: 600px;">
                    <h2 class="text-primary font-secondary">Our Featured</h2>
                    <h1 class="display-4 text-uppercase">Desserts</h1>
                </div>
                <div class="row g-3">
                    <?php while ($row = mysqli_fetch_assoc($sql)) { ?>
                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm border-0">
                                <img src="Admin/php/uploads/<?php echo htmlspecialchars($row['productimage']) ?>" class="card-img-top" alt="Dessert Image" style="height: 250px; object-fit: cover;">

                                <div class="card-body d-flex flex-column">

                                    <div class="d-flex justify-content-between mb-2">
                                        <small class="text-muted"><?php echo htmlspecialchars($row['productname']) ?></small>
                                        <span class="text-primary fw-bold">Rs. <?php echo htmlspecialchars($row['productprice']) ?></span>
                                    </div>

                                    <div class="d-flex justify-content-between mb-3">
                                        <small class="text-muted">Available: <?php echo htmlspecialchars($row['productquantity']) ?></small>
                                        <?php
                                        if ($row['productquantity'] == 0) { ?>
                                            <span class="text-danger fw-bold">Not Available</span>
                                        <?php } else { ?>
                                            <span class="text-success fw-bold">In Stock</span>
                                        <?php }
                                        ?>
                                    </div>

                                    <form class="mt-auto" method="POST" action="php/add_to_cart_php.php">
                                        <div class="d-flex align-items-center mb-3">
                                            <input type="number" name="buy_quantity" class="form-control me-2" value="1" min="1" max="25" style="width: 80px;">
                                            <input type="hidden" name="user_id" value="<?php if (empty($_SESSION['ID'])) {
                                                                                            echo NULL;
                                                                                        } else {
                                                                                            echo htmlspecialchars($_SESSION['ID']);
                                                                                        } ?>">
                                            <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($row['productid']) ?>">
                                            <?php
                                            if ($row['productquantity'] == 0) { ?>
                                                <div style="height: 35px; padding-top:5px;" class="bg-danger text-center text-white flex-grow-1">
                                                    Not Available
                                                </div>
                                            <?php } else { ?>
                                                <button type="submit" name="add_to_cart" class="btn btn-primary flex-grow-1">
                                                    <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                                </button>
                                            <?php }
                                            ?>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="text-center p-4 rounded" style="background-color: #f8d7da; color: white;">
                        <h4 class="mb-0">No Dessert Found in This Category</h4>
                    </div>
                </div>
            </div>
        </div>
    <?php }
}
?>

<div class="position-fixed bottom-0 start-0 p-3" style="z-index: 9999;">
    <div id="dynamicToast"
        class="toast align-items-center text-white bg-<?php echo isset($_SESSION['color']) ? htmlspecialchars($_SESSION['color']) : 'primary'; ?> border-0"
        role="alert" aria-live="assertive" aria-atomic="true">

        <div class="d-flex">
            <div class="toast-body">
                <?php echo isset($_SESSION['msg']) ? htmlspecialchars($_SESSION['msg']) : 'Notification'; ?>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var toastElement = document.getElementById('dynamicToast');
        if (toastElement) {
            var toast = new bootstrap.Toast(toastElement);
            toast.show();
        }
    });
</script>

<?php
include_once 'footer.php';
?>