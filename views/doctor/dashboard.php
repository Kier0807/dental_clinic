<!-- Doctor Profile Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-4">
                                <i class="fas fa-user-md fa-3x text-primary"></i>
                            </div>
                            <div>
                                <h3 class="mb-1">Dr. <?= htmlspecialchars($doctor['first_name'] . ' ' . $doctor['last_name']) ?></h3>
                                <p class="text-muted mb-1"><?= htmlspecialchars($doctor['specialization']) ?></p>
                                <p class="text-muted mb-0">
                                    <i class="fas fa-id-card me-2"></i>License: <?= htmlspecialchars($doctor['license_number']) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="d-flex justify-content-end">
                            <div class="me-3 text-center">
                                <div class="fw-bold text-primary"><?= $doctor['experience_years'] ?></div>
                                <small class="text-muted">Years Experience</small>
                            </div>
                            <div class="text-center">
                                <div class="fw-bold text-success">$<?= number_format($doctor['consultation_fee'], 2) ?></div>
                                <small class="text-muted">Consultation Fee</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <i class="fas fa-calendar-check fa-2x mb-3"></i>
                <h3 class="fw-bold"><?= number_format($stats['total_appointments']) ?></h3>
                <p class="mb-0">Total Appointments</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card success">
            <div class="card-body text-center">
                <i class="fas fa-calendar-day fa-2x mb-3"></i>
                <h3 class="fw-bold"><?= number_format($stats['today_appointments']) ?></h3>
                <p class="mb-0">Today's Appointments</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card warning">
            <div class="card-body text-center">
                <i class="fas fa-users fa-2x mb-3"></i>
                <h3 class="fw-bold"><?= number_format($stats['total_patients']) ?></h3>
                <p class="mb-0">Total Patients</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card info">
            <div class="card-body text-center">
                <i class="fas fa-notes-medical fa-2x mb-3"></i>
                <h3 class="fw-bold"><?= number_format($stats['total_consultations']) ?></h3>
                <p class="mb-0">Consultations</p>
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
                        <a href="/doctor/appointments/create" class="btn btn-primary w-100">
                            <i class="fas fa-calendar-plus"></i><br>
                            <small>New Appointment</small>
                        </a>
                    </div>
                    <div class="col-md-2 mb-2">
                        <a href="/doctor/clinical/create" class="btn btn-success w-100">
                            <i class="fas fa-notes-medical"></i><br>
                            <small>Clinical Record</small>
                        </a>
                    </div>
                    <div class="col-md-2 mb-2">
                        <a href="/doctor/prescriptions/create" class="btn btn-info w-100">
                            <i class="fas fa-prescription-bottle"></i><br>
                            <small>Prescription</small>
                        </a>
                    </div>
                    <div class="col-md-2 mb-2">
                        <a href="/doctor/patients" class="btn btn-warning w-100">
                            <i class="fas fa-user-injured"></i><br>
                            <small>View Patients</small>
                        </a>
                    </div>
                    <div class="col-md-2 mb-2">
                        <a href="/doctor/schedule" class="btn btn-secondary w-100">
                            <i class="fas fa-clock"></i><br>
                            <small>My Schedule</small>
                        </a>
                    </div>
                    <div class="col-md-2 mb-2">
                        <a href="/doctor/profile" class="btn btn-dark w-100">
                            <i class="fas fa-user"></i><br>
                            <small>Profile</small>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Today's Schedule -->
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-calendar-day me-2"></i>Today's Schedule</h5>
                <div>
                    <span class="badge bg-primary me-2"><?= date('l, F j, Y') ?></span>
                    <a href="/doctor/appointments" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
            </div>
            <div class="card-body">
                <?php if (empty($today_appointments)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No appointments scheduled for today</p>
                        <a href="/doctor/appointments/create" class="btn btn-primary">Schedule Appointment</a>
                    </div>
                <?php else: ?>
                    <div class="timeline">
                        <?php foreach ($today_appointments as $appointment): ?>
                            <div class="timeline-item mb-3">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        <div class="time-badge">
                                            <strong><?= date('g:i A', strtotime($appointment['appointment_time'])) ?></strong>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="appointment-card p-3 border rounded">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h6 class="mb-1"><?= htmlspecialchars($appointment['patient_first_name'] . ' ' . $appointment['patient_last_name']) ?></h6>
                                                    <p class="text-muted mb-1">
                                                        <i class="fas fa-id-card me-1"></i><?= htmlspecialchars($appointment['patient_id']) ?>
                                                        <i class="fas fa-phone ms-3 me-1"></i><?= htmlspecialchars($appointment['patient_phone']) ?>
                                                    </p>
                                                    <p class="mb-0">
                                                        <span class="badge bg-info me-2"><?= ucfirst(str_replace('_', ' ', $appointment['appointment_type'])) ?></span>
                                                        <?php if ($appointment['chief_complaint']): ?>
                                                            <small class="text-muted"><?= htmlspecialchars($appointment['chief_complaint']) ?></small>
                                                        <?php endif; ?>
                                                    </p>
                                                </div>
                                                <div>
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
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2 text-end">
                                        <div class="btn-group-vertical btn-group-sm">
                                            <a href="/doctor/appointments/<?= $appointment['id'] ?>" class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if ($appointment['status'] === 'scheduled'): ?>
                                                <button class="btn btn-outline-success btn-sm" onclick="updateStatus(<?= $appointment['id'] ?>, 'confirmed')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            <?php endif; ?>
                                            <?php if (in_array($appointment['status'], ['scheduled', 'confirmed'])): ?>
                                                <button class="btn btn-outline-primary btn-sm" onclick="updateStatus(<?= $appointment['id'] ?>, 'in_progress')">
                                                    <i class="fas fa-play"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Upcoming Appointments & Quick Info -->
    <div class="col-md-4 mb-4">
        <!-- Upcoming Appointments -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Upcoming Appointments</h5>
            </div>
            <div class="card-body">
                <?php if (empty($upcoming_appointments)): ?>
                    <div class="text-center py-3">
                        <i class="fas fa-calendar-plus fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">No upcoming appointments</p>
                    </div>
                <?php else: ?>
                    <?php foreach (array_slice($upcoming_appointments, 0, 5) as $appointment): ?>
                        <div class="d-flex align-items-center mb-3 p-2 border rounded">
                            <div class="me-3">
                                <div class="text-center">
                                    <div class="fw-bold text-primary"><?= date('M j', strtotime($appointment['appointment_date'])) ?></div>
                                    <small class="text-muted"><?= date('g:i A', strtotime($appointment['appointment_time'])) ?></small>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-bold"><?= htmlspecialchars($appointment['patient_first_name'] . ' ' . $appointment['patient_last_name']) ?></div>
                                <small class="text-muted"><?= ucfirst(str_replace('_', ' ', $appointment['appointment_type'])) ?></small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <div class="text-center">
                        <a href="/doctor/appointments" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Recent Patients -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-users me-2"></i>Recent Patients</h5>
            </div>
            <div class="card-body">
                <?php if (empty($recent_patients)): ?>
                    <div class="text-center py-3">
                        <i class="fas fa-user-injured fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">No patients yet</p>
                    </div>
                <?php else: ?>
                    <?php foreach (array_slice($recent_patients, 0, 5) as $patient): ?>
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3">
                                <i class="fas fa-user-circle fa-2x text-muted"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-bold"><?= htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']) ?></div>
                                <small class="text-muted"><?= htmlspecialchars($patient['patient_id']) ?></small>
                            </div>
                            <div>
                                <a href="/doctor/patients/<?= $patient['id'] ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <div class="text-center">
                        <a href="/doctor/patients" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Weekly Schedule Overview -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-calendar-week me-2"></i>This Week's Schedule</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php
                    $weekDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                    $weekStart = date('Y-m-d', strtotime('monday this week'));
                    
                    for ($i = 0; $i < 7; $i++):
                        $currentDate = date('Y-m-d', strtotime($weekStart . " +{$i} days"));
                        $dayName = $weekDays[$i];
                        $dayAppointments = array_filter($week_schedule, function($apt) use ($currentDate) {
                            return $apt['appointment_date'] === $currentDate;
                        });
                        $isToday = $currentDate === date('Y-m-d');
                    ?>
                        <div class="col-md-1 col-sm-2 mb-3">
                            <div class="text-center p-2 border rounded <?= $isToday ? 'bg-primary text-white' : '' ?>">
                                <div class="fw-bold"><?= substr($dayName, 0, 3) ?></div>
                                <div class="small"><?= date('j', strtotime($currentDate)) ?></div>
                                <div class="mt-2">
                                    <span class="badge <?= $isToday ? 'bg-light text-primary' : 'bg-primary' ?>">
                                        <?= count($dayAppointments) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline-item {
    position: relative;
}
.time-badge {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 8px 12px;
    border-radius: 10px;
    text-align: center;
    font-size: 0.9em;
}
.appointment-card {
    background: #f8f9fa;
    border-left: 4px solid #667eea !important;
}
</style>

<script>
function updateStatus(appointmentId, status) {
    if (confirm('Are you sure you want to update this appointment status?')) {
        fetch(`/doctor/appointments/${appointmentId}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ status: status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error updating appointment status');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error updating appointment status');
        });
    }
}
</script>