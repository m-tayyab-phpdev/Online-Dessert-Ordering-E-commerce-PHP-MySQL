<nav class="navbar navbar-expand-lg bg-dark navbar-dark shadow-sm py-3 py-lg-0 px-3 px-lg-0">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto mx-lg-auto py-0">
            <a href="index.php" class="nav-item nav-link active">Home</a>

            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Dessert Categories</a>
                <div class="dropdown-menu m-0">
                    <?php
                    $fetchCategories = mysqli_query($con, "SELECT * FROM categories");
                    while ($cat = mysqli_fetch_assoc($fetchCategories)) {
                        echo '<a href="category.php?id=' . htmlspecialchars($cat['catid']) . '" class="dropdown-item">'
                            . htmlspecialchars($cat['catname']) .
                            '</a>';
                    }
                    ?>
                </div>
            </div>

            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" id="accountDropdown">
                    <?php
                    if (empty($_SESSION['ID'])) {
                        echo 'My Account';
                    } else {
                        echo htmlspecialchars($_SESSION['NAME']);
                    }
                    ?>
                </a>
                <div class="dropdown-menu m-0" aria-labelledby="accountDropdown">
                    <?php
                    if (empty($_SESSION['ID'])) {
                        echo '<a href="account.php" class="dropdown-item">Login / Signup</a>';
                    } else {
                        echo '<a href="Admin/php/logout_php.php" class="dropdown-item">Logout</a>';
                    }
                    ?>
                </div>
            </div>

            <?php
            if (isset($_SESSION['ID'])) { ?>
                <a href="order.php" class="btn btn-primary ms-3 mt-4 mb-4">
                    <i class="fas fa-box me-2"></i> My Orders
                </a>
                <a href="cart.php" class="btn btn-primary ms-3 mt-4 mb-4">
                    <i class="fas fa-shopping-cart"></i> Cart
                </a>
            <?php }
            ?>



        </div>
    </div>
</nav>