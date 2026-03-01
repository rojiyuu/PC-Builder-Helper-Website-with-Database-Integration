<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //  Get data from the form
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Validate input
    if (empty($email) || empty($password)) {
        echo "<script>alert('Please fill in all fields.'); window.location.href='login.html';</script>";
        exit;
    }

    // Connect to the database
    $servername = "localhost";
    $db_username = "root"; // This is for the database connection user
    $db_password = "";
    $dbname = "project";

    $conn = new mysqli($servername, $db_username, $db_password, $dbname);
    if ($conn->connect_error) {
        die("Connection Failed: " . $conn->connect_error);
    }

    // Prepare and execute the SQL query to fetch user data Fetch id, full_name, email, password, and username from the 'users' table
    $stmt = $conn->prepare("SELECT id, full_name, email, password, username FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result(); // Store result to check num_rows
    $stmt->bind_result($id, $db_full_name, $db_email, $hashed_password, $db_username); // Bind results to variables
    $stmt->fetch(); // Fetch the results

    //  Verify user and password
    if ($stmt->num_rows == 1 && password_verify($password, $hashed_password)) {
        // Login successful
        $_SESSION['id'] = $id;
        $_SESSION['full_name'] = $db_full_name;
        $_SESSION['email'] = $db_email;
        $_SESSION['username'] = $db_username;

        echo "<script>alert('Login successful!'); window.location.href='profiles.php';</script>";
        exit; //  exit after header redirect
    } else {
        // Invalid credentials
        echo "<script>alert('Invalid email or password.'); window.location.href='login.html';</script>";
        exit; // exit after header redirect
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();

} else {
    // If accessed directly without POST request
    header('Location: login.html');
    exit;
}
?>