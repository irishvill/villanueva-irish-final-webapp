<?php
require_once '../../config/db.php';
require_once '../../helpers/auth.php';
require_role('trainer');

$user_id = $_SESSION['user']['user_id'];
$stmt = $pdo->prepare("SELECT * FROM trainer_info WHERE user_id = ?");
$stmt->execute([$user_id]);
$trainer = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$trainer) {
  die("Trainer profile not found. Please contact admin.");
}
$trainer_id = $trainer['trainer_id'];

$stmt = $pdo->prepare("SELECT COUNT(*) FROM training_sessions WHERE trainer_id = ?");
$stmt->execute([$trainer_id]);
$total_sessions = $stmt->fetchColumn();

$stmt = $pdo->prepare("
  SELECT COUNT(DISTINCT e.employee_id)
  FROM enrollments e
  JOIN training_sessions ts ON e.session_id = ts.session_id
  WHERE ts.trainer_id = ?
");
$stmt->execute([$trainer_id]);
$total_employees = $stmt->fetchColumn();

$stmt = $pdo->prepare("
  SELECT session_title, session_date, session_time
  FROM training_sessions
  WHERE trainer_id = ? AND session_date >= CURDATE()
  ORDER BY session_date ASC
  LIMIT 5
");
$stmt->execute([$trainer_id]);
$upcoming_sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("
  SELECT DATE_FORMAT(session_date, '%Y-%m') AS month, COUNT(*) AS count
  FROM training_sessions
  WHERE trainer_id = ?
  GROUP BY month
  ORDER BY month
");
$stmt->execute([$trainer_id]);
$chart_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$months = [];
$counts = [];
foreach ($chart_data as $row) {
  $months[] = $row['month'];
  $counts[] = $row['count'];
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Trainer Dashboard - ETMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
  body {
    background-color: #ffeef8;
    font-family: 'Poppins', sans-serif;
    color: #4a4a4a;
    margin: 0;
    padding: 0;
  }

  /* Cards */
  .card {
    border-radius: 20px;
    background: #fff;
    border: none;
    box-shadow: 0 5px 10px rgba(231, 84, 128, 0.15);
    transition: all 0.3s ease;
  }
  .card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 14px rgba(231, 84, 128, 0.25);
  }
  .card h4 {
    color: #e75480;
    font-weight: 600;
  }
  .card h2 {
    font-size: 2.2rem;
    color: #333;
  }

  /* Typography */
  .dashboard-title {
    color: #e75480;
    font-weight: 700;
    text-align: center;
  }

  /* Pink button */
  .btn-pink {
    background-color: #f9a1c6;
    border: none;
    color: white;
    font-weight: 500;
  }
  .btn-pink:hover {
    background-color: #f47fb6;
  }

  /* Lists and badges */
  .list-group-item {
    border: none;
    background-color: #fff0f6;
    border-radius: 12px !important;
    margin-bottom: 10px;
  }
  .list-group-item strong {
    color: #e75480;
  }
  .badge {
    background-color: #f47fb6;
  }

  /* Chart canvas */
  canvas {
    background-color: #fff0f6;
    border-radius: 15px;
    padding: 10px;
  }

  /* Alerts */
  .alert-info {
    background-color: #ffd9ec;
    color: #b94f75;
    border: none;
  }

  /* ===== Responsive Styles ===== */
  @media (max-width: 991px) {
    .dashboard-title {
      font-size: 1.6rem;
    }
    .card h2 {
      font-size: 1.8rem;
    }
  }

  @media (max-width: 768px) {
    body {
      padding: 15px;
    }
    .card {
      margin-bottom: 20px;
    }
    .card h2 {
      font-size: 1.6rem;
    }
    canvas {
      height: 250px !important;
    }
  }

  @media (max-width: 576px) {
    .dashboard-title {
      font-size: 1.4rem;
      text-align: center;
    }
    .row.g-4 {
      gap: 15px;
    }
    .card h4 {
      font-size: 1rem;
    }
    .card h2 {
      font-size: 1.4rem;
    }
    .list-group-item {
      font-size: 0.9rem;
    }
  }
</style>
</head>
  <body class="p-3 p-md-4">

  <?php include 'includes/header.php'; ?>

  <div class="container-fluid">
    <h2 class="dashboard-title mb-4">
      Welcome, <?= htmlspecialchars($trainer['trainer_fname'].' '.$trainer['trainer_lname']); ?> 🌸
    </h2>

    <!-- Summary Cards -->
    <div class="row g-4 justify-content-center">
      <div class="col-10 col-sm-6 col-md-4 col-lg-3">
        <div class="card text-center p-4">
          <h4>Total Sessions</h4>
          <h2><?= $total_sessions ?></h2>
        </div>
      </div>
      <div class="col-10 col-sm-6 col-md-4 col-lg-3">
        <div class="card text-center p-4">
          <h4>Total Employees Trained</h4>
          <h2><?= $total_employees ?></h2>
        </div>
      </div>
      <div class="col-10 col-sm-6 col-md-4 col-lg-3">
        <div class="card text-center p-4">
          <h4>Upcoming Sessions</h4>
          <h2><?= count($upcoming_sessions) ?></h2>
        </div>
      </div>
    </div>

    <!-- Chart + Upcoming Sessions -->
    <div class="row mt-5 g-4">
      <div class="col-12 col-lg-7">
        <div class="card p-3">
          <h5 class="mb-3 text-center" style="color:#e75480;">📊 Monthly Training Sessions</h5>
          <canvas id="sessionsChart"></canvas>
        </div>
      </div>

      <div class="col-12 col-lg-5">
        <div class="card p-3">
          <h5 class="mb-3 text-center" style="color:#e75480;">📅 Upcoming Sessions</h5>
          <?php if (empty($upcoming_sessions)): ?>
            <div class="alert alert-info text-center">No upcoming sessions scheduled.</div>
          <?php else: ?>
            <ul class="list-group">
              <?php foreach ($upcoming_sessions as $s): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                  <div>
                    <strong><?= htmlspecialchars($s['session_title']) ?></strong><br>
                    <small><?= htmlspecialchars($s['session_date'].' '.$s['session_time']) ?></small>
                  </div>
                  <span class="badge mt-2 mt-sm-0">Upcoming</span>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

<script>
const ctx = document.getElementById('sessionsChart').getContext('2d');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: <?= json_encode($months) ?>,
    datasets: [{
      label: 'Sessions Conducted',
      data: <?= json_encode($counts) ?>,
      backgroundColor: '#f9a1c6',
      borderRadius: 8
    }]
  },
  options: {
    responsive: true,
    plugins: { legend: { display: false } },
    scales: {
      y: { beginAtZero: true, title: { display: true, text: 'No. of Sessions', color: '#e75480' } },
      x: { title: { display: true, text: 'Month', color: '#e75480' } }
    }
  }
});
</script>
</body>
</html>
