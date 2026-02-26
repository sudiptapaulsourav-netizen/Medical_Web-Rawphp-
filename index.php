<?php
session_start();
error_reporting (0);
require_once "dbconnection.php"; // আপনার DB connection file (mysqli_connect)
ini_set('log_errors', 1);               // লগ ফাইল সক্রিয় করা
ini_set('error_log', 'path_to_error_log_file');  // লগ ফাইলের পাথ
?>


<!DOCTYPE html>
<html lang="en">
<head>
   <title>||HealthLine Diagnostic||HOME</title>
   <?php require_once 'link.php'; ?>
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
    </div>
    <!-- Spinner End -->


    <!-- ======Topbar Start ========-->
       <?php require_once 'topbar.php'; ?>
    <!--=========Topbar End ==========-->


    <!-- =========Brand Start============ -->
        <?php require_once 'brand.php'; ?>
    <!-- =========Brand End=========== -->


    <!-- ======Navbar Start==== -->
    <?php require_once 'navbar.php'; ?>
    <!-- ====Navbar End==== -->


    <!-- Carousel Start -->
    <div class="container-fluid header-carousel px-0 mb-5">
        <div id="header-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="w-100" src="img/carousel01.jpg" alt="Image">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-start">
                                <div class="col-lg-7 text-start">
                                    <h1  style="color:#f8f9fa; text-shadow: 2px 2px 6px rgba(0,0,0,0.5);" class="display-1 animated slideInRight mb-3">Caring for Life Caring for You</h1>
                                    <p class="mb-5 animated slideInRight">Our hospital offers advanced medical treatment, skilled specialists, and round-the-clock emergency care with compassion and excellence.</p>
                                    <a href="" class="btn btn-primary py-3 px-5 animated slideInRight">Explore More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="img/02.png" alt="Image">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-end">
                                <div class="col-lg-7 text-end">
                                    <h1 class="display-1 text-white animated slideInLeft mb-3">Expert Doctors & Lab Professionals</h1>
                                    <p class="mb-5 animated slideInLeft">  Our hospital is staffed with experienced doctors and skilled laboratory professionals, delivering accurate diagnosis and compassionate medical care.</p>
                                    <a href="" class="btn btn-primary py-3 px-5 animated slideInLeft">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#header-carousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
    <!-- Carousel End -->


    <!-- ===========About Start============== -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row gx-5">
                <div class="col-lg-5 mb-5 mb-lg-0" style="min-height: 500px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-100 rounded" src="img/aboutUs.jpg" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="mb-4">
                        <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">About Us</h5>
                        <h1 class="display-4">Advanced Medical Care for You and Your Loved Ones.</h1>
                    </div>
                    <p>Our medical center is committed to providing high-quality healthcare services with modern facilities, experienced physicians, and compassionate patient care. We focus on accurate diagnosis, effective treatment, and long-term wellness for every patient. <a href="about.php">Read More</a>
                    </p>
                    <div class="row g-3 pt-3">
                        <div class="col-sm-3 col-6">
                            <div class="bg-light text-center rounded-circle py-4">
                                <i class="fa fa-3x fa-user-md text-primary mb-3"></i>
                                <h6 class="mb-0">Qualified<small class="d-block text-primary">Doctors</small></h6>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="bg-light text-center rounded-circle py-4">
                                <i class="fa fa-3x fa-procedures text-primary mb-3"></i>
                                <h6 class="mb-0">Emergency<small class="d-block text-primary">Services</small></h6>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="bg-light text-center rounded-circle py-4">
                                <i class="fa fa-3x fa-microscope text-primary mb-3"></i>
                                <h6 class="mb-0">Accurate<small class="d-block text-primary">Testing</small></h6>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="bg-light text-center rounded-circle py-4">
                                <i class="fa fa-3x fa-ambulance text-primary mb-3"></i>
                                <h6 class="mb-0">Free<small class="d-block text-primary">Ambulance</small></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ========About End =============-->

