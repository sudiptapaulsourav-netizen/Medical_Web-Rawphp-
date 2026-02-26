<?php
session_start();
require_once "dbconnection.php"; // Your DB connection file (mysqli_connect)

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Basic sanitization of input
    $email = mysqli_real_escape_string($connection, $email);
    
    // Query to check if the email exists in the database
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // If user exists, check password
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Verify the password using password_verify() for hashed passwords
        if (password_verify($password, $row['password'])) {
            $_SESSION['loggedIn'] = true;
            $_SESSION['email'] = $email;

            // Redirect to dashboard or protected page
            header("Location: index.php");
            exit;
        } else {
            // Invalid password
            echo "Invalid email or password!";
        }
    } else {
        // No user found
        echo "No user found with that email!";
    }
}
?>
