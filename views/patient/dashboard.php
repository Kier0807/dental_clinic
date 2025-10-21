<!-- Patient Profile Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-4">
                                <i class="fas fa-user-circle fa-3x text-primary"></i>
                            </div>
                            <div>
                                <h3 class="mb-1"><?= htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']) ?></h3>
                                <p class="text-muted mb-1">
                                    <i class="fas fa-id-card me-2"></i>Patient ID: <?= htmlspecialchars($patient['patient_id']) ?>
                                </p>
                                <p class="text-muted mb-0">
                                    <i class="fas fa-envelope me-2"></i><?= htmlspecialchars($patient['email']) ?>
                                    <?php if ($patient['phone']): ?>
                                        <i class="fas fa-phone ms-3 me-2"></i><?= htmlspecialchars($patient['phone']) ?>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <?php if ($next_appointment): ?>
                            <div class="next-appointment p-3 border rounded bg-light">
                                <div class="text-center">
                                    <div class="fw-bold text-primary">Next Appointment</div>
                                    <div class="h5 mb-1"><?= date('M j, Y', strtotime($next_appointment['appointment_date'])) ?></div>
                                    <div class="text-muted"><?= date('g:i A', strtotime($next_appointment['appointment_time'])) ?></div>
                                    <small class="text-muted">Dr. <?= htmlspecialchars($next_appointment['doctor_first_name'] . ' ' . $next_appointment['doctor_last_name']) ?></small>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="text-center">
                                <p class="text-muted mb-2">No upcoming appointments</p>
                                <a href="/patient/appointments/create" class="btn btn-primary">Book Appointment</a>
                            </div>
                        <?php endif; ?>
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
                <h3 class="fw-bold"><?= number_format($appointment_stats['total']) ?></h3>
                <p class="mb-0">Total Appointments</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card success">
            <div class="card-body text-center">
                <i class="fas fa-check-circle fa-2x mb-3"></i>
                <h3 class="fw-bold"><?= number_format($appointment_stats['by_status']['completed'] ?? 0) ?></h3>
                <p class="mb-0">Completed</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card warning">
            <div class="card-body text-center">
                <i class="fas fa-clock fa-2x mb-3"></i>
                <h3 class="fw-bold"><?= number_format($appointment_stats['by_status']['scheduled'] ?? 0) ?></h3>
                <p class="mb-0">Scheduled</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card info">
            <div class="card-body text-center">
                <i class="fas fa-calendar-day fa-2x mb-3"></i>
                <h3 class="fw-bold"><?= number_format($appointment_stats['this_month']) ?></h3>
                <p class="mb-0">This Month</p>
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
                        <a href="/patient/appointments/create" class="btn btn-primary w-100">
                            <i class="fas fa-calendar-plus"></i><br>
                            <small>Book Appointment</small>
                        </a>
                    </div>
                    <div class="col-md-2 mb-2">
                        <a href="/patient/medical-records" class="btn btn-success w-100">
                            <i class="fas fa-file-medical"></i><br>
                            <small>Medical Records</small>
                        </a>
                    </div>
                    <div class="col-md-2 mb-2">
                        <a href="/patient/prescriptions" class="btn btn-info w-100">
                            <i class="fas fa-prescription-bottle"></i><br>
                            <small>Prescriptions</small>
                        </a>
                    </div>
                    <div class="col-md-2 mb-2">
                        <a href="/patient/bills" class="btn btn-warning w-100">
                            <i class="fas fa-file-invoice-dollar"></i><br>
                            <small>Bills</small>
                        </a>
                    </div>
                    <div class="col-md-2 mb-2">
                        <a href="/patient/messages" class="btn btn-secondary w-100">
                            <i class="fas fa-envelope"></i><br>
                            <small>Messages</small>
                        </a>
                    </div>
                    <div class="col-md-2 mb-2">
                        <a href="/patient/profile" class="btn btn-dark w-100">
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
    <!-- Upcoming Appointments -->
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Upcoming Appointments</h5>
                <a href="/patient/appointments" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                <?php if (empty($upcoming_appointments)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <p class="text-muted mb-3">No upcoming appointments scheduled</p>
                        <a href="/patient/appointments/create" class="btn btn-primary">Book Your First Appointment</a>
                    </div>
                <?php else: ?>
                    <div class="appointment-list">
                        <?php foreach ($upcoming_appointments as $appointment): ?>
                            <div class="appointment-item p-3 border rounded mb-3">
                                <div class="row align-items-center">
                                    <div class="col-md-3">
                                        <div class="appointment-date text-center">
                                            <div class="date-card p-2 bg-primary text-white rounded">
                                                <div class="fw-bold"><?= date('M', strtotime($appointment['appointment_date'])) ?></div>
                                                <div class="h4 mb-0"><?= date('j', strtotime($appointment['appointment_date'])) ?></div>
                                                <div class="small"><?= date('Y', strtotime($appointment['appointment_date'])) ?></div>
                                            </div>
                                            <div class="mt-2">
                                                <strong><?= date('g:i A', strtotime($appointment['appointment_time'])) ?></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div>
                                            <h6 class="mb-1">Dr. <?= htmlspecialchars($appointment['doctor_first_name'] . ' ' . $appointment['doctor_last_name']) ?></h6>
                                            <p class="text-muted mb-1"><?= htmlspecialchars($appointment['specialization']) ?></p>
                                            <p class="mb-0">
                                                <span class="badge bg-info me-2"><?= ucfirst(str_replace('_', ' ', $appointment['appointment_type'])) ?></span>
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
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 text-end">
                                        <div class="btn-group-vertical btn-group-sm">
                                            <a href="/patient/appointments/<?= $appointment['id'] ?>" class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                            <?php if (in_array($appointment['status'], ['scheduled', 'confirmed'])): ?>
                                                <a href="/patient/appointments/<?= $appointment['id'] ?>/reschedule" class="btn btn-outline-warning btn-sm">
                                                    <i class="fas fa-edit"></i> Reschedule
                                                </a>
                                                <button class="btn btn-outline-danger btn-sm" onclick="cancelAppointment(<?= $appointment['id'] ?>)">
                                                    <i class="fas fa-times"></i> Cancel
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
    
    <!-- Health Summary & Quick Info -->
    <div class="col-md-4 mb-4">
        <!-- Health Summary -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-heartbeat me-2"></i>Health Summary</h5>
            </div>
            <div class="card-body">
                <div class="health-info">
                    <?php if ($patient['blood_group']): ?>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><i class="fas fa-tint me-2 text-danger"></i>Blood Group</span>
                            <span class="fw-bold"><?= htmlspecialchars($patient['blood_group']) ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($patient['allergies']): ?>
                        <div class="mb-3">
                            <div class="fw-bold text-warning mb-1">
                                <i class="fas fa-exclamation-triangle me-2"></i>Allergies
                            </div>
                            <div class="small text-muted"><?= htmlspecialchars($patient['allergies']) ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($patient['insurance_provider']): ?>
                        <div class="mb-3">
                            <div class="fw-bold mb-1">
                                <i class="fas fa-shield-alt me-2 text-success"></i>Insurance
                            </div>
                            <div class="small text-muted">
                                <?= htmlspecialchars($patient['insurance_provider']) ?>
                                <?php if ($patient['insurance_number']): ?>
                                    <br>Policy: <?= htmlspecialchars($patient['insurance_number']) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($patient['emergency_contact_name']): ?>
                        <div class="mb-3">
                            <div class="fw-bold mb-1">
                                <i class="fas fa-phone me-2 text-info"></i>Emergency Contact
                            </div>
                            <div class="small text-muted">
                                <?= htmlspecialchars($patient['emergency_contact_name']) ?>
                                <?php if ($patient['emergency_contact_phone']): ?>
                                    <br><?= htmlspecialchars($patient['emergency_contact_phone']) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="text-center mt-3">
                    <a href="/patient/profile" class="btn btn-sm btn-outline-primary">Update Health Info</a>
                </div>
            </div>
        </div>
        
        <!-- Recent Activity -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Recent Activity</h5>
            </div>
            <div class="card-body">
                <?php if (empty($appointment_history)): ?>
                    <div class="text-center py-3">
                        <i class="fas fa-clipboard-list fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">No appointment history</p>
                    </div>
                <?php else: ?>
                    <?php foreach (array_slice($appointment_history, 0, 5) as $appointment): ?>
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3">
                                <div class="activity-icon">
                                    <?php if ($appointment['status'] === 'completed'): ?>
                                        <i class="fas fa-check-circle text-success"></i>
                                    <?php elseif ($appointment['status'] === 'cancelled'): ?>
                                        <i class="fas fa-times-circle text-danger"></i>
                                    <?php else: ?>
                                        <i class="fas fa-clock text-warning"></i>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="small fw-bold"><?= date('M j, Y', strtotime($appointment['appointment_date'])) ?></div>
                                <div class="small text-muted">
                                    Dr. <?= htmlspecialchars($appointment['doctor_first_name'] . ' ' . $appointment['doctor_last_name']) ?>
                                </div>
                                <div class="small text-muted"><?= ucfirst(str_replace('_', ' ', $appointment['appointment_type'])) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <div class="text-center">
                        <a href="/patient/appointments" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Health Tips -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Dental Health Tips</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <div class="tip-card text-center p-3 border rounded">
                            <i class="fas fa-tooth fa-2x text-primary mb-2"></i>
                            <h6>Brush Twice Daily</h6>
                            <small class="text-muted">Use fluoride toothpaste and brush for at least 2 minutes</small>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="tip-card text-center p-3 border rounded">
                            <i class="fas fa-cut fa-2x text-success mb-2"></i>
                            <h6>Floss Daily</h6>
                            <small class="text-muted">Clean between teeth to remove plaque and food particles</small>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="tip-card text-center p-3 border rounded">
                            <i class="fas fa-apple-alt fa-2x text-warning mb-2"></i>
                            <h6>Healthy Diet</h6>
                            <small class="text-muted">Limit sugary snacks and drinks, eat calcium-rich foods</small>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="tip-card text-center p-3 border rounded">
                            <i class="fas fa-calendar-check fa-2x text-info mb-2"></i>
                            <h6>Regular Checkups</h6>
                            <small class="text-muted">Visit your dentist every 6 months for cleanings and exams</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.appointment-item {
    background: #f8f9fa;
    border-left: 4px solid #667eea !important;
    transition: transform 0.2s;
}
.appointment-item:hover {
    transform: translateX(5px);
}
.date-card {
    width: 60px;
    margin: 0 auto;
}
.health-info .fw-bold {
    color: #495057;
}
.tip-card {
    background: #f8f9fa;
    transition: transform 0.2s;
}
.tip-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
</style>

<script>
function cancelAppointment(appointmentId) {
    const reason = prompt('Please provide a reason for cancellation (optional):');
    
    if (confirm('Are you sure you want to cancel this appointment?')) {
        fetch(`/patient/appointments/${appointmentId}/cancel`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ reason: reason })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error cancelling appointment: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error cancelling appointment');
        });
    }
}
</script>