<!-- ====Service Start=========== -->
<div class="container-fluid container-service py-5">
    <div class="container pt-5">
        <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
            <h1 class="display-6 mb-3">Comprehensive Medical & Diagnostic Services</h1>
            <p class="mb-5">
                We provide accurate, reliable, and high-quality laboratory and diagnostic services using modern technology and expert medical professionals.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="service-item">
                    <div class="icon-box-primary mb-4">
                        <i class="bi bi-heart-pulse text-dark"></i>
                    </div>
                    <h5 class="mb-3">Pathology Testing</h5>
                    <p class="mb-4">
                        Accurate pathology tests to support early diagnosis and effective treatment planning.
                    </p>
                    <a class="btn btn-light px-3" href="">Read More<i class="bi bi-chevron-double-right ms-1"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="service-item">
                    <div class="icon-box-primary mb-4">
                        <i class="bi bi-lungs text-dark"></i>
                    </div>
                    <h5 class="mb-3">Microbiology Tests</h5>
                    <p class="mb-4">
                        Advanced microbiology testing for accurate detection of infections and diseases.
                    </p>
                    <a class="btn btn-light px-3" href="">Read More<i class="bi bi-chevron-double-right ms-1"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="service-item">
                    <div class="icon-box-primary mb-4">
                        <i class="bi bi-virus text-dark"></i>
                    </div>
                    <h5 class="mb-3">Biochemistry Tests</h5>
                    <p class="mb-4">
                        Comprehensive biochemistry tests to evaluate organ function and overall health.
                    </p>
                    <a class="btn btn-light px-3" href="">Read More<i class="bi bi-chevron-double-right ms-1"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                <div class="service-item">
                    <div class="icon-box-primary mb-4">
                        <i class="bi bi-capsule-pill text-dark"></i>
                    </div>
                    <h5 class="mb-3">Histopathology Tests</h5>
                    <p class="mb-4">
                        Detailed tissue examination to diagnose complex and chronic medical conditions.
                    </p>
                    <a class="btn btn-light px-3" href="">Read More<i class="bi bi-chevron-double-right ms-1"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="service-item">
                    <div class="icon-box-primary mb-4">
                        <i class="bi bi-capsule text-dark"></i>
                    </div>
                    <h5 class="mb-3">Urine Analysis</h5>
                    <p class="mb-4">
                        Routine and specialized urine tests for kidney, infection, and metabolic evaluation.
                    </p>
                    <a class="btn btn-light px-3" href="">Read More<i class="bi bi-chevron-double-right ms-1"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="service-item">
                    <div class="icon-box-primary mb-4">
                        <i class="bi bi-prescription2 text-dark"></i>
                    </div>
                    <h5 class="mb-3">Blood Tests</h5>
                    <p class="mb-4">
                        Complete blood testing services for accurate diagnosis and health monitoring.
                    </p>
                    <a class="btn btn-light px-3" href="">Read More<i class="bi bi-chevron-double-right ms-1"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="service-item">
                    <div class="icon-box-primary mb-4">
                        <i class="bi bi-clipboard2-pulse text-dark"></i>
                    </div>
                    <h5 class="mb-3">Fever Profile Tests</h5>
                    <p class="mb-4">
                        Comprehensive fever screening to identify infections and related conditions.
                    </p>
                    <a class="btn btn-light px-3" href="">Read More<i class="bi bi-chevron-double-right ms-1"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                <div class="service-item">
                    <div class="icon-box-primary mb-4">
                        <i class="bi bi-file-medical text-dark"></i>
                    </div>
                    <h5 class="mb-3">Allergy Tests</h5>
                    <p class="mb-4">
                        Reliable allergy testing to identify triggers and support effective treatment plans.
                    </p>
                    <a class="btn btn-light px-3" href="">Read More<i class="bi bi-chevron-double-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>
<!--======= Service End ============-->



