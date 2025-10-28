<?php
require_once '../../config/db.php';
require_once '../../helpers/auth.php';
require_role('employee');

// Fetch employee info
$user_id = $_SESSION['user']['user_id'];
$stmt = $pdo->prepare("SELECT * FROM employee_info WHERE user_id = ?");
$stmt->execute([$user_id]);
$employee = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$employee) {
  die("Employee profile not found.");
}
$employee_id = $employee['employee_id'];

// Total Enrollments
$stmt = $pdo->prepare("SELECT COUNT(*) FROM enrollments WHERE employee_id = ?");
$stmt->execute([$employee_id]);
$total_enrollments = $stmt->fetchColumn();

// Attendance Summary
$stmt = $pdo->prepare("
  SELECT attendance_status, COUNT(*) AS total
  FROM attendance a
  JOIN enrollments e ON a.enrollment_id = e.enrollment_id
  WHERE e.employee_id = ?
  GROUP BY attendance_status
");
$stmt->execute([$employee_id]);
$attendance_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
$att_labels = array_column($attendance_data, 'attendance_status');
$att_counts = array_column($attendance_data, 'total');

// Upcoming Session
$stmt = $pdo->prepare("
  SELECT ts.session_title, ts.session_date, ts.session_time, c.course_title
  FROM enrollments e
  JOIN training_sessions ts ON e.session_id = ts.session_id
  JOIN courses c ON ts.course_id = c.course_id
  WHERE e.employee_id = ? AND ts.session_date >= CURDATE()
  ORDER BY ts.session_date ASC
  LIMIT 1
");
$stmt->execute([$employee_id]);
$upcoming = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Employee Dashboard - ETMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
  body {
    font-family: 'Poppins', sans-serif;
    background-color: #fff6f9;
    display: flex;
    min-height: 100vh;
    flex-direction: column;
  }

  /* ===== Sidebar ===== */
  .sidebar {
    width: 250px;
    background: linear-gradient(180deg, #ffb6c1, #ffd6e0, #ffe6f2);
    color: #5a4a4a;
    height: 100vh;
    position: fixed;
    padding-top: 25px;
    box-shadow: 4px 0 12px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    z-index: 1000;
  }

  .sidebar h4 {
    text-align: center;
    color: #d63384;
    font-weight: 700;
    margin-bottom: 20px;
  }

  .sidebar a {
    color: #6d214f;
    display: block;
    padding: 12px 20px;
    text-decoration: none;
    border-radius: 12px;
    margin: 8px 10px;
    transition: 0.3s;
  }

  .sidebar a:hover, .sidebar a.active {
    background-color: #f78fb3;
    color: white;
  }

  .logout-btn {
    background-color: #f78fb3;
    border: none;
    color: white;
    border-radius: 10px;
    padding: 8px 12px;
    transition: 0.3s;
  }
  .logout-btn:hover {
    background-color: #ff9ebb;
    color: #fff;
  }

  /* ===== Main Content ===== */
  .main {
    margin-left: 250px;
    padding: 40px;
    width: calc(100% - 250px);
    transition: all 0.3s ease;
  }

  .main h2 {
    color: #d63384;
    font-weight: 700;
  }

  .card {
    border-radius: 20px;
    background-color: #fff0f5;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    border: none;
    transition: transform 0.2s ease-in-out;
  }

  .card:hover {
    transform: translateY(-5px);
  }

  .card h5 {
    color: #b23a8a;
  }

  /* ===== Mobile Responsiveness ===== */
  @media (max-width: 992px) {
    body {
      flex-direction: column;
    }

    .sidebar {
      position: relative;
      width: 100%;
      height: auto;
      box-shadow: none;
      text-align: center;
      padding-bottom: 15px;
    }

    .sidebar a {
      display: inline-block;
      margin: 5px;
    }

    .main {
      margin-left: 0;
      width: 100%;
      padding: 20px;
    }

    .card {
      margin-bottom: 20px;
    }
  }

  @media (max-width: 576px) {
    .main h2 {
      font-size: 1.4rem;
    }
    .card h5 {
      font-size: 1rem;
    }
    .card h2 {
      font-size: 1.5rem;
    }
  }
</style>
</head>
<body>

  <!-- SIDEBAR -->
  <div class="sidebar">
    <h4>👷 ETMS Employee</h4>
    <a href="dashboard_employee.php" class="active">Dashboard</a>
    <a href="enrollments.php">My Enrollments</a>
    <a href="attendance_view.php">My Attendance</a>
    <hr class="bg-light">
    <a href="../logout.php" class="logout-btn text-center d-block mt-2">Logout</a>
  </div>

  <!-- MAIN CONTENT -->
  <div class="main">
    <h2>Welcome, <?= htmlspecialchars($employee['emp_fname'].' '.$employee['emp_lname']); ?> 💖</h2>
    <p class="text-muted">Email: <?= htmlspecialchars($_SESSION['user']['email']); ?></p>

    <!-- DASHBOARD CARDS -->
    <div class="row g-4 mt-3">
      <div class="col-md-4 col-sm-6">
        <div class="card text-center p-4">
          <h5>Total Enrollments</h5>
          <h2 class="text-primary"><?= $total_enrollments ?></h2>
        </div>
      </div>
      <div class="col-md-4 col-sm-6">
        <div class="card text-center p-4">
          <h5>Total Attendance Records</h5>
          <h2 class="text-success"><?= array_sum($att_counts) ?: 0 ?></h2>
        </div>
      </div>
      <div class="col-md-4 col-sm-12">
        <div class="card text-center p-4">
          <h5>Upcoming Session</h5>
          <?php if ($upcoming): ?>
            <p class="mt-2"><strong><?= htmlspecialchars($upcoming['course_title']); ?></strong><br>
            <?= htmlspecialchars($upcoming['session_title']); ?><br>
            <small><?= htmlspecialchars($upcoming['session_date'].' '.$upcoming['session_time']); ?></small></p>
          <?php else: ?>
            <p class="text-muted mt-3">No upcoming sessions</p>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- CHART SECTION -->
    <div class="row mt-5">
      <div class="col-md-6 col-sm-12 mb-4">
        <div class="card p-4">
          <h5 class="text-center mb-3">📊 Attendance Summary</h5>
          <canvas id="attendanceChart" height="220"></canvas>
        </div>
      </div>
      <div class="col-md-6 col-sm-12">
        <div class="card p-4 text-center">
          <h5 class="text-center mb-3">💡 Motivation</h5>
          <blockquote class="blockquote text-muted">
            “Continuous learning is the key to success — keep growing, keep shining! ✨”
          </blockquote>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== Chart.js Script ===== -->
  <script>
  const ctx = document.getElementById('attendanceChart');
  new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: <?= json_encode($att_labels) ?>,
      datasets: [{
        data: <?= json_encode($att_counts) ?>,
        backgroundColor: ['#f78fb3', '#ffb6c1', '#ffcce7'],
        borderWidth: 1
      }]
    },
    options: {
      plugins: { legend: { position: 'bottom' } },
      responsive: true,
      maintainAspectRatio: false
    }
  });
  </script>

</body>
</html>
