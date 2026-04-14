<?php
session_start();
include('../includes/db.php');

$error = "";
$success = "";

// Master Receptionist Credentials
$MASTER_ID = "admin@receptionist.com";
$MASTER_PASSWORD = "Receptionist@2026";

// Handle login
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check against master credentials first
    if ($email === $MASTER_ID && $password === $MASTER_PASSWORD) {
        $_SESSION['receptionist_id'] = 0; // Master ID
        $_SESSION['receptionist_name'] = 'Admin Receptionist';
        $_SESSION['receptionist_email'] = $MASTER_ID;
        header("Location: dashboard.php");
        exit();
    } else {
        // Then check in database for other receptionists
        $sql = "SELECT id, name, email, password FROM receptionists WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password'])) {
                $_SESSION['receptionist_id'] = $row['id'];
                $_SESSION['receptionist_name'] = $row['name'];
                $_SESSION['receptionist_email'] = $row['email'];
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid email or password!";
            }
        } else {
            $error = "Invalid email or password!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receptionist Login - Doctor Appointment System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <div class="form-container" style="max-width: 600px;">
            <a href="../index.html" style="color: #667eea; text-decoration: none; font-weight: 600;">← Back Home</a>

            <!-- Login Form -->
            <div id="loginForm">
                <h1>🎤 Receptionist Login</h1>
                <p style="color: #7f8c8d; text-align: center; font-size: 0.9rem; margin-bottom: 1.5rem;">
                    Only authorized receptionists can access this portal
                </p>

                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="email">Email / ID:</label>
                        <input type="email" id="email" name="email" placeholder="Enter your receptionist email" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password:</label>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    </div>

                    <button type="submit" name="login" class="submit-btn">Login</button>
                </form>

                <div class="link-container">
                    <p style="color: #7f8c8d; font-size: 0.9rem;">
                        Don't have credentials? Contact your administrator.
                    </p>
                </div>
            </div>

            <!-- Info Box -->
            <div style="background: #f0f4ff; border-left: 4px solid #667eea; padding: 1.5rem; border-radius: 5px; margin-top: 2rem;">
                <p style="color: #2c3e50; font-weight: 600; margin-bottom: 0.5rem;">ℹ️ Master Login Available</p>
                <p style="color: #555; font-size: 0.9rem; margin: 0;">
                    For testing purposes, use the master credentials provided by your administrator.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
