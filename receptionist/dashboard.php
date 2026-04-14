<?php
session_start();
include('../includes/db.php');

// Check if receptionist is logged in
if (!isset($_SESSION['receptionist_id'])) {
    header("Location: login.php");
    exit();
}

$receptionist_id = $_SESSION['receptionist_id'];
$error = "";
$success = "";

// Handle appointment confirmation (mark as completed)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm_appointment'])) {
    $appointment_id = $_POST['appointment_id'];
    $action = $_POST['action'];

    // Allowed statuses
    $allowed_statuses = ['Confirmed', 'Completed', 'Cancelled'];
    
    if (in_array($action, $allowed_statuses)) {
        $sql = "UPDATE appointments SET status = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $action, $appointment_id);

        if ($stmt->execute()) {
            $success = "Appointment status updated to: " . $action;
        } else {
            $error = "Failed to update appointment! " . $stmt->error;
        }
    } else {
        $error = "Invalid action!";
    }
}

// Get filter option
$filter = isset($_POST['filter']) ? $_POST['filter'] : 'Pending';

// Get pending appointments
if ($filter == 'All') {
    $appointments_sql = "SELECT a.id, a.appointment_date, a.appointment_time, a.reason, a.status, 
                                p.name as patient_name, p.phone as patient_phone, p.email as patient_email, 
                                d.name as doctor_name, d.specialization 
                         FROM appointments a 
                         JOIN patients p ON a.patient_id = p.id 
                         JOIN doctors d ON a.doctor_id = d.id 
                         ORDER BY 
                             CASE a.status 
                                 WHEN 'Pending' THEN 1
                                 WHEN 'Confirmed' THEN 2
                                 WHEN 'Completed' THEN 3
                                 WHEN 'Cancelled' THEN 4
                             END,
                             a.appointment_date ASC, 
                             a.appointment_time ASC";
} else {
    $appointments_sql = "SELECT a.id, a.appointment_date, a.appointment_time, a.reason, a.status, 
                                p.name as patient_name, p.phone as patient_phone, p.email as patient_email, 
                                d.name as doctor_name, d.specialization 
                         FROM appointments a 
                         JOIN patients p ON a.patient_id = p.id 
                         JOIN doctors d ON a.doctor_id = d.id 
                         WHERE a.status = ?
                         ORDER BY a.appointment_date ASC, a.appointment_time ASC";
}

if ($filter == 'All') {
    $appointments_result = $conn->query($appointments_sql);
} else {
    $stmt = $conn->prepare($appointments_sql);
    $stmt->bind_param("s", $filter);
    $stmt->execute();
    $appointments_result = $stmt->get_result();
}

// Get statistics
$total_sql = "SELECT COUNT(*) as total FROM appointments";
$pending_sql = "SELECT COUNT(*) as pending FROM appointments WHERE status = 'Pending'";
$confirmed_sql = "SELECT COUNT(*) as confirmed FROM appointments WHERE status = 'Confirmed'";
$completed_sql = "SELECT COUNT(*) as completed FROM appointments WHERE status = 'Completed'";

