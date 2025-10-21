<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dental Clinic Management System' ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="/assets/css/app.css" rel="stylesheet">
    
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            border-radius: 8px;
            margin: 2px 0;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.1);
            transform: translateX(5px);
        }
        .main-content {
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .stat-card.success {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        .stat-card.warning {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }
        .stat-card.info {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            color: #333;
        }
        .navbar-brand {
            font-weight: bold;
            color: #667eea !important;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 25px;
            padding: 10px 25px;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>
    <?php if (isset($layout) && $layout === 'guest'): ?>
        <!-- Guest Layout -->
        <div class="container-fluid">
            <?php include $content; ?>
        </div>
    <?php else: ?>
        <!-- Authenticated Layout -->
        <div class="container-fluid">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-md-3 col-lg-2 sidebar p-0">
                    <div class="p-3">
                        <h4 class="text-white mb-4">
                            <i class="fas fa-tooth"></i> Dental Clinic
                        </h4>
                        
                        <?php if ($auth['check']): ?>
                            <div class="user-info mb-4 p-3 rounded" style="background: rgba(255,255,255,0.1);">
                                <div class="d-flex align-items-center">
                                    <div class="avatar me-3">
                                        <i class="fas fa-user-circle fa-2x text-white"></i>
                                    </div>
                                    <div>
                                        <div class="text-white fw-bold">
                                            <?= htmlspecialchars($auth['user']['first_name'] . ' ' . $auth['user']['last_name']) ?>
                                        </div>
                                        <small class="text-white-50">
                                            <?= ucfirst($auth['role']) ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                            
                            <nav class="nav flex-column">
                                <?php
                                $currentPath = $_SERVER['REQUEST_URI'];
                                $menuItems = [];
                                
                                // Role-based menu items
                                switch ($auth['role']) {
                                    case 'admin':
                                        $menuItems = [
                                            ['url' => '/admin/dashboard', 'icon' => 'fas fa-tachometer-alt', 'title' => 'Dashboard'],
                                            ['url' => '/admin/users', 'icon' => 'fas fa-users', 'title' => 'Users'],
                                            ['url' => '/admin/patients', 'icon' => 'fas fa-user-injured', 'title' => 'Patients'],
                                            ['url' => '/admin/doctors', 'icon' => 'fas fa-user-md', 'title' => 'Doctors'],
                                            ['url' => '/admin/appointments', 'icon' => 'fas fa-calendar-alt', 'title' => 'Appointments'],
                                            ['url' => '/admin/inventory', 'icon' => 'fas fa-boxes', 'title' => 'Inventory'],
                                            ['url' => '/admin/reports', 'icon' => 'fas fa-chart-bar', 'title' => 'Reports'],
                                            ['url' => '/admin/settings', 'icon' => 'fas fa-cog', 'title' => 'Settings'],
                                        ];
                                        break;
                                    case 'doctor':
                                        $menuItems = [
                                            ['url' => '/doctor/dashboard', 'icon' => 'fas fa-tachometer-alt', 'title' => 'Dashboard'],
                                            ['url' => '/doctor/appointments', 'icon' => 'fas fa-calendar-alt', 'title' => 'Appointments'],
                                            ['url' => '/doctor/patients', 'icon' => 'fas fa-user-injured', 'title' => 'My Patients'],
                                            ['url' => '/doctor/clinical', 'icon' => 'fas fa-notes-medical', 'title' => 'Clinical Records'],
                                            ['url' => '/doctor/prescriptions', 'icon' => 'fas fa-prescription-bottle', 'title' => 'Prescriptions'],
                                            ['url' => '/doctor/schedule', 'icon' => 'fas fa-clock', 'title' => 'Schedule'],
                                            ['url' => '/doctor/profile', 'icon' => 'fas fa-user', 'title' => 'Profile'],
                                        ];
                                        break;
                                    case 'patient':
                                        $menuItems = [
                                            ['url' => '/patient/dashboard', 'icon' => 'fas fa-tachometer-alt', 'title' => 'Dashboard'],
                                            ['url' => '/patient/appointments', 'icon' => 'fas fa-calendar-alt', 'title' => 'My Appointments'],
                                            ['url' => '/patient/medical-records', 'icon' => 'fas fa-file-medical', 'title' => 'Medical Records'],
                                            ['url' => '/patient/prescriptions', 'icon' => 'fas fa-prescription-bottle', 'title' => 'Prescriptions'],
                                            ['url' => '/patient/bills', 'icon' => 'fas fa-file-invoice-dollar', 'title' => 'Bills'],
                                            ['url' => '/patient/messages', 'icon' => 'fas fa-envelope', 'title' => 'Messages'],
                                            ['url' => '/patient/profile', 'icon' => 'fas fa-user', 'title' => 'Profile'],
                                        ];
                                        break;
                                }
                                
                                foreach ($menuItems as $item):
                                    $isActive = strpos($currentPath, $item['url']) === 0 ? 'active' : '';
                                ?>
                                    <a class="nav-link <?= $isActive ?>" href="<?= $item['url'] ?>">
                                        <i class="<?= $item['icon'] ?> me-2"></i>
                                        <?= $item['title'] ?>
                                    </a>
                                <?php endforeach; ?>
                                
                                <hr class="my-3" style="border-color: rgba(255,255,255,0.3);">
                                <a class="nav-link" href="/logout">
                                    <i class="fas fa-sign-out-alt me-2"></i>
                                    Logout
                                </a>
                            </nav>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Main Content -->
                <div class="col-md-9 col-lg-10 main-content">
                    <!-- Top Navigation -->
                    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
                        <div class="container-fluid">
                            <h5 class="navbar-brand mb-0"><?= $title ?? 'Dashboard' ?></h5>
                            
                            <div class="navbar-nav ms-auto">
                                <div class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-user-circle"></i>
                                        <?= htmlspecialchars($auth['user']['first_name']) ?>
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="/profile"><i class="fas fa-user me-2"></i>Profile</a></li>
                                        <li><a class="dropdown-item" href="/settings"><i class="fas fa-cog me-2"></i>Settings</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" href="/logout"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </nav>
                    
                    <!-- Flash Messages -->
                    <?php
                    $flashMessages = $_SESSION['flash'] ?? [];
                    unset($_SESSION['flash']);
                    foreach ($flashMessages as $type => $message):
                        $alertClass = $type === 'error' ? 'danger' : $type;
                    ?>
                        <div class="alert alert-<?= $alertClass ?> alert-dismissible fade show" role="alert">
                            <?= htmlspecialchars($message) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endforeach; ?>
                    
                    <!-- Page Content -->
                    <div class="container-fluid px-4">
                        <?php include $content; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Custom JS -->
    <script src="/assets/js/app.js"></script>
</body>
</html>