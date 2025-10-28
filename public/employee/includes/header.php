<?php
// public/employee/includes/header.php
?>
<nav class="navbar navbar-expand-lg mb-4" style="
  background: linear-gradient(90deg, #f9a1c6 0%, #fcbad3 100%);
  box-shadow: 0 4px 10px rgba(249, 161, 198, 0.3);
">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="dashboard_employee.php" 
       style="color: #fff; font-family: 'Poppins', sans-serif;">
      🌸 ETMS - Employee
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link fw-medium" href="enrollments.php" style="color: #fff;">Enrollments</a>
        </li>
        <li class="nav-item">
          <a class="nav-link fw-medium" href="attendance_view.php" style="color: #fff;">Attendance</a>
        </li>
      </ul>

      <div class="d-flex align-items-center">
        <span class="me-3 fw-semibold" style="color: #fff;">
          <?php echo htmlspecialchars($_SESSION['user']['email'] ?? ''); ?>
        </span>
        <a href="../logout.php" class="btn btn-light btn-sm fw-semibold" 
           style="border-radius: 20px; color: #e75480; border: none;">
          Logout
        </a>
      </div>
    </div>
  </div>
</nav>
