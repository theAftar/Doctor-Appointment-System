<?php
session_start();
include('../includes/db.php');

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$admin_name = $_SESSION['admin_name'];
$error = "";
$success = "";

// Handle delete patient
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_patient'])) {
    $patient_id = $_POST['patient_id'];
    
    // Delete associated appointments first
    $delete_appointments = "DELETE FROM appointments WHERE patient_id = ?";
    $stmt = $conn->prepare($delete_appointments);
    $stmt->bind_param("i", $patient_id);
    $stmt->execute();
    
    // Then delete patient
    $delete_patient = "DELETE FROM patients WHERE id = ?";
    $stmt = $conn->prepare($delete_patient);
    $stmt->bind_param("i", $patient_id);
    
    if ($stmt->execute()) {
        $success = "Patient deleted successfully!";
    } else {
        $error = "Failed to delete patient!";
    }
}

// Handle delete doctor
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_doctor'])) {
    $doctor_id = $_POST['doctor_id'];
    
    // Delete associated appointments first
    $delete_appointments = "DELETE FROM appointments WHERE doctor_id = ?";
    $stmt = $conn->prepare($delete_appointments);
    $stmt->bind_param("i", $doctor_id);
    $stmt->execute();
    
    // Then delete doctor
    $delete_doctor = "DELETE FROM doctors WHERE id = ?";
    $stmt = $conn->prepare($delete_doctor);
    $stmt->bind_param("i", $doctor_id);
    
    if ($stmt->execute()) {
        $success = "Doctor deleted successfully!";
    } else {
        $error = "Failed to delete doctor!";
    }
}

// Handle delete appointment
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_appointment'])) {
    $appointment_id = $_POST['appointment_id'];
    
    $delete_sql = "DELETE FROM appointments WHERE id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $appointment_id);
    
    if ($stmt->execute()) {
        $success = "Appointment deleted successfully!";
    } else {
        $error = "Failed to delete appointment!";
    }
}

// Get statistics
$total_patients = $conn->query("SELECT COUNT(*) as count FROM patients")->fetch_assoc()['count'];
$total_doctors = $conn->query("SELECT COUNT(*) as count FROM doctors")->fetch_assoc()['count'];
$total_appointments = $conn->query("SELECT COUNT(*) as count FROM appointments")->fetch_assoc()['count'];
$pending_appointments = $conn->query("SELECT COUNT(*) as count FROM appointments WHERE status = 'Pending'")->fetch_assoc()['count'];

// Get all patients
$patients_result = $conn->query("SELECT * FROM patients ORDER BY created_at DESC");

// Get all doctors
$doctors_result = $conn->query("SELECT * FROM doctors ORDER BY created_at DESC");

