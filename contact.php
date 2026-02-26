<?php
// contact.php  ✅ Raw PHP + MySQL (mysqli) + Your Full Contact Page

require_once "dbconnection.php"; // আপনার DB connection file (mysqli_connect)

// Bangla/emoji safe (recommended)
mysqli_set_charset($connection, "utf8mb4");

// helper
function clean($v) { return trim($v ?? ""); }

$errors = [];
$success = false;

// ✅ Form submit handle
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name    = clean($_POST["name"] ?? "");
    $email   = clean($_POST["email"] ?? "");
    $subject = clean($_POST["subject"] ?? "");
    $message = clean($_POST["message"] ?? "");
    $ip      = $_SERVER["REMOTE_ADDR"] ?? "";

    // validation
    if ($name === "") $errors[] = "Name is required.";
    if ($subject === "") $errors[] = "Subject is required.";
    if ($message === "") $errors[] = "Message is required.";
    if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email address.";

    if (empty($errors)) {
        // ✅ Table name: contact_messages
        // Columns: id, name, email, subject, message, ip_address, created_at
        $sql = "INSERT INTO contact_messages (name, email, subject, message, ip_address) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($connection, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $subject, $message, $ip);
            $ok = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            if ($ok) {
                header("Location: contact.php?success=1");
                exit;
            } else {
                $errors[] = "Database insert failed: " . mysqli_error($connection);
            }
        } else {
            $errors[] = "Prepare failed: " . mysqli_error($connection);
        }
    }
}

if (isset($_GET["success"]) && $_GET["success"] == "1") {
    $success = true;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">

    <!-- ✅ SEO Title -->
    <title>||HealthLine Diagnostic||CONTACT PAGE</title>

    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- ✅ SEO Meta -->
    <meta name="keywords"
        content="HealthLine Diagnostic, Diagnostic Center Dhaka, Medical Test Dhaka, Pathology Lab Bangladesh, Blood Test, Urine Test, Biochemistry, Microbiology">
    <meta name="description"
        content="HealthLine Diagnostic provides reliable medical and diagnostic services in Dhaka with modern facilities and expert professionals.">

    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Red+Rose:wght@600;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

    <!-- ✅ Email truncate helper -->
    <style>
        .truncate-email {
            max-width: 260px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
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


    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center py-5 mt-4">
            <h1 class="display-2 text-white mb-3 animated slideInDown">Contact</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item" aria-current="page">Contact</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- Contact Start -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <h1 class="display-6 mb-3">Have Any Questions? Contact HealthLine Diagnostic</h1>
                <p class="mb-5">
                    We are here to assist you with diagnostic services, test information, and appointments.
                    Feel free to contact us anytime.
                </p>
            </div>

            <div class="row contact-info position-relative g-0 mb-5">
                <div class="col-lg-6">
                    <a href="tel:01305960730" class="d-flex justify-content-lg-center bg-primary p-4">
                        <div class="icon-box-light flex-shrink-0">
                            <i class="bi bi-phone text-dark"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="text-white">Call Us</h5>
                            <h2 class="text-white mb-0">01305-960730</h2>
                        </div>
                    </a>
                </div>

                <div class="col-lg-6">
                    <a href="mailto:healthlinediagnostic@gmail.com" class="d-flex justify-content-lg-center bg-primary p-4">
                        <div class="icon-box-light flex-shrink-0">
                            <i class="bi bi-envelope text-dark"></i>
                        </div>
                        <div class="ms-3" style="max-width: 320px;">
                            <h5 class="text-white">Mail Us</h5>
                            <h6 class="text-white mb-0 truncate-email">healthlinediagnostic@gmail.com</h6>
                        </div>
                    </a>
                </div>
            </div>

            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <h4 class="mb-4">Send us a message</h4>

                    <!-- ✅ Alerts -->
                    <?php if ($success): ?>
                        <div class="alert alert-success">✅ Message sent successfully! We will contact you soon.</div>
                    <?php endif; ?>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <strong>❌ Please fix the following:</strong>
                            <ul class="mb-0">
                                <?php foreach ($errors as $e): ?>
                                    <li><?php echo htmlspecialchars($e); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- ✅ RAW PHP backend connected -->
                    <form action="contact.php" method="post">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Your Name" required
                                        value="<?php echo isset($name) ? htmlspecialchars($name) : ""; ?>">
                                    <label for="name">Your Name</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Your Email"
                                        value="<?php echo isset($email) ? htmlspecialchars($email) : ""; ?>">
                                    <label for="email">Your Email (Optional)</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject" required
                                        value="<?php echo isset($subject) ? htmlspecialchars($subject) : ""; ?>">
                                    <label for="subject">Subject</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" placeholder="Leave a message here" id="message" name="message"
                                        style="height: 200px" required><?php echo isset($message) ? htmlspecialchars($message) : ""; ?></textarea>
                                    <label for="message">Message</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <button class="btn btn-primary py-3 px-5" type="submit">Send Message</button>
                                <small class="d-block mt-2 text-muted">We will contact you as soon as possible.</small>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                    <iframe class="w-100 h-100"
                        src="https://www.google.com/maps?q=Dhaka,Bangladesh&output=embed" frameborder="0"
                        style="min-height: 300px; border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->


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

    <!-- ✅ Year Auto -->
    <script>
        document.getElementById("year").textContent = new Date().getFullYear();
    </script>
</body>

</html>
