<?php
// Include the database connection
require_once 'dbconnection.php';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $fullName = $_POST['fullName'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $phone = $_POST['phone'];

    // Validate the data (basic validation)
    if (empty($fullName) || empty($email) || empty($password) || empty($confirmPassword) || empty($phone)) {
        echo "All fields are required!";
        exit();
    }

    if ($password !== $confirmPassword) {
        echo "Passwords do not match!";
        exit();
    }

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Prepare the SQL query to insert data into the users table
    $sql = "INSERT INTO users (fullName, email, password, phone) VALUES (?, ?, ?, ?)";

    // Prepare statement
    if ($stmt = $connection->prepare($sql)) {
        // Bind parameters
        $stmt->bind_param("ssss", $fullName, $email, $hashedPassword, $phone);

        // Execute the statement
        if ($stmt->execute()) {
            echo "Registration successful!";
            // Redirect or show success message
            header("Location: login.php"); // redirect to login page after success
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "Error: " . $conn->error;
    }

    // Close the connection
    $connection->close();
}
?>
