<?php 
require_once '../../config/db.php';
require_once '../../helpers/auth.php';
require_role('admin');

// ===== Dashboard Data Fetching =====

// 1️⃣ Attendance summary
  $attendanceData = $pdo->query("
    SELECT attendance_status AS status, COUNT(*) AS total
    FROM attendance
    GROUP BY attendance_status
  ")->fetchAll(PDO::FETCH_ASSOC);

// 2️⃣ Enrollments per course
  $enrollmentData = $pdo->query("
    SELECT c.course_title, COUNT(e.enrollment_id) AS total
    FROM enrollments e
    JOIN training_sessions ts ON e.session_id = ts.session_id
    JOIN courses c ON ts.course_id = c.course_id
    GROUP BY c.course_title
    ORDER BY total DESC
    LIMIT 6
  ")->fetchAll(PDO::FETCH_ASSOC);

// 3️⃣ Monthly sessions
  $sessionData = $pdo->query("
    SELECT DATE_FORMAT(session_date, '%Y-%m') AS month, COUNT(*) AS total
    FROM training_sessions
    GROUP BY month
    ORDER BY month ASC
  ")->fetchAll(PDO::FETCH_ASSOC);

  $attendance_labels = array_column($attendanceData, 'status');
  $attendance_counts = array_column($attendanceData, 'total');
  $enrollment_labels = array_column($enrollmentData, 'course_title');
  $enrollment_counts = array_column($enrollmentData, 'total');
  $session_labels = array_column($sessionData, 'month');
  $session_counts = array_column($sessionData, 'total');
  ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ETMS Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a2b5f6c1b2.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<style>
  body {
    background-color: #fff6f9;
    font-family: 'Poppins', sans-serif;
    color: #4a4a4a;
    margin: 0;
    padding: 0;
    overflow-x: hidden;
  }

  /* ===== Sidebar ===== */
  .sidebar {
    width: 260px;
    height: 100vh;
    background: linear-gradient(180deg, #f8a5c2, #f78fb3);
    color: white;
    position: fixed;
    top: 0;
    left: 0;
    padding-top: 30px;
    box-shadow: 3px 0 12px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    z-index: 1000;
  }

  .sidebar h4 {
    text-align: center;
    font-weight: bold;
    margin-bottom: 25px;
    font-size: 1.4rem;
    letter-spacing: 1px;
  }

  .sidebar a {
    display: block;
    color: #fff;
    text-decoration: none;
    padding: 12px 25px;
    border-radius: 12px;
    margin: 8px 15px;
    font-weight: 500;
    transition: all 0.3s ease;
  }

  .sidebar a i {
    width: 25px;
  }

  .sidebar a:hover,
  .sidebar a.active {
    background: rgba(255,255,255,0.25);
    transform: translateX(4px);
  }

  .sidebar a.logout {
    background-color: #ff8fa3;
    font-weight: bold;
    text-align: center;
    margin-top: 20px;
  }

  /* ===== Main Content ===== */
  .main {
    margin-left: 270px;
    padding: 40px;
    transition: all 0.3s ease;
  }

  .main h2 {
    color: #d63384;
    font-weight: 700;
  }

  /* ===== Summary Cards ===== */
  .summary-card {
    border-radius: 18px;
    padding: 20px;
    color: white;
    font-weight: 600;
    text-align: center;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    transition: transform 0.3s;
  }
  .summary-card:hover { transform: scale(1.05); }

  .bg-courses, .bg-employees, .bg-trainings, .bg-attendance { background: #f8a5c2; }

  /* ===== Toggle Button ===== */
  .toggle-btn {
    display: none;
    position: fixed;
    top: 15px;
    left: 15px;
    z-index: 1100;
    background: #f78fb3;
    border: none;
    color: white;
    padding: 10px 12px;
    border-radius: 8px;
    font-size: 20px;
  }

  /* ===== Responsive ===== */
  @media (max-width: 992px) {
    .sidebar {
      left: -260px;
      width: 240px;
      transition: left 0.3s ease;
    }
    .sidebar.active { left: 0; }

    .toggle-btn { display: block; }

    .main { margin-left: 0 !important; padding: 20px; }

    .row.text-center.mb-4 {
      display: flex; flex-wrap: wrap; justify-content: center;
    }

    .row.text-center.mb-4 .col-md-3 {
      flex: 0 0 45%; max-width: 45%; margin: 10px;
    }
  }

  canvas { width: 100% !important; height: auto !important; }
  .card canvas { max-height: 300px; }

  @media (max-width: 576px) {
    .row.text-center.mb-4 .col-md-3 {
      flex: 0 0 90%; max-width: 90%; margin: 10px auto;
    }
    .card h5 { font-size: 1rem; }
    .summary-card h2 { font-size: 1.5rem; }
    .main { padding: 15px; }
  }
</style>
</head>
<body>

  <!-- Toggle Button -->
  <button class="toggle-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>

  <!-- SIDEBAR -->
  <div class="sidebar" id="sidebar">
    <h4><i class="fa-solid fa-user-gear"></i> Admin Panel</h4>
    <a href="dashboard_admin.php" class="active"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
    <a href="manage_courses.php"><i class="fa-solid fa-book"></i> Manage Courses</a>
    <a href="manage_users.php"><i class="fa-solid fa-users"></i> Manage Employees</a>
    <a href="manage_trainings.php"><i class="fa-solid fa-folder-open"></i> Enrollments</a>
    <a href="record_attendance.php"><i class="fa-solid fa-calendar-check"></i> Attendance</a>
    <a href="reports.php"><i class="fa-solid fa-chart-pie"></i> Reports</a>
    <a href="../logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
  </div>

  <!-- MAIN CONTENT -->
  <div class="main">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2>Welcome, Admin</h2>
        <p class="text-muted mb-0">Email: <strong><?= htmlspecialchars($_SESSION['user']['email']); ?></strong></p>
      </div>
    </div>

    <!-- SUMMARY CARDS -->
    <?php
    $totalCourses = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
    $totalEmployees = $pdo->query("SELECT COUNT(*) FROM employee_info")->fetchColumn();
    $totalTrainings = $pdo->query("SELECT COUNT(*) FROM training_sessions")->fetchColumn();
    $totalAttendance = $pdo->query("SELECT COUNT(*) FROM attendance")->fetchColumn();
    ?>
    <div class="row text-center mb-4">
      <div class="col-md-3 mb-3"><div class="summary-card bg-courses"><h5>Courses</h5><h2><?= $totalCourses ?></h2></div></div>
      <div class="col-md-3 mb-3"><div class="summary-card bg-employees"><h5>Employees</h5><h2><?= $totalEmployees ?></h2></div></div>
      <div class="col-md-3 mb-3"><div class="summary-card bg-trainings"><h5>Trainings</h5><h2><?= $totalTrainings ?></h2></div></div>
      <div class="col-md-3 mb-3"><div class="summary-card bg-attendance"><h5>Attendance</h5><h2><?= $totalAttendance ?></h2></div></div>
    </div>

    <!-- CHARTS -->
    <div class="row mt-4">
      <div class="col-md-6 mb-4">
        <div class="card p-3">
          <h5 class="text-center">Attendance Summary</h5>
          <canvas id="attendanceChart"></canvas>
        </div>
      </div>
      <div class="col-md-6 mb-4">
        <div class="card p-3">
          <h5 class="text-center">Enrollments per Course</h5>
          <canvas id="enrollmentChart"></canvas>
        </div>
      </div>
    </div>

    <div class="row mt-4">
      <div class="col-md-12 mb-4">
        <div class="card p-3">
          <h5 class="text-center">Monthly Training Sessions</h5>
          <canvas id="sessionChart"></canvas>
        </div>
      </div>
    </div>
  </div>

<!-- ===== Scripts ===== -->
<script>
  function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('active');
  }

  // ===== Charts =====
  const attendanceChart = new Chart(document.getElementById('attendanceChart'), {
    type: 'pie',
    data: {
      labels: <?= json_encode($attendance_labels) ?>,
      datasets: [{ data: <?= json_encode($attendance_counts) ?>, backgroundColor: ['#f78fb3', '#ffb6c1', '#ffcce7'] }]
    },
    options: { plugins: { legend: { position: 'bottom' } } }
  });

  const enrollmentChart = new Chart(document.getElementById('enrollmentChart'), {
    type: 'bar',
    data: {
      labels: <?= json_encode($enrollment_labels) ?>,
      datasets: [{ label: 'Enrollments', data: <?= json_encode($enrollment_counts) ?>, backgroundColor: '#f78fb3', borderRadius: 6 }]
    },
    options: { scales: { y: { beginAtZero: true } }, plugins: { legend: { display: false } } }
  });

  const sessionChart = new Chart(document.getElementById('sessionChart'), {
    type: 'line',
    data: {
      labels: <?= json_encode($session_labels) ?>,
      datasets: [{ label: 'Training Sessions', data: <?= json_encode($session_counts) ?>, borderColor: '#e75480', backgroundColor: 'rgba(255,182,193,0.4)', fill: true, tension: 0.4 }]
    },
    options: { plugins: { legend: { position: 'bottom' } }, scales: { y: { beginAtZero: true }, x: { title: { display: true, text: 'Month' } } } }
  });
</script>
</body>
</html>
