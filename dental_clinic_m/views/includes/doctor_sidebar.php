<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
    <div class="position-sticky pt-3">
        <div class="text-center mb-3">
            <i class="fas fa-user-md fa-3x text-success"></i>
            <h6 class="mt-2">Doctor Portal</h6>
            <small class="text-muted">Dr. <?php echo htmlspecialchars($doctor['last_name']); ?></small>
        </div>
        <hr>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-stethoscope"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="appointments.php">
                    <i class="fas fa-calendar-check"></i> My Schedule
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="patients.php">
                    <i class="fas fa-user-injured"></i> Patients
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="clinical_notes.php">
                    <i class="fas fa-notes-medical"></i> Clinical Notes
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
                <a class="nav-link" href="inventory.php">
                    <i class="fas fa-boxes"></i> View Inventory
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
