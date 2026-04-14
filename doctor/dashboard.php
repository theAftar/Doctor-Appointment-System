<?php
session_start();
include('../includes/db.php');

// Check if doctor is logged in
if (!isset($_SESSION['doctor_id'])) {
    header("Location: login.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];
$error = "";
$success = "";

// Handle appointment status update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $appointment_id = $_POST['appointment_id'];
    $status = $_POST['status'];

    $sql = "UPDATE appointments SET status = ? WHERE id = ? AND doctor_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sii", $status, $appointment_id, $doctor_id);

    if ($stmt->execute()) {
        $success = "Appointment status updated successfully!";
    } else {
        $error = "Failed to update status! " . $stmt->error;
    }
}

// Get doctor's appointments
$appointments_sql = "SELECT a.id, a.appointment_date, a.appointment_time, a.reason, a.status, p.name as patient_name, p.phone, p.age 
                     FROM appointments a 
                     JOIN patients p ON a.patient_id = p.id 
                     WHERE a.doctor_id = ? 
                     ORDER BY a.appointment_date DESC";
$stmt = $conn->prepare($appointments_sql);
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$appointments_result = $stmt->get_result();

// Get doctor's info
$doc_sql = "SELECT name, specialization, experience, phone FROM doctors WHERE id = ?";
$doc_stmt = $conn->prepare($doc_sql);
$doc_stmt->bind_param("i", $doctor_id);
$doc_stmt->execute();
$doc_result = $doc_stmt->get_result();
$doctor_info = $doc_result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - Doctor Appointment System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <div class="dashboard">
            <div class="dashboard-header">
                <div>
                    <h1>Welcome, Dr. <?php echo $_SESSION['doctor_name']; ?>! 👨‍⚕️</h1>
                    <p style="color: #7f8c8d;">
                        <?php echo $doctor_info['specialization'] . " | " . $doctor_info['experience'] . " years experience"; ?>
                    </p>
                </div>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <!-- Doctor Info Section -->
            <div style="background: #f9f9f9; padding: 2rem; border-radius: 8px; margin-bottom: 2rem;">
                <h2 style="color: #2c3e50; margin-bottom: 1rem;">👨‍⚕️ Doctor Information</h2>
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 2rem;">
                    <div>
                        <p style="color: #7f8c8d; font-size: 0.9rem;">Specialization</p>
                        <p style="color: #2c3e50; font-weight: 600; font-size: 1.1rem;"><?php echo $doctor_info['specialization']; ?></p>
                    </div>
                    <div>
                        <p style="color: #7f8c8d; font-size: 0.9rem;">Experience</p>
                        <p style="color: #2c3e50; font-weight: 600; font-size: 1.1rem;"><?php echo $doctor_info['experience']; ?> years</p>
                    </div>
                    <div>
                        <p style="color: #7f8c8d; font-size: 0.9rem;">Phone</p>
                        <p style="color: #2c3e50; font-weight: 600; font-size: 1.1rem;"><?php echo $doctor_info['phone']; ?></p>
                    </div>
                </div>
            </div>

            <!-- Appointments Section -->
            <h2 style="color: #2c3e50; margin-bottom: 1rem;">📋 Appointment Requests</h2>
            
            <?php if ($appointments_result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Patient Name</th>
                            <th>Age</th>
                            <th>Phone</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($appointment = $appointments_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $appointment['patient_name']; ?></td>
                                <td><?php echo $appointment['age']; ?></td>
                                <td><?php echo $appointment['phone']; ?></td>
                                <td><?php echo date('F j, Y', strtotime($appointment['appointment_date'])); ?></td>
                                <td><?php echo date('g:i A', strtotime($appointment['appointment_time'])); ?></td>
                                <td><?php echo $appointment['reason']; ?></td>
                                <td>
                                    <span style="padding: 0.4rem 0.8rem; border-radius: 5px; 
                                    <?php if ($appointment['status'] == 'Confirmed'): ?>
                                        background-color: #d4edda; color: #155724;
                                    <?php elseif ($appointment['status'] == 'Pending'): ?>
                                        background-color: #fff3cd; color: #856404;
                                    <?php elseif ($appointment['status'] == 'Cancelled'): ?>
                                        background-color: #f8d7da; color: #721c24;
                                    <?php else: ?>
                                        background-color: #d1ecf1; color: #0c5460;
                                    <?php endif; ?>">
                                        <?php echo $appointment['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" action="" style="display: inline;">
                                        <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                        <select name="status" style="padding: 0.4rem; border: 1px solid #ddd; border-radius: 5px; margin-right: 0.5rem;">
                                            <option value="Pending" <?php if ($appointment['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                                            <option value="Confirmed" <?php if ($appointment['status'] == 'Confirmed') echo 'selected'; ?>>Confirm</option>
                                            <option value="Completed" <?php if ($appointment['status'] == 'Completed') echo 'selected'; ?>>Complete</option>
                                            <option value="Cancelled" <?php if ($appointment['status'] == 'Cancelled') echo 'selected'; ?>>Cancel</option>
                                        </select>
                                        <button type="submit" name="update_status" class="action-btn view-btn" style="padding: 0.4rem 0.8rem;">Update</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-info">No appointment requests yet.</div>
            <?php endif; ?>

        </div>
    </div>
</body>
</html>
