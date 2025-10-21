<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <i class="fas fa-users fa-2x mb-3"></i>
                <h3 class="fw-bold"><?= number_format($stats['total_users']) ?></h3>
                <p class="mb-0">Total Users</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card success">
            <div class="card-body text-center">
                <i class="fas fa-user-injured fa-2x mb-3"></i>
                <h3 class="fw-bold"><?= number_format($stats['total_patients']) ?></h3>
                <p class="mb-0">Total Patients</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card warning">
            <div class="card-body text-center">
                <i class="fas fa-user-md fa-2x mb-3"></i>
                <h3 class="fw-bold"><?= number_format($stats['total_doctors']) ?></h3>
                <p class="mb-0">Active Doctors</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card info">
            <div class="card-body text-center">
                <i class="fas fa-calendar-check fa-2x mb-3"></i>
                <h3 class="fw-bold"><?= number_format($stats['today_appointments']) ?></h3>
                <p class="mb-0">Today's Appointments</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-2 mb-2">
                        <a href="/admin/users/create" class="btn btn-primary w-100">
                            <i class="fas fa-user-plus"></i><br>
                            <small>Add User</small>
                        </a>
                    </div>
                    <div class="col-md-2 mb-2">
                        <a href="/admin/patients/create" class="btn btn-success w-100">
                            <i class="fas fa-user-injured"></i><br>
                            <small>Add Patient</small>
                        </a>
                    </div>
                    <div class="col-md-2 mb-2">
                        <a href="/admin/doctors/create" class="btn btn-info w-100">
                            <i class="fas fa-user-md"></i><br>
                            <small>Add Doctor</small>
                        </a>
                    </div>
                    <div class="col-md-2 mb-2">
                        <a href="/admin/appointments/create" class="btn btn-warning w-100">
                            <i class="fas fa-calendar-plus"></i><br>
                            <small>Book Appointment</small>
                        </a>
                    </div>
                    <div class="col-md-2 mb-2">
                        <a href="/admin/inventory" class="btn btn-secondary w-100">
                            <i class="fas fa-boxes"></i><br>
                            <small>Inventory</small>
                        </a>
                    </div>
                    <div class="col-md-2 mb-2">
                        <a href="/admin/reports" class="btn btn-dark w-100">
                            <i class="fas fa-chart-bar"></i><br>
                            <small>Reports</small>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Today's Appointments -->
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-calendar-day me-2"></i>Today's Appointments</h5>
                <a href="/admin/appointments" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                <?php if (empty($today_appointments)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No appointments scheduled for today</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Time</th>
                                    <th>Patient</th>
                                    <th>Doctor</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($today_appointments as $appointment): ?>
                                    <tr>
                                        <td>
                                            <strong><?= date('g:i A', strtotime($appointment['appointment_time'])) ?></strong>
                                        </td>
                                        <td>
                                            <div>
                                                <strong><?= htmlspecialchars($appointment['patient_first_name'] . ' ' . $appointment['patient_last_name']) ?></strong>
                                                <br><small class="text-muted"><?= htmlspecialchars($appointment['patient_id']) ?></small>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>Dr. <?= htmlspecialchars($appointment['doctor_first_name'] . ' ' . $appointment['doctor_last_name']) ?></strong>
                                                <br><small class="text-muted"><?= htmlspecialchars($appointment['specialization']) ?></small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info"><?= ucfirst(str_replace('_', ' ', $appointment['appointment_type'])) ?></span>
                                        </td>
                                        <td>
                                            <?php
                                            $statusColors = [
                                                'scheduled' => 'warning',
                                                'confirmed' => 'success',
                                                'in_progress' => 'primary',
                                                'completed' => 'success',
                                                'cancelled' => 'danger',
                                                'no_show' => 'secondary'
                                            ];
                                            $statusColor = $statusColors[$appointment['status']] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?= $statusColor ?>"><?= ucfirst(str_replace('_', ' ', $appointment['status'])) ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- System Overview -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>System Overview</h5>
            </div>
            <div class="card-body">
                <!-- Users by Role -->
                <div class="mb-4">
                    <h6>Users by Role</h6>
                    <?php foreach ($users_by_role as $role): ?>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><?= ucfirst($role['role_name']) ?>s</span>
                            <span class="badge bg-primary"><?= $role['count'] ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Appointment Status -->
                <div class="mb-4">
                    <h6>Appointment Status</h6>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Pending</span>
                        <span class="badge bg-warning"><?= $stats['pending_appointments'] ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Completed</span>
                        <span class="badge bg-success"><?= $stats['completed_appointments'] ?></span>
                    </div>
                </div>
                
                <!-- Quick Stats -->
                <div class="text-center">
                    <canvas id="statsChart" width="200" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Recent Appointments</h5>
            </div>
            <div class="card-body">
                <?php if (empty($recent_appointments)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No recent appointments</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Appointment #</th>
                                    <th>Date & Time</th>
                                    <th>Patient</th>
                                    <th>Doctor</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($recent_appointments, 0, 10) as $appointment): ?>
                                    <tr>
                                        <td>
                                            <strong><?= htmlspecialchars($appointment['appointment_number']) ?></strong>
                                        </td>
                                        <td>
                                            <div>
                                                <strong><?= date('M j, Y', strtotime($appointment['appointment_date'])) ?></strong>
                                                <br><small><?= date('g:i A', strtotime($appointment['appointment_time'])) ?></small>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <strong><?= htmlspecialchars($appointment['patient_first_name'] . ' ' . $appointment['patient_last_name']) ?></strong>
                                                <br><small class="text-muted"><?= htmlspecialchars($appointment['patient_id']) ?></small>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>Dr. <?= htmlspecialchars($appointment['doctor_first_name'] . ' ' . $appointment['doctor_last_name']) ?></strong>
                                                <br><small class="text-muted"><?= htmlspecialchars($appointment['specialization']) ?></small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info"><?= ucfirst(str_replace('_', ' ', $appointment['appointment_type'])) ?></span>
                                        </td>
                                        <td>
                                            <?php
                                            $statusColor = $statusColors[$appointment['status']] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?= $statusColor ?>"><?= ucfirst(str_replace('_', ' ', $appointment['status'])) ?></span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="/admin/appointments/<?= $appointment['id'] ?>" class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="/admin/appointments/<?= $appointment['id'] ?>/edit" class="btn btn-outline-secondary btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
// Initialize charts
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('statsChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Patients', 'Doctors', 'Today\'s Appointments'],
            datasets: [{
                data: [<?= $stats['total_patients'] ?>, <?= $stats['total_doctors'] ?>, <?= $stats['today_appointments'] ?>],
                backgroundColor: [
                    'rgba(54, 162, 235, 0.8)',
                    'rgba(255, 99, 132, 0.8)',
                    'rgba(255, 205, 86, 0.8)'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
</script>