<!-- ======== Appointment Start ======== -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="row g-5">

            <!-- Left Content -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <h1 class="display-6 mb-4">Book an Appointment for Trusted Medical Care</h1>

                <p>
                    We provide quality healthcare services with experienced doctors, modern facilities, and accurate diagnostics.
                    Our team is committed to ensuring safe treatment, fast support, and a comfortable patient experience.
                </p>

                <p class="mb-4">
                    Need urgent help? Our emergency support is available 24/7. For routine consultations, please book an appointment online.
                </p>

                <div class="d-flex align-items-start wow fadeIn" data-wow-delay="0.3s">
                    <div class="icon-box-primary">
                        <i class="bi bi-geo-alt text-dark fs-1"></i>
                    </div>
                    <div class="ms-3">
                        <h5>HealthLine Diagnostic</h5>
                        <span>Dhaka, Bangladesh</span>
                    </div>
                </div>

                <hr>

                <div class="d-flex align-items-start wow fadeIn" data-wow-delay="0.4s">
                    <div class="icon-box-primary">
                        <i class="bi bi-clock text-dark fs-1"></i>
                    </div>
                    <div class="ms-3">
                        <h5>Service Hours</h5>
                        <span>OPD: Sat–Thu 09:00 AM – 09:00 PM | Emergency: 24/7</span>
                    </div>
                </div>

                <hr>

                <div class="d-flex align-items-start wow fadeIn" data-wow-delay="0.5s">
                    <div class="icon-box-primary">
                        <i class="bi bi-telephone text-dark fs-1"></i>
                    </div>
                    <div class="ms-3">
                        <h5>Hotline</h5>
                        <a href="tel:+8801305960730" class="text-decoration-none">+880 1305960730</a>
                    </div>
                </div>
            </div>

            <!-- Right Image (Replace Form) -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                <h2 class="mb-4">Online Appointment</h2>
                <div class="appointment-image-wrap">
                  <img
                    src="img/appointment-img.jpg" alt="Book Appointment" class="appointment-image"/>
                  <a href="appointment.php" class="appointment-btn">
                    Appointment
                  </a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ======== Appointment End ======== -->




