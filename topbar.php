<!-- ======Topbar Start ========-->
<div class="container-fluid py-2 d-none d-lg-flex">
    <div class="container">
        <div class="d-flex justify-content-between">
            <div>
                <small class="me-3"><i class="fa fa-map-marker-alt me-2"></i>Dhaka, Bangladesh</small>
                <small class="me-3"><i class="fa fa-ambulance me-2"></i>Emergency Service Available 24/7</small>
            </div>

            <nav class="breadcrumb mb-0">
                <?php if (isset($_SESSION['loggedIn']) && $_SESSION['loggedIn'] === true): ?>
                    <!-- If logged in, show username and logout link -->
                    <span class="breadcrumb-item small text-body">Hello, <?php echo htmlspecialchars($_SESSION['email']); ?></span>
                    <a class="breadcrumb-item small text-body" href="logout.php">Logout</a>
                <?php else: ?>
                    <!-- If not logged in, show login and register links -->
                    <a class="breadcrumb-item small text-body" href="login.php">Login</a>
                    <a class="breadcrumb-item small text-body" href="registration-form.php">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </div>
</div>
<!--=========Topbar End ==========-->
