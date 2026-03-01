<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['id'])) { //
    // If not logged in, redirect them to the login page
    header('Location: login.html'); //
    exit;
}

// User is logged in, retrieve their information from session
$user_id = $_SESSION['id']; //
$full_name = htmlspecialchars($_SESSION['full_name']); //
$email = htmlspecialchars($_SESSION['email']);       //
$username = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'N/A'; //

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - PC Crafts</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/profiles.css"> 
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="shortcut icon" href="img/fav-icon.png" type="image/x-icon">

    </head>
<body>
    <header>
        <div class="nav container">
            <a href="home.php" class="logo">PC Crafts</a>
            <div class="navbar">
                <a href="home.php" class="nav-link">Home</a>
                <a href="builds.php" class="nav-link">Builds</a>
                <a href="articles.php" class="nav-link">Articles</a>
                <a href="guides.php" class="nav-link">Guides</a>
                <a href="builds.php" class="nav-link">Builds</a>
            </div>
            <div class="nav-icons">
                <?php if (isset($_SESSION['id'])): ?>
                    <a href="profiles.php" class="nav-link">
                        <i class='bx bxs-user-circle'></i>
                    </a>
                    <a href="logout.php" class="nav-link">Logout</a>
                <?php else: ?>
                    <a href="login.html" class="nav-link">Login</a>
                    <a href="register.html" class="nav-link">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <div class="profile-container">
        <h1>Welcome, <?php echo $full_name; ?>!</h1>

        <div class="profile-info">
            <label>User ID:</label>
            <p><?php echo $user_id; ?></p>

            <label>Full Name:</label>
            <p><?php echo $full_name; ?></p>

            <label>Email:</label>
            <p><?php echo $email; ?></p>

            <label>Username:</label>
            <p><?php echo $username; ?></p>
        </div>

          <div class="profile-actions">
            <a href="edit_profile.php" class="btn">Edit Profile</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <script src="js/main.js"></script>
</body>
</html>