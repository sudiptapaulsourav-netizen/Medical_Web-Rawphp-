<?php
require_once "dbconnection.php";

// Start the session to check if the user is logged in
session_start();

$success = "";
$error = "";

// Check if the user is logged in
if (!isset($_SESSION['loggedIn'])) {
    // If the user is not logged in, redirect them to the login page
    header("Location: login.php");
    exit();
}

function clean($v) {
    return trim(htmlspecialchars($v ?? "", ENT_QUOTES, 'UTF-8'));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name        = clean($_POST["name"] ?? "");
    $email       = clean($_POST["mail"] ?? ""); // optional
    $mobile      = clean($_POST["mobile"] ?? "");
    $service     = clean($_POST["service"] ?? "");
    $date        = clean($_POST["date"] ?? "");
    $time        = clean($_POST["time"] ?? "");
    $patientType = clean($_POST["patientType"] ?? "");
    $message     = clean($_POST["message"] ?? "");

    // Required fields (email optional)
    if ($name === "" || $mobile === "" || $service === "" || $date === "" || $time === "" || $patientType === "") {
        $error = "Please fill in all required fields.";
    } elseif ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address.";
    } else {
        $stmt = $connection->prepare(
            "INSERT INTO appointments
            (name, email, mobile, service, preferred_date, preferred_time, patient_type, message)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );

        if (!$stmt) {
            $error = "Prepare failed: " . $connection->error;
        } else {
            $stmt->bind_param(
                "ssssssss",
                $name,
                $email,
                $mobile,
                $service,
                $date,
                $time,
                $patientType,
                $message
            );

            if ($stmt->execute()) {
                $success = "Appointment submitted successfully!";
                // Optional: clear POST values after success
                $_POST = [];
            } else {
                $error = "Something went wrong. Please try again.";
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>||HealthLine Diagnostic ||APPOINTMENT PAGE</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <link href="img/favicon.ico" rel="icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Red+Rose:wght@600;700&display=swap" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css">

    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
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
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center py-5 mt-4">
            <h1 class="display-2 text-white mb-3 animated slideInDown">Appointment</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item" aria-current="page">Appointment</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- Appointment Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row g-5">

                <!-- Left content -->
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <h1 class="display-6 mb-4">We Ensure You Will Always Get The Best Result</h1>
                    <p>Trusted medical & diagnostic services with modern facilities and experienced professionals.</p>

                    <div class="d-flex align-items-start wow fadeIn" data-wow-delay="0.3s">
                        <div class="icon-box-primary">
                            <i class="bi bi-geo-alt text-dark fs-1"></i>
                        </div>
                        <div class="ms-3">
                            <h5>Office Address</h5>
                            <span>Dhaka, Bangladesh</span>
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex align-items-start wow fadeIn" data-wow-delay="0.4s">
                        <div class="icon-box-primary">
                            <i class="bi bi-clock text-dark fs-1"></i>
                        </div>
                        <div class="ms-3">
                            <h5>Office Time</h5>
                            <span>Emergency Service Available 24/7</span>
                        </div>
                    </div>
                </div>

                <!-- Right form -->
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                    <h2 class="mb-4">Online Appointment</h2>

                    <?php if ($success): ?>
                        <div class="alert alert-success"><?= $success ?></div>
                    <?php elseif ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>

                    <form action="appointment.php" method="post">
                        <div class="row g-3">

                            <div class="col-sm-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" name="name" id="name" placeholder="Your Name"
                                           value="<?= clean($_POST['name'] ?? '') ?>" required>
                                    <label for="name">Full Name</label>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-floating">
                                    <input type="tel" class="form-control" name="mobile" id="mobile" placeholder="Your Mobile"
                                           value="<?= clean($_POST['mobile'] ?? '') ?>" required>
                                    <label for="mobile">Mobile Number</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="email" class="form-control" name="mail" id="mail" placeholder="Your Email (Optional)"
                                           value="<?= clean($_POST['mail'] ?? '') ?>">
                                    <label for="mail">Email (Optional)</label>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-floating">
                                    <select class="form-select" name="service" id="service" required>
                                        <option value="" disabled <?= empty($_POST['service']) ? 'selected' : '' ?>>Choose a Service</option>
                                        <?php
                                        $services = [
                                            "Doctor Consultation",
                                            "Pathology Testing",
                                            "Microbiology Tests",
                                            "Biochemistry Tests",
                                            "Histopathology Tests",
                                            "Blood Tests",
                                            "Urine Analysis",
                                            "Allergy Tests"
                                        ];
                                        $selectedService = clean($_POST['service'] ?? '');
                                        foreach ($services as $s) {
                                            $sel = ($selectedService === $s) ? 'selected' : '';
                                            echo "<option value=\"".htmlspecialchars($s, ENT_QUOTES)."\" $sel>$s</option>";
                                        }
                                        ?>
                                    </select>
                                    <label for="service">Service</label>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-floating">
                                    <input type="date" class="form-control" name="date" id="date"
                                           value="<?= clean($_POST['date'] ?? '') ?>" required>
                                    <label for="date">Preferred Date</label>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-floating">
                                    <input type="time" class="form-control" name="time" id="time"
                                           value="<?= clean($_POST['time'] ?? '') ?>" required>
                                    <label for="time">Preferred Time</label>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-floating">
                                    <select class="form-select" name="patientType" id="patientType" required>
                                        <option value="" disabled <?= empty($_POST['patientType']) ? 'selected' : '' ?>>Patient Type</option>
                                        <option value="New Patient" <?= (clean($_POST['patientType'] ?? '') === "New Patient") ? 'selected' : '' ?>>New Patient</option>
                                        <option value="Existing Patient" <?= (clean($_POST['patientType'] ?? '') === "Existing Patient") ? 'selected' : '' ?>>Existing Patient</option>
                                    </select>
                                    <label for="patientType">Patient Type</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" name="message" placeholder="Leave a message here" id="message"
                                              style="height: 130px"><?= clean($_POST['message'] ?? '') ?></textarea>
                                    <label for="message">Brief Message (Optional)</label>
                                </div>
                            </div>

                            <div class="col-12 text-center">
                                <button class="btn btn-primary w-100 py-3" type="submit">
                                    Confirm Appointment
                                </button>
                                <small class="d-block mt-2 text-muted">
                                    By submitting, you agree that our team may contact you for confirmation.
                                </small>
                            </div>

                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
    <!-- Appointment End -->


    <!--===== Footer Start==== -->
    <?php require_once 'footer.php'; ?>
    <!--===== Footer End =====-->

    <!--======== Copyright Start======= -->
    <?php require_once 'copyright.php'; ?>
    <!--======== Copyright End =====-->



    <!-- JS -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
