<?php
require_once '../config/config.php';

$auth = new Auth();
$middleware = new RoleMiddleware();
$middleware->requireRole(ROLE_DOCTOR);

$user = $auth->getCurrentUser();
$db = Database::getInstance()->getConnection();

// Get doctor info
$stmt = $db->prepare("SELECT * FROM doctors WHERE user_id = :user_id");
$stmt->execute(['user_id' => $user['id']]);
$doctor = $stmt->fetch();

if (!$doctor) {
    die("Doctor profile not found");
}

// Get statistics
$appointmentModel = new Appointment();

$todayAppointments = $appointmentModel->getTodayByDoctor($doctor['id']);
$upcomingAppointments = $appointmentModel->getAll([
    'doctor_id' => $doctor['id'],
    'date_from' => date('Y-m-d'),
    'status' => 'scheduled'
], 10, 0);

$stmt = $db->prepare("SELECT COUNT(*) as count FROM appointments WHERE doctor_id = :doctor_id AND appointment_date = CURDATE()");
$stmt->execute(['doctor_id' => $doctor['id']]);
$todayCount = $stmt->fetch()['count'];

$stmt = $db->prepare("SELECT COUNT(*) as count FROM appointments WHERE doctor_id = :doctor_id AND status = 'completed'");
$stmt->execute(['doctor_id' => $doctor['id']]);
$completedCount = $stmt->fetch()['count'];

$stmt = $db->prepare("SELECT COUNT(DISTINCT patient_id) as count FROM appointments WHERE doctor_id = :doctor_id");
$stmt->execute(['doctor_id' => $doctor['id']]);
$totalPatients = $stmt->fetch()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php include '../views/includes/doctor_navbar.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <?php include '../views/includes/doctor_sidebar.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">
                        <i class="fas fa-stethoscope"></i> Doctor Dashboard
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
                <div class="alert alert-info mb-4">
                    <h5><i class="fas fa-hand-wave"></i> Welcome, Dr. <?php echo htmlspecialchars($doctor['last_name']); ?>!</h5>
                    <p class="mb-0">You have <strong><?php echo $todayCount; ?></strong> appointments scheduled for today.</p>
                </div>
                
                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Today's Appointments
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $todayCount; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-calendar-day fa-2x text-gray-300"></i>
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
                                            Completed Appointments
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $completedCount; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Total Patients
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalPatients; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-users fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Today's Schedule -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-calendar-check"></i> Today's Schedule
                        </h6>
                    </div>
                    <div class="card-body">
                        <?php if (count($todayAppointments) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Time</th>
                                        <th>Patient</th>
                                        <th>Contact</th>
                                        <th>Reason</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($todayAppointments as $apt): ?>
                                    <tr>
                                        <td><?php echo date('h:i A', strtotime($apt['appointment_time'])); ?></td>
                                        <td><strong><?php echo htmlspecialchars($apt['patient_name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($apt['patient_phone']); ?></td>
                                        <td><?php echo htmlspecialchars($apt['reason'] ?? 'Regular checkup'); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $apt['status'] === 'completed' ? 'success' : ($apt['status'] === 'scheduled' ? 'primary' : 'warning'); ?>">
                                                <?php echo ucfirst($apt['status']); ?>
                                            </span>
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
                            <p>No appointments scheduled for today</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Upcoming Appointments -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-clock"></i> Upcoming Appointments
                        </h6>
                    </div>
                    <div class="card-body">
                        <?php if (count($upcomingAppointments) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Patient</th>
                                        <th>Reason</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($upcomingAppointments as $apt): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y', strtotime($apt['appointment_date'])); ?></td>
                                        <td><?php echo date('h:i A', strtotime($apt['appointment_time'])); ?></td>
                                        <td><?php echo htmlspecialchars($apt['patient_name']); ?></td>
                                        <td><?php echo htmlspecialchars($apt['reason'] ?? 'N/A'); ?></td>
                                        <td>
                                            <span class="badge bg-primary"><?php echo ucfirst($apt['status']); ?></span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <div class="text-center text-muted py-3">
                            <p>No upcoming appointments</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-bolt"></i> Quick Actions
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <a href="patients.php" class="btn btn-lg btn-primary w-100">
                                    <i class="fas fa-user-injured"></i><br>View Patients
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="appointments.php" class="btn btn-lg btn-success w-100">
                                    <i class="fas fa-calendar"></i><br>My Schedule
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="clinical_notes.php" class="btn btn-lg btn-info w-100">
                                    <i class="fas fa-notes-medical"></i><br>Clinical Notes
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="prescriptions.php" class="btn btn-lg btn-warning w-100">
                                    <i class="fas fa-prescription"></i><br>Prescriptions
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
</body>
</html>
