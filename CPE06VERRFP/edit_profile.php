<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

// Check if the user is logged in
if (!isset($_SESSION['id'])) {
    header('Location: login.html');
    exit;
}

// Database connection details
$servername = "localhost";
$db_username = "root";
$db_password = "";
$dbname = "project";

$conn = new mysqli($servername, $db_username, $db_password, $dbname);
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$user_id = $_SESSION['id'];
$message = ''; // To store success/error messages

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // --- Process Profile Update (Full Name & Email) ---
    $new_full_name = trim($_POST['full_name']);
    $new_email = trim($_POST['email']);

    // Basic validation for profile fields
    if (empty($new_full_name) || empty($new_email)) {
        $message .= '<div style="color: red; text-align: center; margin-bottom: 15px;">Please fill in all fields for profile update.</div>';
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $message .= '<div style="color: red; text-align: center; margin-bottom: 15px;">Invalid email format.</div>';
    } else {
        // Check if the new email already exists for another user
        $stmt_email_check = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt_email_check->bind_param("si", $new_email, $user_id);
        $stmt_email_check->execute();
        $stmt_email_check->store_result();

        if ($stmt_email_check->num_rows > 0) {
            $message .= '<div style="color: red; text-align: center; margin-bottom: 15px;">Email already taken by another user.</div>';
        } else {
            // Update user's full_name and email in the database
            $stmt_profile_update = $conn->prepare("UPDATE users SET full_name = ?, email = ? WHERE id = ?");
            $stmt_profile_update->bind_param("ssi", $new_full_name, $new_email, $user_id);

            if ($stmt_profile_update->execute()) {
                // Update session variables to reflect changes
                $_SESSION['full_name'] = $new_full_name;
                $_SESSION['email'] = $new_email;
                $message .= '<div style="color: green; text-align: center; margin-bottom: 15px;">Profile updated successfully!</div>';
            } else {
                $message .= '<div style="color: red; text-align: center; margin-bottom: 15px;">Error updating profile: ' . $stmt_profile_update->error . '</div>';
            }
            $stmt_profile_update->close();
        }
        $stmt_email_check->close();
    }

    // --- Password Change Logic (within the same POST block) ---
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_new_password = $_POST['confirm_new_password'];

    // Only proceed if any password field is filled
    if (!empty($current_password) || !empty($new_password) || !empty($confirm_new_password)) {
        // If one is filled, all must be filled
        if (empty($current_password) || empty($new_password) || empty($confirm_new_password)) {
            $message .= '<div style="color: red; text-align: center; margin-bottom: 15px;">To change password, all password fields must be filled.</div>';
        } elseif ($new_password !== $confirm_new_password) {
            $message .= '<div style="color: red; text-align: center; margin-bottom: 15px;">New passwords do not match.</div>';
        } else {
            // Re-connect to the database if the previous connection was closed (good practice if it was closed)
            // Or ensure $conn is still open if you kept it open for the entire POST block
            // NOTE: If $conn is still open from the profile update, you can reuse it.
            // For safety, I'll use a new connection here, but if your logic ensures $conn is open, you can remove this.
            $conn_pw = new mysqli($servername, $db_username, $db_password, $dbname);
            if ($conn_pw->connect_error) {
                die("Connection Failed: " . $conn_pw->connect_error);
            }

            // Verify current password
            $stmt_pw_verify = $conn_pw->prepare("SELECT password FROM users WHERE id = ?");
            $stmt_pw_verify->bind_param("i", $user_id);
            $stmt_pw_verify->execute();
            $stmt_pw_verify->bind_result($hashed_current_db_password);
            $stmt_pw_verify->fetch();
            $stmt_pw_verify->close();

            if (password_verify($current_password, $hashed_current_db_password)) {
                // Hash new password
                $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT);

                // Update password in the database
                $stmt_update_pw = $conn_pw->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt_update_pw->bind_param("si", $hashed_new_password, $user_id);

                if ($stmt_update_pw->execute()) {
                    $message .= '<div style="color: green; text-align: center; margin-bottom: 15px;">Password updated successfully!</div>';
                    // You might want to log out the user after password change for security
                    // session_unset();
                    // session_destroy();
                    // header('Location: login.html?pw_changed=true');
                    // exit;
                } else {
                    $message .= '<div style="color: red; text-align: center; margin-bottom: 15px;">Error updating password: ' . $stmt_update_pw->error . '</div>';
                }
                $stmt_update_pw->close();
            } else {
                $message .= '<div style="color: red; text-align: center; margin-bottom: 15px;">Incorrect current password.</div>';
            }
            $conn_pw->close(); // Close the password connection
        }
    }
}

// Fetch current user data to pre-fill the form (done after potential updates)
$stmt_fetch = $conn->prepare("SELECT full_name, email, username FROM users WHERE id = ?");
$stmt_fetch->bind_param("i", $user_id);
$stmt_fetch->execute();
$stmt_fetch->bind_result($current_full_name, $current_email, $current_username);
$stmt_fetch->fetch();
$stmt_fetch->close();
$conn->close(); // Close main connection after fetching data
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - PC Crafts</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/registration.css">
    <link rel="stylesheet" href="css/profiles.css"> <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="shortcut icon" href="img/fav-icon.png" type="image/x-icon">
</head>
<body>
    <header>
        <div class="nav container">
            <a href="home.php" class="logo">PC Crafts</a>
            <div class="navbar">
                <a href="home.php" class="nav-link">Home</a>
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

    <div class="wrapper">
        <form action="edit_profile.php" method="POST">
            <h2>Edit Profile</h2>

            <?php echo $message; // Display success/error message here ?>

            <div class="input">
                <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($current_full_name); ?>" required placeholder=" " />
                <label for="full_name">Full Name</label>
            </div>

            <div class="input">
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($current_email); ?>" required placeholder=" " />
                <label for="email">Email Address</label>
            </div>

            <div class="password-change-section">
                <h3>Change Password <span style="font-size: 0.7em; color: #888;">(Optional)</span></h3>
                <p style="font-size: 0.9em; margin-bottom: 20px; text-align: center;">Leave blank if not changing password.</p>

                <div class="input">
                    <input type="password" id="current_password" name="current_password" placeholder=" " autocomplete="off" />
                    <label for="current_password">Current Password</label>
                </div>

                <div class="input">
                    <input type="password" id="new_password" name="new_password" placeholder=" " autocomplete="new-password" />
                    <label for="new_password">New Password</label>
                </div>

                <div class="input">
                    <input type="password" id="confirm_new_password" name="confirm_new_password" placeholder=" " autocomplete="new-password" />
                    <label for="confirm_new_password">Confirm New Password</label>
                </div>
            </div>
            <button type="submit">Update Profile</button>

            <div class="back-link">
                <p><a href="profiles.php">Back to Profile</a></p>
            </div>
        </form>
    </div>

    <script src="main.js"></script>
</body>
</html>