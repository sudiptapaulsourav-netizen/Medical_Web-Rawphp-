
<!DOCTYPE html>
<html lang="en">


<head>
    <title>||HealthLine Diagnostic|| Doctor Profile</title>
    <?php require_once 'link.php'; ?>
</head>


<body>
    <!-- ====Spinner Start =======-->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
    </div>
    <!-- ====Spinner End ======-->

    <!-- ======Topbar Start ========-->
    <?php require_once 'topbar.php'; ?>
    <!--=========Topbar End ==========-->

    <!-- =========Brand Start============ -->
    <?php require_once 'brand.php'; ?>
    <!-- =========Brand End=========== -->

    <!-- ======Navbar Start==== -->
    <?php require_once 'navbar.php'; ?>
    <!-- ====Navbar End==== -->

    <!-- ===== Page Header Start ==========-->
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center py-5 mt-4">
            <h1 class="display-2 text-white mb-3 animated slideInDown">Doctor Profile</h1>
        </div>
    </div>
    <!------- ======= Page Header End ---------->

    <!--========= DOCTOR PROFILE START ===========-->
    <section class="doctor-profile py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="Doctor Image" class="img-fluid rounded-circle mb-4">
                </div>
                <div class="col-md-8">
                    <h2 class="display-4"><?php echo htmlspecialchars($row['name']); ?></h2>
                    <p class="text-muted">Specialty: <?php echo htmlspecialchars($row['specialization']); ?></p>
                    <p><strong>Experience:</strong> <?php echo htmlspecialchars($row['experience']); ?> years</p>
                    <p><strong>Education:</strong> <?php echo htmlspecialchars($row['education']); ?></p>
                    <p><strong>About Dr. <?php echo htmlspecialchars($row['name']); ?>:</strong> <?php echo htmlspecialchars($row['about']); ?></p>
                    <h4>Follow Dr. <?php echo htmlspecialchars($row['name']); ?>:</h4>
                    <ul class="list-inline">
                        <li class="list-inline-item"><a href="<?php echo htmlspecialchars($row['facebook']); ?>" target="_blank" class="btn btn-outline-primary"><i class="bi bi-facebook"></i> Facebook</a></li>
                        <li class="list-inline-item"><a href="<?php echo htmlspecialchars($row['twitter']); ?>" target="_blank" class="btn btn-outline-info"><i class="bi bi-twitter"></i> Twitter</a></li>
                        <li class="list-inline-item"><a href="<?php echo htmlspecialchars($row['linkedin']); ?>" target="_blank" class="btn btn-outline-success"><i class="bi bi-linkedin"></i> LinkedIn</a></li>
                        <li class="list-inline-item"><a href="<?php echo htmlspecialchars($row['instagram']); ?>" target="_blank" class="btn btn-outline-danger"><i class="bi bi-instagram"></i> Instagram</a></li>
                    </ul>

                    <a href="contact_doctor.php" class="btn btn-primary mt-4">Contact Doctor</a>
                </div>
            </div>
        </div>
    </section>
    <!--========= DOCTOR PROFILE END ============-->

    <!--===== Footer Start==== -->
    <?php require_once 'footer.php'; ?>
    <!--===== Footer End =====-->

    <!--======== Copyright Start======= -->
    <?php require_once 'copyright.php'; ?>
    <!--======== Copyright End =====-->

    <!-- ===========Back to Top============ -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i class="bi bi-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>
