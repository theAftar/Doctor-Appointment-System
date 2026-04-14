# MEDICARE - Doctor Appointment System

A comprehensive web-based Doctor Appointment System built with HTML, CSS, and PHP.

## Features

### Patient Features
- **User Registration**: Create a new patient account with full details
- **User Login**: Secure login to patient account
- **Book Appointments**: Browse available doctors and book appointments
- **View Appointments**: Track all booked appointments with status updates
- **Appointment Management**: View appointment details including doctor info and status

### Doctor Features
- **User Registration**: Create a new doctor account with specialization details
- **User Login**: Secure login to doctor account
- **Manage Appointments**: View all appointment requests from patients
- **Update Status**: Update appointment status (Pending, Confirmed, Completed, Cancelled)
- **Patient Information**: View complete patient details for each appointment

## Project Structure

```
14-04-2026/
├── index.html                    # Home page
├── css/
│   └── style.css               # Styling for all pages
├── includes/
│   └── db.php                  # Database connection and setup
├── patient/
│   ├── login.php               # Patient login/registration
│   ├── dashboard.php           # Patient dashboard
│   └── logout.php              # Patient logout
├── doctor/
│   ├── login.php               # Doctor login/registration
│   ├── dashboard.php           # Doctor dashboard
│   └── logout.php              # Doctor logout
└── README.md                   # This file
```

## Installation & Setup

### Prerequisites
- XAMPP (or any PHP server with MySQL)
- Web Browser

### Step-by-Step Setup

1. **Extract Files**
   - Place the project folder in `htdocs` directory (e.g., `C:\xampp\htdocs\14-04-2026`)

2. **Start XAMPP**
   - Start Apache and MySQL services from XAMPP Control Panel

3. **Access the Application**
   - Open your browser and go to: `http://localhost/14-04-2026/`

4. **Database Setup**
   - The system will automatically create the database and tables on first run
   - No manual database configuration needed

## Database Schema

### Tables Created Automatically:
- **patients**: Stores patient information
- **doctors**: Stores doctor information
- **appointments**: Stores appointment bookings and status

## How to Use

### For Patients:

1. **First Time?**
   - Click "Continue as Patient" on home page
   - Click "Register here" link
   - Fill in all details and click Register
   - Login with your email and password

2. **Book an Appointment**
   - After login, you'll see the dashboard
   - Select a doctor from the dropdown
   - Choose date and time
   - Enter reason for visit
   - Click "Book Appointment"

3. **View Appointments**
   - All your appointments are displayed in the table
   - Status shows: Pending, Confirmed, Completed, or Cancelled

### For Doctors:

1. **First Time?**
   - Click "Continue as Doctor" on home page
   - Click "Register here" link
   - Fill in specialization and experience details
   - Click Register
   - Login with your email and password

2. **Manage Appointments**
   - Dashboard shows all appointment requests
   - For each appointment:
     - View patient details (name, age, phone)
     - View appointment date, time, and reason
     - Select new status from dropdown
     - Click "Update" to confirm

3. **Update Appointment Status**
   - Pending: Initial status when patient books
   - Confirmed: When you accept the appointment
   - Completed: After you see the patient
   - Cancelled: If you need to cancel

## Security Features

- **Password Hashing**: Passwords are securely hashed using PHP's `password_hash()`
- **Session Management**: Secure session handling for user authentication
- **SQL Injection Prevention**: Using prepared statements for all database queries
- **Input Validation**: Validation for dates and form inputs

## Technology Stack

- **Frontend**: HTML5, CSS3
- **Backend**: PHP 7.0+
- **Database**: MySQL
- **Server**: Apache (via XAMPP)

## Default Specializations Available

- Cardiology
- Dermatology
- Neurology
- Pediatrics
- Orthopedics
- Psychiatry
- General Medicine
- Surgery
- Dentistry
- Ophthalmology

## Troubleshooting

### Database Connection Error
- Ensure MySQL is running in XAMPP
- Check that username is "root" and password is empty (default)

### Can't Access Pages
- Verify the folder path is: `C:\xampp\htdocs\14-04-2026\`
- Make sure Apache is running
- Try accessing: `http://localhost/14-04-2026/`

### Sessions Not Working
- Check that `session_start()` is called at the beginning of each file
- Verify browser cookies are enabled

## Future Enhancements

- Email notifications for appointment confirmations
- Doctor availability calendar
- Payment integration
- Prescription management
- Medical history records
- Admin dashboard
- Report generation

## Support

For any issues or questions, please check:
1. Your XAMPP installation
2. MySQL service status
3. File permissions
4. Browser console for any JavaScript errors

---

**Happy coding with MEDICARE!** 🏥
