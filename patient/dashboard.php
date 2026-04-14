<?php
session_start();
include('../includes/db.php');

// Check if patient is logged in
if (!isset($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit();
}

$patient_id = $_SESSION['patient_id'];
$error = "";
$success = "";

// Handle appointment booking
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_appointment'])) {
    $doctor_id = $_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $reason = $_POST['reason'];

    // Validate date is in future
    if (strtotime($appointment_date) < strtotime(date('Y-m-d'))) {
        $error = "Please select a future date!";
    } else {
        $sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, reason) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iisss", $patient_id, $doctor_id, $appointment_date, $appointment_time, $reason);

        if ($stmt->execute()) {
            $success = "Appointment booked successfully!";
        } else {
            $error = "Failed to book appointment! " . $stmt->error;
        }
    }
}

// Get all available doctors
$doctors_sql = "SELECT id, name, specialization, phone FROM doctors ORDER BY name";
$doctors_result = $conn->query($doctors_sql);

// Get patient's appointments
$appointments_sql = "SELECT a.id, a.appointment_date, a.appointment_time, a.reason, a.status, d.name as doctor_name, d.specialization 
                     FROM appointments a 
                     JOIN doctors d ON a.doctor_id = d.id 
                     WHERE a.patient_id = ? 
                     ORDER BY a.appointment_date DESC";
$stmt = $conn->prepare($appointments_sql);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$appointments_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard - Doctor Appointment System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <div class="dashboard">
            <div class="dashboard-header">
                <div>
                    <h1>Welcome, <?php echo $_SESSION['patient_name']; ?>! 👋</h1>
                    <p style="color: #7f8c8d;">Manage your appointments</p>
                </div>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <!-- Book Appointment Section -->
            <div style="background: #f9f9f9; padding: 2rem; border-radius: 8px; margin-bottom: 2rem;">
                <h2 style="color: #2c3e50; margin-bottom: 1rem;">📅 Book New Appointment</h2>
                
                <form method="POST" action="">
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="doctor_id">Select Doctor:</label>
                            <select id="doctor_id" name="doctor_id" required>
                                <option value="">-- Choose a Doctor --</option>
                                <?php while ($doctor = $doctors_result->fetch_assoc()): ?>
                                    <option value="<?php echo $doctor['id']; ?>">
                                        <?php echo $doctor['name'] . " (" . $doctor['specialization'] . ")"; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="appointment_date">Date:</label>
                            <input type="date" id="appointment_date" name="appointment_date" required>
                        </div>

                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="appointment_time">Time:</label>
                            <input type="time" id="appointment_time" name="appointment_time" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="reason">Reason for Visit:</label>
                        <textarea id="reason" name="reason" rows="3" placeholder="Describe your symptoms or reason for appointment" required></textarea>
                    </div>

                    <button type="submit" name="book_appointment" class="submit-btn">Book Appointment</button>
                </form>
            </div>

            <!-- My Appointments Section -->
            <h2 style="color: #2c3e50; margin-bottom: 1rem;">📋 My Appointments</h2>
            
            <?php if ($appointments_result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Doctor Name</th>
                            <th>Specialization</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Reason</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($appointment = $appointments_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $appointment['doctor_name']; ?></td>
                                <td><?php echo $appointment['specialization']; ?></td>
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
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-info">No appointments booked yet. Book your first appointment above!</div>
            <?php endif; ?>

        </div>
    </div>

    <script>
        // Set minimum date to today
        document.getElementById('appointment_date').setAttribute('min', new Date().toISOString().split('T')[0]);
    </script>
</body>
</html>
