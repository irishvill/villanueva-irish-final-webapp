<?php
require_once '../../config/db.php';
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// ===== SUMMARY TOTALS =====
$totalCourses = $pdo->query("SELECT COUNT(course_id) FROM courses")->fetchColumn();
$totalSessions = $pdo->query("SELECT COUNT(session_id) FROM training_sessions")->fetchColumn();
$totalEnrollments = $pdo->query("SELECT COUNT(enrollment_id) FROM enrollments")->fetchColumn();
$totalAttendance = $pdo->query("SELECT COUNT(attendance_id) FROM attendance")->fetchColumn();

// ===== DATA FOR CHARTS =====
  $courseData = $pdo->query("
      SELECT c.course_title AS course, COUNT(e.enrollment_id) AS total
      FROM courses c
      LEFT JOIN training_sessions s ON s.course_id = c.course_id
      LEFT JOIN enrollments e ON e.session_id = s.session_id
      GROUP BY c.course_title
      ORDER BY total DESC
  ")->fetchAll(PDO::FETCH_ASSOC);

  $attendanceData = $pdo->query("
      SELECT attendance_status AS status, COUNT(*) AS count
      FROM attendance
      GROUP BY attendance_status
  ")->fetchAll(PDO::FETCH_ASSOC);

  $completionData = $pdo->query("
      SELECT status, COUNT(*) AS count
      FROM enrollments
      GROUP BY status
  ")->fetchAll(PDO::FETCH_ASSOC);
  ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ETMS Reports & Analytics</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
  body { 
    background-color: #fff6f9; 
    font-family: 'Poppins', sans-serif; 
    color: #4a4a4a; 
    padding-bottom: 50px;
  }

  .navbar { 
    background: linear-gradient(90deg, #f8a5c2, #f78fb3); 
  }
  .navbar .navbar-brand { 
    font-weight: bold; 
  }
  .navbar a { 
    color: white !important; 
  }

  h3 { color: #d63071; font-weight: 600; }
  .text-pink { color: #d63071; }

  .summary-card {
    color: white;
    border: none;
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    transition: 0.3s;
    text-align: center;
  }
  .summary-card:hover {
    transform: scale(1.05);
  }

  .bg-courses { background-color: #f8a5c2; }
  .bg-sessions { background-color: #f78fb3; }
  .bg-enrollments { background-color: #f3a683; }
  .bg-attendance { background-color: #786fa6; }

  .card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    transition: 0.3s;
    height: 100%;
  }
  .card:hover {
    transform: translateY(-4px);
  }
  .card-header {
    border-top-left-radius: 15px !important;
    border-top-right-radius: 15px !important;
    font-weight: bold;
  }

  canvas {
    width: 100% !important;
    height: 320px !important;
  }

  @media (max-width: 768px) {
    h3 {
      font-size: 1.4rem;
      text-align: center;
    }

    .summary-card h2 {
      font-size: 1.6rem;
    }

    .summary-card h5 {
      font-size: 1rem;
    }

    .card-header {
      font-size: 1rem;
      text-align: center;
    }

    .navbar .navbar-brand {
      font-size: 1rem;
    }

    canvas {
      height: 250px !important;
    }

    .row.text-center.mb-4 {
      display: flex;
      flex-wrap: wrap;
    }
  }

  @media (max-width: 576px) {
    .summary-card {
      margin-bottom: 15px;
    }
    .card {
      margin-bottom: 20px;
    }
  }
</style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="dashboard_admin.php">← Back to Dashboard</a>
    </div>
  </nav>

  <div class="container mt-4">
    <h3 class="mb-2 text-center">📊 Training Reports & Analytics</h3>
    <p class="text-muted text-center mb-4">Overview of training performance, attendance, and completion insights.</p>

    <!-- SUMMARY CARDS -->
    <div class="row text-center mb-4 g-3">
      <div class="col-lg-3 col-md-6 col-sm-12">
        <div class="summary-card bg-courses">
          <h5>Courses</h5>
          <h2><?= $totalCourses ?></h2>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-12">
        <div class="summary-card bg-sessions">
          <h5>Sessions</h5>
          <h2><?= $totalSessions ?></h2>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-12">
        <div class="summary-card bg-enrollments">
          <h5>Enrollments</h5>
          <h2><?= $totalEnrollments ?></h2>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-12">
        <div class="summary-card bg-attendance">
          <h5>Attendance</h5>
          <h2><?= $totalAttendance ?></h2>
        </div>
      </div>
    </div>

    <!-- CHARTS -->
    <div class="row g-4">
      <!-- Chart 1: Enrollments per Course -->
      <div class="col-lg-6 col-md-12">
        <div class="card">
          <div class="card-header text-white" style="background-color:#f8a5c2;">Enrollments per Course</div>
          <div class="card-body"><canvas id="courseChart"></canvas></div>
        </div>
      </div>

      <!-- Chart 2: Attendance Summary -->
      <div class="col-lg-6 col-md-12">
        <div class="card">
          <div class="card-header text-white" style="background-color:#f78fb3;">Attendance Summary</div>
          <div class="card-body"><canvas id="attendanceChart"></canvas></div>
        </div>
      </div>

      <!-- Chart 3: Completion Heatmap -->
      <div class="col-lg-6 col-md-12">
        <div class="card">
          <div class="card-header text-white" style="background-color:#786fa6;">Training Completion</div>
          <div class="card-body"><canvas id="completionChart"></canvas></div>
        </div>
      </div>
    </div>
  </div>

<script>
  const courseLabels = <?= json_encode(array_column($courseData, 'course')) ?>;
  const courseValues = <?= json_encode(array_column($courseData, 'total')) ?>;
  const attendanceLabels = <?= json_encode(array_column($attendanceData, 'status')) ?>;
  const attendanceValues = <?= json_encode(array_column($attendanceData, 'count')) ?>;
  const completionLabels = <?= json_encode(array_column($completionData, 'status')) ?>;
  const completionValues = <?= json_encode(array_column($completionData, 'count')) ?>;

  // Chart 1: Enrollments per Course
  new Chart(document.getElementById('courseChart'), {
    type: 'bar',
    data: { 
      labels: courseLabels, 
      datasets:[{ 
        label:'Enrollments', 
        data: courseValues, 
        backgroundColor:'#f8a5c2' 
      }] 
    },
    options: { 
      responsive:true, 
      maintainAspectRatio:false, 
      scales:{ 
        y:{beginAtZero:true}, 
        x:{ticks:{autoSkip:false,maxRotation:45,minRotation:45}} 
      } 
    }
  });

  // Chart 2: Attendance Summary
  new Chart(document.getElementById('attendanceChart'), {
    type:'doughnut',
    data:{ 
      labels:attendanceLabels, 
      datasets:[{data:attendanceValues, backgroundColor:['#f8a5c2','#f3a683','#786fa6','#f78fb3']}] 
    },
    options:{ responsive:true, maintainAspectRatio:false }
  });

  // Chart 3: Completion Heatmap
  new Chart(document.getElementById('completionChart'), {
    type:'pie',
    data:{ 
      labels:completionLabels, 
      datasets:[{data:completionValues, backgroundColor:['#f8a5c2','#f78fb3','#786fa6']}] 
    },
    options:{ responsive:true, maintainAspectRatio:false }
  });

  // auto-refresh every 30s
  setInterval(() => location.reload(), 30000);
  </script>
</body>
</html>
