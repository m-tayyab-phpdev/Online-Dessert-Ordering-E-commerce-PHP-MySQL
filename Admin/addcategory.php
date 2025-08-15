<?php
include_once 'header.php';
?>
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <div class="row mt-3 mb-3">
                <div class="col-md-3">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                        <i class="fas fa-plus"></i> Add New Category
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
                    New Category
                </div>
                <div class="card-body">
                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>Sr No.</th>
                                <th>Category Name</th>
                                <th>Update Category</th>
                                <th>Remove Category</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = mysqli_query($con, "SELECT * FROM categories");
                            $sr = 1;
                            while ($row = mysqli_fetch_assoc($sql)) { ?>
                                <tr>
                                    <td><?php echo $sr++ ?></td>
                                    <td><?php echo htmlspecialchars($row['catname']) ?></td>
                                    <td><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#update<?php echo htmlspecialchars($row['catid']) ?>"><i class='fas fa-edit'></i></button></td>
                                    <td><a href="php/removecategory_php.php?id=<?php echo htmlspecialchars($row['catid']) ?>" class="btn btn-danger"><i class='fas fa-trash'></i></td></a>
                                </tr>
                                <div class="modal fade" id="update<?php echo htmlspecialchars($row['catid']); ?>" tabindex="-1" aria-labelledby="updateModalLabel<?php echo htmlspecialchars($row['catid']); ?>" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="php/updatecategory_php.php" method="POST">
                                                <div class="modal-header">
                                                    <h1 class="modal-title fs-5" id="updateModalLabel">Update Category</h1>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="hidden" name="catid" value="<?php echo htmlspecialchars($row['catid']); ?>">
                                                    <input type="text" class="form-control" name="catname" value="<?php echo htmlspecialchars($row['catname']); ?>" required>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    <button type="submit" name="update-category" class="btn btn-primary">Update</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                            <?php }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="php/addcategory_php.php" method="POST">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addCategoryModalLabel">Add New Category</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="catname" class="form-label">Category Name</label>
                                <input type="text" class="form-control" id="catname" name="catname" placeholder="Enter category name" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" name="btn-add-category" class="btn btn-success">Save Category</button>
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

<?php
include_once 'footer.php';
?>