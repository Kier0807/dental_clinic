<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
    <div class="position-sticky pt-3">
        <div class="text-center mb-3">
            <i class="fas fa-user fa-3x text-info"></i>
            <h6 class="mt-2">Patient Portal</h6>
            <small class="text-muted"><?php echo htmlspecialchars($patient['patient_number']); ?></small>
        </div>
        <hr>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="book_appointment.php">
                    <i class="fas fa-calendar-plus"></i> Book Appointment
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="appointments.php">
                    <i class="fas fa-calendar-check"></i> My Appointments
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="medical_records.php">
                    <i class="fas fa-file-medical"></i> Medical Records
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="treatment_plans.php">
                    <i class="fas fa-clipboard-list"></i> Treatment Plans
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="prescriptions.php">
                    <i class="fas fa-prescription"></i> Prescriptions
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="bills.php">
                    <i class="fas fa-file-invoice-dollar"></i> Billing
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="messages.php">
                    <i class="fas fa-envelope"></i> Messages
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="profile.php">
                    <i class="fas fa-user-circle"></i> My Profile
                </a>
            </li>
        </ul>
    </div>
</nav>