$total_result = $conn->query($total_sql)->fetch_assoc();
$pending_result = $conn->query($pending_sql)->fetch_assoc();
$confirmed_result = $conn->query($confirmed_sql)->fetch_assoc();
$completed_result = $conn->query($completed_sql)->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receptionist Dashboard - Doctor Appointment System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <div class="dashboard">
            <div class="dashboard-header">
                <div>
                    <h1>Welcome, <?php echo $_SESSION['receptionist_name']; ?>! 🎤</h1>
                    <p style="color: #7f8c8d;">Manage all appointments and patient inquiries</p>
                </div>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <!-- Statistics Section -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 1.5rem; border-radius: 10px; text-align: center;">
                    <h3 style="font-size: 2.5rem; margin: 0;"><?php echo $total_result['total']; ?></h3>
                    <p style="margin: 0.5rem 0 0 0;">Total Appointments</p>
                </div>
                <div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 1.5rem; border-radius: 10px; text-align: center;">
                    <h3 style="font-size: 2.5rem; margin: 0;"><?php echo $pending_result['pending']; ?></h3>
                    <p style="margin: 0.5rem 0 0 0;">Pending</p>
                </div>
                <div style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 1.5rem; border-radius: 10px; text-align: center;">
                    <h3 style="font-size: 2.5rem; margin: 0;"><?php echo $confirmed_result['confirmed']; ?></h3>
                    <p style="margin: 0.5rem 0 0 0;">Confirmed</p>
                </div>
                <div style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; padding: 1.5rem; border-radius: 10px; text-align: center;">
                    <h3 style="font-size: 2.5rem; margin: 0;"><?php echo $completed_result['completed']; ?></h3>
                    <p style="margin: 0.5rem 0 0 0;">Completed</p>
                </div>
            </div>

            <!-- Filter and Search Section -->
            <div style="background: #f9f9f9; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem;">
                <h2 style="color: #2c3e50; margin-bottom: 1rem;">📋 Manage Appointments</h2>
                
                <form method="POST" action="" style="display: flex; gap: 1rem; align-items: center;">
                    <label for="filter" style="font-weight: 600; color: #2c3e50;">Filter by Status:</label>
                    <select id="filter" name="filter" onchange="this.form.submit()" style="padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px; min-width: 150px;">
                        <option value="Pending" <?php if ($filter == 'Pending') echo 'selected'; ?>>Pending</option>
                        <option value="Confirmed" <?php if ($filter == 'Confirmed') echo 'selected'; ?>>Confirmed</option>
                        <option value="Completed" <?php if ($filter == 'Completed') echo 'selected'; ?>>Completed</option>
                        <option value="Cancelled" <?php if ($filter == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
                        <option value="All" <?php if ($filter == 'All') echo 'selected'; ?>>All Appointments</option>
                    </select>
                </form>
            </div>

            <!-- Appointments Table -->
            <?php if ($appointments_result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Patient Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Doctor</th>
                            <th>Specialization</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($appointment = $appointments_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $appointment['patient_name']; ?></td>
                                <td><?php echo $appointment['patient_email']; ?></td>
                                <td><?php echo $appointment['patient_phone']; ?></td>
                                <td><?php echo $appointment['doctor_name']; ?></td>
                                <td><?php echo $appointment['specialization']; ?></td>
                                <td><?php echo date('F j, Y', strtotime($appointment['appointment_date'])); ?></td>
                                <td><?php echo date('g:i A', strtotime($appointment['appointment_time'])); ?></td>
                                <td><?php echo substr($appointment['reason'], 0, 30) . (strlen($appointment['reason']) > 30 ? '...' : ''); ?></td>
                                <td>
                                    <span style="padding: 0.4rem 0.8rem; border-radius: 5px; font-weight: 600;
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
                                    <form method="POST" action="" style="display: flex; gap: 0.3rem;">
                                        <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                        
                                        <?php if ($appointment['status'] != 'Confirmed' && $appointment['status'] != 'Completed' && $appointment['status'] != 'Cancelled'): ?>
                                            <button type="submit" name="confirm_appointment" value="Confirmed" style="background: #2ecc71; padding: 0.4rem 0.8rem; border: none; border-radius: 5px; color: white; cursor: pointer; font-weight: 600; transition: background 0.3s;" onmouseover="this.style.background='#27ae60'" onmouseout="this.style.background='#2ecc71'" title="Confirm Appointment">✓ Confirm</button>
                                            <input type="hidden" name="action" value="Confirmed">
                                        <?php endif; ?>

                                        <?php if ($appointment['status'] == 'Confirmed'): ?>
                                            <form method="POST" action="" style="display: inline;">
                                                <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                                <input type="hidden" name="action" value="Completed">
                                                <button type="submit" name="confirm_appointment" style="background: #3498db; padding: 0.4rem 0.8rem; border: none; border-radius: 5px; color: white; cursor: pointer; font-weight: 600; transition: background 0.3s;" onmouseover="this.style.background='#2980b9'" onmouseout="this.style.background='#3498db'" title="Mark as Completed">✓ Complete</button>
                                            </form>
                                        <?php endif; ?>

                                        <?php if ($appointment['status'] != 'Cancelled'): ?>
                                            <form method="POST" action="" style="display: inline;">
                                                <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                                <input type="hidden" name="action" value="Cancelled">
                                                <button type="submit" name="confirm_appointment" style="background: #e74c3c; padding: 0.4rem 0.8rem; border: none; border-radius: 5px; color: white; cursor: pointer; font-weight: 600; transition: background 0.3s;" onmouseover="this.style.background='#c0392b'" onmouseout="this.style.background='#e74c3c'" title="Cancel Appointment">✗ Cancel</button>
                                            </form>
                                        <?php endif; ?>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-info">No appointments found with the selected status.</div>
            <?php endif; ?>

        </div>
    </div>
</body>
</html>
