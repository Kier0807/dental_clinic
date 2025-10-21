<?php
require_once '../config/config.php';

$auth = new Auth();
$middleware = new RoleMiddleware();
$middleware->adminOnly();

$user = $auth->getCurrentUser();

// Get statistics
$patientModel = new Patient();
$appointmentModel = new Appointment();

$db = Database::getInstance()->getConnection();

// Get counts
$totalPatients = $patientModel->getCount(['status' => 'active']);

$stmt = $db->query("SELECT COUNT(*) as count FROM doctors WHERE status = 'active'");
$totalDoctors = $stmt->fetch()['count'];

$stmt = $db->query("SELECT COUNT(*) as count FROM appointments WHERE appointment_date = CURDATE()");
$todayAppointments = $stmt->fetch()['count'];

$stmt = $db->query("SELECT COUNT(*) as count FROM appointments WHERE status = 'scheduled' AND appointment_date >= CURDATE()");
$upcomingAppointments = $stmt->fetch()['count'];

$stmt = $db->query("SELECT COALESCE(SUM(total_amount), 0) as total FROM bills WHERE MONTH(bill_date) = MONTH(CURDATE())");
$monthlyRevenue = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COALESCE(SUM(balance), 0) as total FROM bills WHERE status != 'paid'");
$outstandingBalance = $stmt->fetch()['total'];

// Get recent appointments
$recentAppointments = $appointmentModel->getAll([], 5, 0);

// Get recent patients
$recentPatients = $patientModel->getAll([], 5, 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php include '../views/includes/admin_navbar.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <?php include '../views/includes/admin_sidebar.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2"><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-calendar"></i> <?php echo date('F d, Y'); ?>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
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
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Active Doctors
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalDoctors; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-user-md fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Today's Appointments
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $todayAppointments; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Monthly Revenue
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">$<?php echo number_format($monthlyRevenue, 2); ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Activity -->
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    <i class="fas fa-calendar-alt"></i> Recent Appointments
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Patient</th>
                                                <th>Doctor</th>
                                                <th>Date</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recentAppointments as $apt): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($apt['patient_name']); ?></td>
                                                <td><?php echo htmlspecialchars($apt['doctor_name']); ?></td>
                                                <td><?php echo date('M d', strtotime($apt['appointment_date'])); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $apt['status'] === 'completed' ? 'success' : ($apt['status'] === 'scheduled' ? 'primary' : 'warning'); ?>">
                                                        <?php echo ucfirst($apt['status']); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <a href="appointments.php" class="btn btn-sm btn-primary">View All Appointments</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6 mb-4">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    <i class="fas fa-user-injured"></i> Recent Patients
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Patient #</th>
                                                <th>Name</th>
                                                <th>Phone</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recentPatients as $patient): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($patient['patient_number']); ?></td>
                                                <td><?php echo htmlspecialchars($patient['patient_name']); ?></td>
                                                <td><?php echo htmlspecialchars($patient['phone']); ?></td>
                                                <td>
                                                    <span class="badge bg-success">Active</span>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <a href="patients.php" class="btn btn-sm btn-primary">View All Patients</a>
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
                                        <a href="patients.php?action=new" class="btn btn-lg btn-primary w-100">
                                            <i class="fas fa-user-plus"></i><br>Add Patient
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="appointments.php?action=new" class="btn btn-lg btn-success w-100">
                                            <i class="fas fa-calendar-plus"></i><br>New Appointment
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="doctors.php" class="btn btn-lg btn-info w-100">
                                            <i class="fas fa-user-md"></i><br>Manage Doctors
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="reports.php" class="btn btn-lg btn-warning w-100">
                                            <i class="fas fa-chart-bar"></i><br>View Reports
                                        </a>
                                    </div>
                                </div>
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