<!-- ======Team Start========= -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="row g-5">

            <!-- Section Intro -->
            <div class="col-lg-4 wow slideInUp" data-wow-delay="0.1s">
                <div class="section-title bg-light rounded h-100 p-5">
                    <h5 class="position-relative d-inline-block text-primary text-uppercase">Our Medical Team</h5>
                    <h1 class="display-6 mb-4">Meet Our Experienced & Caring Doctors</h1>
                    <p class="mb-4">
                        Our specialists provide trusted consultation, accurate diagnosis, and compassionate treatment to ensure the best care for every patient.
                    </p>
                    <a href="appointment.html" class="btn btn-primary py-3 px-5">Book Appointment</a>
                </div>
            </div>

            <!-- Doctor 1 -->
            <div class="col-lg-4 wow slideInUp" data-wow-delay="0.3s">
                <div class="team-item">
                    <div class="position-relative rounded-top" style="z-index: 1;">
                        <img class="img-fluid rounded-top w-100" src="img/team-1.jpg" alt="Doctor">
                        <div class="position-absolute top-100 start-50 translate-middle bg-light rounded p-2 d-flex">
                            <a class="btn btn-primary btn-square m-1" href="#"><i class="fab fa-facebook-f fw-normal"></i></a>
                            <a class="btn btn-primary btn-square m-1" href="#"><i class="fab fa-linkedin-in fw-normal"></i></a>
                            <a class="btn btn-primary btn-square m-1" href="#"><i class="fab fa-instagram fw-normal"></i></a>
                        </div>
                    </div>
                    <div class="team-text position-relative bg-light text-center rounded-bottom p-4 pt-5">
                        <h4 class="mb-2">Dr. Ahsan Rahman</h4>
                        <p class="text-primary mb-0">Medicine Specialist (MBBS, FCPS)</p>
                    </div>
                </div>
            </div>

            <!-- Doctor 2 -->
            <div class="col-lg-4 wow slideInUp" data-wow-delay="0.6s">
                <div class="team-item">
                    <div class="position-relative rounded-top" style="z-index: 1;">
                        <img class="img-fluid rounded-top w-100" src="img/team-2.jpg" alt="Doctor">
                        <div class="position-absolute top-100 start-50 translate-middle bg-light rounded p-2 d-flex">
                            <a class="btn btn-primary btn-square m-1" href="#"><i class="fab fa-facebook-f fw-normal"></i></a>
                            <a class="btn btn-primary btn-square m-1" href="#"><i class="fab fa-linkedin-in fw-normal"></i></a>
                            <a class="btn btn-primary btn-square m-1" href="#"><i class="fab fa-instagram fw-normal"></i></a>
                        </div>
                    </div>
                    <div class="team-text position-relative bg-light text-center rounded-bottom p-4 pt-5">
                        <h4 class="mb-2">Dr. Nusrat Jahan</h4>
                        <p class="text-primary mb-0">Gynecology & Obstetrics (MBBS, MS)</p>
                    </div>
                </div>
            </div>

            <!-- Doctor 3 -->
            <div class="col-lg-4 wow slideInUp" data-wow-delay="0.1s">
                <div class="team-item">
                    <div class="position-relative rounded-top" style="z-index: 1;">
                        <img class="img-fluid rounded-top w-100" src="img/team-3.jpg" alt="Doctor">
                        <div class="position-absolute top-100 start-50 translate-middle bg-light rounded p-2 d-flex">
                            <a class="btn btn-primary btn-square m-1" href="#"><i class="fab fa-facebook-f fw-normal"></i></a>
                            <a class="btn btn-primary btn-square m-1" href="#"><i class="fab fa-linkedin-in fw-normal"></i></a>
                            <a class="btn btn-primary btn-square m-1" href="#"><i class="fab fa-instagram fw-normal"></i></a>
                        </div>
                    </div>
                    <div class="team-text position-relative bg-light text-center rounded-bottom p-4 pt-5">
                        <h4 class="mb-2">Dr. Sayeed Ahmed</h4>
                        <p class="text-primary mb-0">Cardiology Specialist (MBBS, MD)</p>
                    </div>
                </div>
            </div>

            <!-- Doctor 4 -->
            <div class="col-lg-4 wow slideInUp" data-wow-delay="0.3s">
                <div class="team-item">
                    <div class="position-relative rounded-top" style="z-index: 1;">
                        <img class="img-fluid rounded-top w-100" src="img/team-4.jpg" alt="Doctor">
                        <div class="position-absolute top-100 start-50 translate-middle bg-light rounded p-2 d-flex">
                            <a class="btn btn-primary btn-square m-1" href="#"><i class="fab fa-facebook-f fw-normal"></i></a>
                            <a class="btn btn-primary btn-square m-1" href="#"><i class="fab fa-linkedin-in fw-normal"></i></a>
                            <a class="btn btn-primary btn-square m-1" href="#"><i class="fab fa-instagram fw-normal"></i></a>
                        </div>
                    </div>
                    <div class="team-text position-relative bg-light text-center rounded-bottom p-4 pt-5">
                        <h4 class="mb-2">Dr. Farzana Islam</h4>
                        <p class="text-primary mb-0">Pediatrics Specialist (MBBS, DCH)</p>
                    </div>
                </div>
            </div>

            <!-- Doctor 5 -->
            <div class="col-lg-4 wow slideInUp" data-wow-delay="0.6s">
                <div class="team-item">
                    <div class="position-relative rounded-top" style="z-index: 1;">
                        <img class="img-fluid rounded-top w-100" src="img/team-5.jpg" alt="Doctor">
                        <div class="position-absolute top-100 start-50 translate-middle bg-light rounded p-2 d-flex">
                            <a class="btn btn-primary btn-square m-1" href="#"><i class="fab fa-facebook-f fw-normal"></i></a>
                            <a class="btn btn-primary btn-square m-1" href="#"><i class="fab fa-linkedin-in fw-normal"></i></a>
                            <a class="btn btn-primary btn-square m-1" href="#"><i class="fab fa-instagram fw-normal"></i></a>
                        </div>
                    </div>
                    <div class="team-text position-relative bg-light text-center rounded-bottom p-4 pt-5">
                        <h4 class="mb-2">Dr. Mehedi Hasan</h4>
                        <p class="text-primary mb-0">Orthopedic Specialist (MBBS, MS)</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- ==========Team End=============== -->



