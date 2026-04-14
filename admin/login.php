<?php
session_start();
include('../includes/db.php');

$error = "";
$success = "";

// Master Admin Credentials
$MASTER_EMAIL = "admin@healthcare.com";
$MASTER_PASSWORD = "Admin@2026";

// Handle login
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check against master credentials
    if ($email === $MASTER_EMAIL && $password === $MASTER_PASSWORD) {
        $_SESSION['admin_id'] = 'master_admin';
        $_SESSION['admin_name'] = 'System Administrator';
        $_SESSION['admin_email'] = $MASTER_EMAIL;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Doctor Appointment System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <div class="form-container" style="max-width: 500px;">
            <a href="../index.html" style="color: #667eea; text-decoration: none; font-weight: 600;">← Back Home</a>

            <h1 style="color: #2c3e50; text-align: center; margin-bottom: 0.5rem;">👨‍💼 Admin Login</h1>
            <p style="color: #7f8c8d; text-align: center; font-size: 0.9rem; margin-bottom: 1.5rem;">
                Restricted access - Authorized administrators only
            </p>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">Admin Email:</label>
                    <input type="email" id="email" name="email" placeholder="Enter admin email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" placeholder="Enter password" required>
                </div>

                <button type="submit" name="login" class="submit-btn">Login</button>
            </form>

            <!-- Info Box -->
            <div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border-left: 4px solid #f5576c; padding: 1.5rem; border-radius: 5px; margin-top: 2rem;">
                <p style="font-weight: 600; margin-bottom: 0.5rem;">🔒 Restricted Access</p>
                <p style="font-size: 0.9rem; margin: 0;">
                    This is an administrative portal with full system access. Only authorized administrators can login.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