// Get all appointments
$appointments_result = $conn->query("SELECT a.*, p.name as patient_name, d.name as doctor_name FROM appointments a JOIN patients p ON a.patient_id = p.id JOIN doctors d ON a.doctor_id = d.id ORDER BY a.appointment_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Doctor Appointment System</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .tab-btn {
            padding: 0.8rem 1.5rem;
            background: #ecf0f1;
            border: 2px solid transparent;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            color: #2c3e50;
            transition: all 0.3s ease;
        }

        .tab-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: #667eea;
        }

        .tab-btn:hover {
            border-color: #667eea;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .stat-card {
            background: linear-gradient(135deg, var(--gradient-1) 0%, var(--gradient-2) 100%);
            color: white;
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .stat-card h3 {
            font-size: 3rem;
            margin: 0 0 0.5rem 0;
        }

        .stat-card p {
            margin: 0;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="dashboard">
            <div class="dashboard-header">
                <div>
                    <h1>Welcome, <?php echo $admin_name; ?>! 👨‍💼</h1>
                    <p style="color: #7f8c8d;">System Administrator - Full Control Panel</p>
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
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
                <div class="stat-card" style="--gradient-1: #667eea; --gradient-2: #764ba2;">
                    <h3><?php echo $total_patients; ?></h3>
                    <p>Total Patients</p>
                </div>
                <div class="stat-card" style="--gradient-1: #f093fb; --gradient-2: #f5576c;">
                    <h3><?php echo $total_doctors; ?></h3>
                    <p>Total Doctors</p>
                </div>
                <div class="stat-card" style="--gradient-1: #4facfe; --gradient-2: #00f2fe;">
                    <h3><?php echo $total_appointments; ?></h3>
                    <p>Total Appointments</p>
                </div>
                <div class="stat-card" style="--gradient-1: #fa709a; --gradient-2: #fee140;">
                    <h3><?php echo $pending_appointments; ?></h3>
                    <p>Pending Appointments</p>
                </div>
            </div>

            <!-- Tab Navigation -->
            <div class="admin-tabs">
                <button class="tab-btn active" onclick="showTab('patients')">👥 Manage Patients</button>
                <button class="tab-btn" onclick="showTab('doctors')">👨‍⚕️ Manage Doctors</button>
                <button class="tab-btn" onclick="showTab('appointments')">📅 All Appointments</button>
            </div>

            <!-- Patients Tab -->
            <div id="patients" class="tab-content active">
                <h2 style="color: #2c3e50; margin-bottom: 1.5rem;">👥 All Patients</h2>
                <?php if ($patients_result->num_rows > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Age</th>
                                <th>Address</th>
                                <th>Registered</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($patient = $patients_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $patient['name']; ?></td>
                                    <td><?php echo $patient['email']; ?></td>
                                    <td><?php echo $patient['phone']; ?></td>
                                    <td><?php echo $patient['age']; ?></td>
                                    <td><?php echo $patient['address']; ?></td>
                                    <td><?php echo date('M j, Y', strtotime($patient['created_at'])); ?></td>
                                    <td>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this patient?');">
                                            <input type="hidden" name="patient_id" value="<?php echo $patient['id']; ?>">
                                            <button type="submit" name="delete_patient" class="delete-btn" style="padding: 0.4rem 0.8rem;">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-info">No patients found.</div>
                <?php endif; ?>
            </div>

            <!-- Doctors Tab -->
            <div id="doctors" class="tab-content">
                <h2 style="color: #2c3e50; margin-bottom: 1.5rem;">👨‍⚕️ All Doctors</h2>
                <?php if ($doctors_result->num_rows > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Specialization</th>
                                <th>Experience</th>
                                <th>Registered</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($doctor = $doctors_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $doctor['name']; ?></td>
                                    <td><?php echo $doctor['email']; ?></td>
                                    <td><?php echo $doctor['phone']; ?></td>
                                    <td><?php echo $doctor['specialization']; ?></td>
                                    <td><?php echo $doctor['experience']; ?> years</td>
                                    <td><?php echo date('M j, Y', strtotime($doctor['created_at'])); ?></td>
                                    <td>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this doctor?');">
                                            <input type="hidden" name="doctor_id" value="<?php echo $doctor['id']; ?>">
                                            <button type="submit" name="delete_doctor" class="delete-btn" style="padding: 0.4rem 0.8rem;">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-info">No doctors found.</div>
                <?php endif; ?>
            </div>

            <!-- Appointments Tab -->
            <div id="appointments" class="tab-content">
                <h2 style="color: #2c3e50; margin-bottom: 1.5rem;">📅 All Appointments</h2>
                <?php if ($appointments_result->num_rows > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Patient Name</th>
                                <th>Doctor Name</th>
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
                                    <td><?php echo $appointment['doctor_name']; ?></td>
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
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this appointment?');">
                                            <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                            <button type="submit" name="delete_appointment" class="delete-btn" style="padding: 0.4rem 0.8rem;">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-info">No appointments found.</div>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all tabs
            const tabs = document.querySelectorAll('.tab-content');
            tabs.forEach(tab => tab.classList.remove('active'));

            // Remove active class from all buttons
            const buttons = document.querySelectorAll('.tab-btn');
            buttons.forEach(btn => btn.classList.remove('active'));

            // Show selected tab
            document.getElementById(tabName).classList.add('active');

            // Add active class to clicked button
            event.target.classList.add('active');
        }
    </script>
</body>
</html>
