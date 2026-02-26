<?php
$host = "localhost";
$username = "root";
$password = "";
$databasename = "healthline_db";

$connection = new mysqli($host, $username, $password, $databasename);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

$connection->set_charset("utf8mb4");

$department  = $_GET['dept'] ?? '';
$searchQuery = $_GET['q'] ?? '';

$query = "SELECT * FROM doctors WHERE 1";

$params = [];
$types  = "";

if (!empty($department)) {
    $query .= " AND department = ?";
    $params[] = $department;
    $types .= "s";
}

if (!empty($searchQuery)) {
    $query .= " AND (name LIKE ? OR specialization LIKE ?)";
    $searchTerm = "%$searchQuery%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= "ss";
}

$stmt = $connection->prepare($query);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>HealthLine Diagnostic | Doctor Profile</title>
    <?php require_once 'link.php'; ?>
</head>

<body>

<?php require_once 'topbar.php'; ?>
<?php require_once 'brand.php'; ?>
<?php require_once 'navbar.php'; ?>

<div class="container-fluid page-header py-5 mb-5">
    <div class="container text-center py-5 mt-4">
        <h1 class="display-2 text-white">Doctor Profile</h1>
    </div>
</div>

<section class="doctor-profile py-5">
    <div class="container">

<?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>

        <div class="row mb-5 align-items-center">
            <div class="col-md-4 text-center">
                <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>"
                     class="img-fluid rounded-circle mb-4"
                     alt="Doctor Image">
            </div>

            <div class="col-md-8">
                <h2><?php echo htmlspecialchars($row['name']); ?></h2>
                <p class="text-muted">
                    Specialty: <?php echo htmlspecialchars($row['specialization']); ?>
                </p>

                <p><strong>Experience:</strong> <?php echo htmlspecialchars($row['experience']); ?> years</p>
                <p><strong>Education:</strong> <?php echo htmlspecialchars($row['education']); ?></p>
                <p><?php echo nl2br(htmlspecialchars($row['about'])); ?></p>

                <h5 class="mt-4">Follow Doctor</h5>

                <a href="<?php echo $row['facebook']; ?>" class="btn btn-outline-primary btn-sm" target="_blank">
                    <i class="bi bi-facebook"></i>
                </a>
                <a href="<?php echo $row['twitter']; ?>" class="btn btn-outline-info btn-sm" target="_blank">
                    <i class="bi bi-twitter"></i>
                </a>
                <a href="<?php echo $row['linkedin']; ?>" class="btn btn-outline-success btn-sm" target="_blank">
                    <i class="bi bi-linkedin"></i>
                </a>
                <a href="<?php echo $row['instagram']; ?>" class="btn btn-outline-danger btn-sm" target="_blank">
                    <i class="bi bi-instagram"></i>
                </a>

                <br><br>
                <a href="contact_doctor.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">
                    Contact Doctor
                </a>
            </div>
        </div>

    <?php endwhile; ?>
<?php else: ?>
    <p class="text-center text-danger">No doctors found.</p>
<?php endif; ?>

    </div>
</section>

<?php require_once 'footer.php'; ?>
<?php require_once 'copyright.php'; ?>

<script src="js/main.js"></script>
</body>
</html>

<?php
$stmt->close();
$connection->close();
?>
