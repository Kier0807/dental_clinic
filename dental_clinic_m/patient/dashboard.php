<?php
require_once '../config/config.php';

$auth = new Auth();
$middleware = new RoleMiddleware();
$middleware->requireRole(ROLE_PATIENT);

$user = $auth->getCurrentUser();
$db = Database::getInstance()->getConnection();

// Get patient info
$patientModel = new Patient();
$patient = $patientModel->getByUserId($user['id']);

if (!$patient) {
    die("Patient profile not found");
}

// Get appointments
$appointmentModel = new Appointment();
$upcomingAppointments = $appointmentModel->getUpcomingByPatient($patient['id'], 5);

// Get bills
$stmt = $db->prepare("SELECT * FROM bills WHERE patient_id = :patient_id ORDER BY bill_date DESC LIMIT 5");
$stmt->execute(['patient_id' => $patient['id']]);
$recentBills = $stmt->fetchAll();

// Get statistics
$stmt = $db->prepare("SELECT COUNT(*) as count FROM appointments WHERE patient_id = :patient_id");
$stmt->execute(['patient_id' => $patient['id']]);
$totalAppointments = $stmt->fetch()['count'];

$stmt = $db->prepare("SELECT COUNT(*) as count FROM appointments WHERE patient_id = :patient_id AND appointment_date >= CURDATE() AND status = 'scheduled'");
$stmt->execute(['patient_id' => $patient['id']]);
$upcomingCount = $stmt->fetch()['count'];

$stmt = $db->prepare("SELECT COALESCE(SUM(balance), 0) as total FROM bills WHERE patient_id = :patient_id AND status != 'paid'");
$stmt->execute(['patient_id' => $patient['id']]);
$outstandingBalance = $stmt->fetch()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php include '../views/includes/patient_navbar.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <?php include '../views/includes/patient_sidebar.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">
                        <i class="fas fa-user"></i> Patient Portal
                    </h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-calendar"></i> <?php echo date('F d, Y'); ?>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Welcome Message -->
                <div class="alert alert-success mb-4">
                    <h5><i class="fas fa-hand-wave"></i> Welcome, <?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?>!</h5>
                    <p class="mb-0">Patient ID: <strong><?php echo htmlspecialchars($patient['patient_number']); ?></strong></p>
                </div>
                
                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total Appointments
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalAppointments; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Upcoming Appointments
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $upcomingCount; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-clock fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Outstanding Balance
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">$<?php echo number_format($outstandingBalance, 2); ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    <i class="fas fa-bolt"></i> Quick Actions
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <a href="book_appointment.php" class="btn btn-lg btn-primary w-100">
                                            <i class="fas fa-calendar-plus"></i><br>Book Appointment
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="appointments.php" class="btn btn-lg btn-success w-100">
                                            <i class="fas fa-calendar-check"></i><br>My Appointments
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="medical_records.php" class="btn btn-lg btn-info w-100">
                                            <i class="fas fa-file-medical"></i><br>Medical Records
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="bills.php" class="btn btn-lg btn-warning w-100">
                                            <i class="fas fa-file-invoice-dollar"></i><br>View Bills
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Upcoming Appointments -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-calendar-alt"></i> Upcoming Appointments
                        </h6>
                    </div>
                    <div class="card-body">
                        <?php if (count($upcomingAppointments) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Doctor</th>
                                        <th>Specialization</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($upcomingAppointments as $apt): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y', strtotime($apt['appointment_date'])); ?></td>
                                        <td><?php echo date('h:i A', strtotime($apt['appointment_time'])); ?></td>
                                        <td><strong>Dr. <?php echo htmlspecialchars($apt['doctor_name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($apt['specialization']); ?></td>
                                        <td>
                                            <span class="badge bg-primary"><?php echo ucfirst($apt['status']); ?></span>
                                        </td>
                                        <td>
                                            <a href="appointment_details.php?id=<?php echo $apt['id']; ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-calendar-times fa-3x mb-3"></i>
                            <p>No upcoming appointments</p>
                            <a href="book_appointment.php" class="btn btn-primary">Book an Appointment</a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Recent Bills -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-file-invoice"></i> Recent Bills
                        </h6>
                    </div>
                    <div class="card-body">
                        <?php if (count($recentBills) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Bill #</th>
                                        <th>Date</th>
                                        <th>Amount</th>
                                        <th>Paid</th>
                                        <th>Balance</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentBills as $bill): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($bill['bill_number']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($bill['bill_date'])); ?></td>
                                        <td>$<?php echo number_format($bill['total_amount'], 2); ?></td>
                                        <td>$<?php echo number_format($bill['amount_paid'], 2); ?></td>
                                        <td>$<?php echo number_format($bill['balance'], 2); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $bill['status'] === 'paid' ? 'success' : ($bill['status'] === 'pending' ? 'warning' : 'info'); ?>">
                                                <?php echo ucfirst($bill['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <a href="bills.php" class="btn btn-sm btn-primary">View All Bills</a>
                        <?php else: ?>
                        <div class="text-center text-muted py-3">
                            <p>No bills found</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Personal Information -->
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-user-circle"></i> Personal Information
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Name:</strong> <?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?></p>
                                <p><strong>Date of Birth:</strong> <?php echo date('M d, Y', strtotime($patient['date_of_birth'])); ?></p>
                                <p><strong>Gender:</strong> <?php echo ucfirst($patient['gender']); ?></p>
                                <p><strong>Blood Type:</strong> <?php echo htmlspecialchars($patient['blood_type'] ?? 'N/A'); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Phone:</strong> <?php echo htmlspecialchars($patient['phone']); ?></p>
                                <p><strong>Email:</strong> <?php echo htmlspecialchars($patient['email']); ?></p>
                                <p><strong>Address:</strong> <?php echo htmlspecialchars($patient['address'] ?? 'N/A'); ?></p>
                                <p><strong>Insurance:</strong> <?php echo htmlspecialchars($patient['insurance_provider'] ?? 'N/A'); ?></p>
                            </div>
                        </div>
                        <a href="profile.php" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit"></i> Edit Profile
                        </a>
                    </div>
                </div>
            </main>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
</body>
</html>
