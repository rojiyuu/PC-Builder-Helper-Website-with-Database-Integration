<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Get data from the form
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // If you add a username field to register.html
    // $username = isset($_POST['username']) ? $_POST['username'] : null;

    // 2. Validate input
    if (empty($full_name) || empty($email) || empty($password) || empty($confirm_password)) {
        echo "<script>alert('Please fill in all fields.'); window.location.href='register.html';</script>";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format.'); window.location.href='register.html';</script>";
        exit;
    }

    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match.'); window.location.href='register.html';</script>";
        exit;
    }

    // 3. Connect to the database
    $servername = "localhost";
    $db_username = "root";
    $db_password = "";
    $dbname = "project";

    $conn = new mysqli($servername, $db_username, $db_password, $dbname);
    if ($conn->connect_error) {
        die("Connection Failed: " . $conn->connect_error);
    }

    // 4. Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "<script>alert('Email already registered.'); window.location.href='register.html';</script>";
        $stmt->close();
        $conn->close();
        exit;
    }
    $stmt->close();

    // 5. Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 6. Insert new user into the database
    // Adjust the INSERT statement based on whether you have a 'username' field to insert
    // If you have 'username', it would be:
    // $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, username) VALUES (?, ?, ?, ?)");
    // $stmt->bind_param("ssss", $full_name, $email, $hashed_password, $username);

    // For now, assuming you only insert full_name, email, password, and username might be NULL or default
    $stmt = $conn->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $full_name, $email, $hashed_password);

    if ($stmt->execute()) {
        echo "<script>alert('Registration successful! You can now log in.'); window.location.href='login.html';</script>";
    } else {
        echo "<script>alert('Error during registration: " . $stmt->error . "'); window.location.href='register.html';</script>";
    }

    // 7. Close statement and connection
    $stmt->close();
    $conn->close();

} else {
    // If accessed directly without POST request
    header('Location: register.html');
    exit;
}
?>