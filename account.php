<?php
include_once 'header.php';
include_once 'navbar.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <?php
            if (isset($_SESSION['msg']) && isset($_SESSION['color'])) {
                echo "<div class='alert alert-{$_SESSION['color']}'>";
                echo "<div class='text-center'>" . htmlspecialchars($_SESSION['msg']) . "</div>";
                echo "</div>";
                unset($_SESSION['msg']);
                unset($_SESSION['color']);
            }
            ?>
           
            <div id="loginForm">
                <h2 class="text-center mb-4">Login</h2>
                <form action="php/login_php.php" method="POST">
                    <div class="mb-3">
                        <label for="loginEmail" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="loginEmail" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="loginPassword" class="form-label">Password</label>
                        <input type="password" class="form-control" id="loginPassword" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
                <p class="mt-3 text-center">
                    Don't have an account? <a href="#" onclick="showSignup()">Signup</a>
                </p>
            </div>

           
            <div id="signupForm" style="display: none;">
                <h2 class="text-center mb-4">Signup</h2>
                <form action="php/signup_php.php" method="POST">
                    <div class="mb-3">
                        <label for="signupName" class="form-label">Name</label>
                        <input type="text" class="form-control" id="signupName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="signupEmail" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="signupEmail" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="signupPassword" class="form-label">Password</label>
                        <input type="password" class="form-control" id="signupPassword" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="signupConfirmPassword" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="signupConfirmPassword" name="confirm_password" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Signup</button>
                </form>
                <p class="mt-3 text-center">
                    Already have an account? <a href="#" onclick="showLogin()">Login</a>
                </p>
            </div>

        </div>
    </div>
</div>

<script>
    function showSignup() {
        document.getElementById('loginForm').style.display = 'none';
        document.getElementById('signupForm').style.display = 'block';
    }

    function showLogin() {
        document.getElementById('signupForm').style.display = 'none';
        document.getElementById('loginForm').style.display = 'block';
    }
</script>

<?php
include_once 'footer.php';
?>