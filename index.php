<?php
include_once 'header.php';
include_once 'navbar.php';
?>

<div class="container-fluid bg-primary py-5 mb-5 hero-header">
    <div class="container py-5">
        <div class="row justify-content-start">
            <div class="col-lg-8 text-center text-lg-start">
                <h1 class="font-secondary text-primary mb-4">Super Crispy</h1>
                <h1 class="display-1 text-uppercase text-white mb-4">Dessertistan</h1>
                <h1 class="text-uppercase text-white">The Desserts In Pakistan</h1>
                <div class="d-flex align-items-center justify-content-center justify-content-lg-start pt-5">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid pt-5">
    <div class="container">
        <div class="section-title position-relative text-center mx-auto mb-5 pb-3" style="max-width: 600px;">
            <h2 class="text-primary font-secondary">About Us</h2>
            <h1 class="display-4 text-uppercase">Welcome To Dessertistan</h1>
        </div>
        <div class="row gx-5">
            <div class="col-lg-5 mb-5 mb-lg-0" style="min-height: 400px;">
                <div class="position-relative h-100">
                    <img class="position-absolute w-100 h-100" src="img/about.jpg" style="object-fit: cover;">
                </div>
            </div>
            <div class="col-lg-6 pb-5">
                <h4 class="mb-4">A World of Sweet Delights</h4>
                <p class="mb-5">At Dessertistan, we craft every dessert with love and passion. From classic favorites to modern indulgences, each creation is made using the finest ingredients to bring you moments of pure joy. Whether it's a celebration or a simple craving, our desserts promise a taste of happiness in every bite. Step into Dessertistan and let sweetness be part of your story.</p>

                <div class="row g-5">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center justify-content-center bg-primary border-inner mb-4" style="width: 90px; height: 90px;">
                            <i class="fa fa-heartbeat fa-2x text-white"></i>
                        </div>
                        <h4 class="text-uppercase">100% Healthy</h4>
                        <p class="mb-0">Our desserts are crafted with care using fresh, high-quality ingredients to ensure every bite is as nourishing as it is delicious. Indulge guilt-free with treats that balance taste and wellness perfectly.</p>

                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center justify-content-center bg-primary border-inner mb-4" style="width: 90px; height: 90px;">
                            <i class="fa fa-award fa-2x text-white"></i>
                        </div>
                        <h4 class="text-uppercase">Award Winning</h4>
                        <p class="mb-0">Recognized for excellence, our desserts have earned awards for their unmatched flavor, quality, and creativity. Taste the passion that sets Dessertistan apart from the rest.</p>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid about py-5">
    <div class="container">
        <div class="section-title position-relative text-center mx-auto mb-5 pb-3" style="max-width: 600px;">
            <h2 class="text-primary font-secondary">Our Featured</h2>
            <h1 class="display-4 text-uppercase">Desserts</h1>
        </div>
        <div class="row g-3">

            <?php
            $fetch = mysqli_query($con, "SELECT * FROM products ORDER BY productid DESC LIMIT 20");
            if ($fetch && mysqli_num_rows($fetch) > 0) {
                while ($row = mysqli_fetch_assoc($fetch)) { ?>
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
            <?php }
            }
            ?>


        </div>
    </div>
</div>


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