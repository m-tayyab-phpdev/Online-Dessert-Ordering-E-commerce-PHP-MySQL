<?php
include_once 'header.php';
?>
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <div class="row mt-3 mb-3">
                <div class="col-md-3">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDessertModal">
                        <i class="fas fa-plus"></i> Add New Dessert Item
                    </button>
                </div>
                <div class="col-1"></div>
                <div class="col-3">
                    <?php
                    if (isset($_SESSION['msg']) && isset($_SESSION['color'])) {
                        echo "<div class='alert alert-{$_SESSION['color']}'>";
                        echo "<div class='text-center'>" . htmlspecialchars($_SESSION['msg']) . "</div>";
                        echo "</div>";
                        unset($_SESSION['msg']);
                        unset($_SESSION['color']);
                    }
                    ?>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    New Dessert Item
                </div>
                <div class="card-body">
                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>SKU #</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Category</th>
                                <th>Available Quantity</th>
                                <th>Feature Image</th>
                                <th>Remove Dessert</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = mysqli_query($con, "SELECT * FROM products AS p, categories AS c WHERE p.productcategory = c.catid ORDER BY productid DESC");
                            $sr = 1;
                            while ($row = mysqli_fetch_assoc($sql)) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['productsku']) ?></td>
                                    <td><?php echo htmlspecialchars($row['productname']) ?></td>
                                    <td><?php echo htmlspecialchars($row['productprice']) ?></td>
                                    <td><?php echo htmlspecialchars($row['catname']) ?></td>
                                    <td><?php echo htmlspecialchars($row['productquantity']) ?></td>
                                    <td><img src="php/uploads/<?php echo htmlspecialchars($row['productimage']) ?>" alt="Error" style="width: 20%;"></td>
                                    <td><a href="php/removeproduct_php.php?id=<?php echo htmlspecialchars($row['productid']) ?>" class="btn btn-danger"><i class='fas fa-trash'></i></td></a>
                                </tr>
                            <?php }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="modal fade" id="addDessertModal" tabindex="-1" aria-labelledby="addDessertModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="php/addproduct_php.php" method="POST" enctype="multipart/form-data">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addDessertModalLabel">Add Dessert Details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="dessertName" class="form-label">Dessert Name</label>
                                <input type="text" class="form-control" id="dessertName" name="dessert_name" placeholder="Enter dessert name" required>
                            </div>

                            <div class="mb-3">
                                <label for="dessertPrice" class="form-label">Price</label>
                                <input type="number" step="0.01" class="form-control" id="dessertPrice" name="dessert_price" placeholder="Enter price" required>
                            </div>

                            <div class="mb-3">
                                <label for="dessertQuantity" class="form-label">Quantity</label>
                                <input type="number" class="form-control" id="dessertQuantity" name="dessert_quantity" placeholder="Enter quantity" required>
                            </div>

                            <div class="mb-3">
                                <label for="dessertImage" class="form-label">Feature Image</label>
                                <input type="file" class="form-control" id="dessertImage" name="dessert_image" accept="image/*" required>
                            </div>

                            <div class="mb-3">
                                <label for="dessertCategory" class="form-label">Select Category</label>
                                <select class="form-select" id="dessertCategory" name="dessert_category" required>
                                    <option value="">-- Select Category --</option>
                                    <?php
                                    include_once 'php/connection.php';
                                    $fetchCategories = mysqli_query($con, "SELECT * FROM categories");
                                    while ($cat = mysqli_fetch_assoc($fetchCategories)) {
                                        echo '<option value="' . htmlspecialchars($cat['catid']) . '">' . htmlspecialchars($cat['catname']) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="dessertDescription" class="form-label">Dessert Description</label>
                                <textarea class="form-control" id="dessertDescription" name="dessert_description" rows="10" placeholder="Write dessert details..."></textarea>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="submit" name="btn-add-dessert" class="btn btn-success">Publish Dessert</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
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
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>
    ClassicEditor
        .create(document.querySelector('#dessertDescription'))
        .catch(error => {
            console.error(error);
        });
</script>

<?php
include_once 'footer.php';
?>