<!-- ========Search Start============= -->
<div class="container-fluid bg-primary my-5 py-5">
    <div class="container py-5">
        <div class="text-center mx-auto mb-5" style="max-width: 520px;">
            <h5 class="d-inline-block text-white text-uppercase border-bottom border-5">
                Find a Doctor
            </h5>
            <h1 class="display-4 text-white mb-3">Find the Right Specialist</h1>
            <p class="text-white fw-normal mb-0">
                Search by department or doctor name to book your appointment quickly and easily.
            </p>
        </div>

        <div class="mx-auto" style="width: 100%; max-width: 650px;">
            <form class="input-group" action="search.php" method="get"> <!-- Change action to search.php -->
                <select class="form-select border-0 w-25" style="height: 60px;" name="dept">
                    <option value="" selected>Department</option>
                    <option value="medicine">Medicine</option>
                    <option value="cardiology">Cardiology</option>
                    <option value="gynecology">Gynecology</option>
                    <option value="pediatrics">Pediatrics</option>
                    <option value="orthopedics">Orthopedics</option>
                    <option value="ent">ENT</option>
                    <option value="dermatology">Dermatology</option>
                </select>

                <input type="text" class="form-control border-0 w-50" name="q"
                       placeholder="Doctor name / specialization (e.g., Cardiology)" style="height: 60px;">

                <button class="btn btn-dark border-0 w-25" style="height: 60px;" type="submit">
                    Search
                </button>
            </form>

            <small class="d-block text-center text-white-50 mt-3">
                Tip: Select a department and type a keyword like “Heart”, “Skin”, or “Child Specialist”.
            </small>
        </div>
    </div>
</div>
<!-- =============Search End ===================-->




    <!-- ======== Blog Start =========== -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 500px;">
                <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Blog Post</h5>
                <h1 class="display-4">Our Latest Medical Blog Posts</h1>
            </div>
            <div class="row g-5">
                <?php 
                $query = "SELECT b.*, u.fullName, u.profile_picture_url 
                          FROM blogs b
                          JOIN writers w ON b.author_id = w.id
                          JOIN users u ON w.user_id = u.id";
                $result = $connection->query($query); 
                while($row = $result->fetch_assoc()){
                ?> 
                <div class="col-xl-4 col-lg-6">
                    <div class="bg-light rounded overflow-hidden">
                        <!-- Displaying Image -->
                        <img class="img-fluid w-100" src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="Blog Image">
                        <div class="p-4">
                            <!-- Displaying Title -->
                            <a class="h3 d-block mb-3" href=""><?php echo htmlspecialchars($row['title']); ?></a>
                            <!-- Displaying Description -->
                            <p class="m-0"><?php echo htmlspecialchars($row['description']); ?></p>
                        </div>
                        <div class="d-flex justify-content-between border-top p-4">
                            <div class="d-flex align-items-center">
                                <!-- Displaying Profile Picture -->
                                <img class="rounded-circle me-2" src="<?php echo htmlspecialchars($row['profile_picture_url']); ?>" width="25" height="25" alt="Author Image">
                                <!-- Displaying Full Name -->
                                <small><?php echo htmlspecialchars($row['fullName']); ?></small>
                            </div>
                            <div class="d-flex align-items-center">
                                <!-- Displaying View Count -->
                                <small class="ms-3"><i class="far fa-eye text-primary me-1"></i><?php echo htmlspecialchars($row['view_count']); ?></small>
                                <!-- Displaying Comment Count -->
                                <small class="ms-3"><i class="far fa-comment text-primary me-1"></i><?php echo htmlspecialchars($row['comment_count']); ?></small>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
    <!--========== Blog End =============-->


    <!--===== Footer Start==== -->
    <?php require_once 'footer.php'; ?>
    <!--===== Footer End =====-->

    <!--======== Copyright Start======= -->
    <?php require_once 'copyright.php'; ?>
    <!--======== Copyright End =====-->

    <!-- Back to Top -->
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


<script>
  document.getElementById("year").textContent = new Date().getFullYear();
</script>
</body>

</html>