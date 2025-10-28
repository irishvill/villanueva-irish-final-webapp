<?php
require_once '../../config/db.php';
require_once '../../helpers/auth.php';
require_role('employee');

$user_id = $_SESSION['user']['user_id'];
$stmt = $pdo->prepare("SELECT employee_id FROM employee_info WHERE user_id = ?");
$stmt->execute([$user_id]);
$emp = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$emp) die("Employee profile not found. Contact admin.");
$employee_id = $emp['employee_id'];

if (isset($_POST['enroll'])) {
  $session_id = (int)$_POST['session_id'];
  $c = $pdo->prepare("SELECT enrollment_id FROM enrollments WHERE employee_id = ? AND session_id = ?");
  $c->execute([$employee_id, $session_id]);
  if ($c->fetch()) {
    $message = "You are already enrolled in this session.";
  } else {
    $ins = $pdo->prepare("INSERT INTO enrollments (employee_id, session_id) VALUES (?,?)");
    $ins->execute([$employee_id, $session_id]);
    $message = "Enrolled successfully!";
  }
}

$sessions = $pdo->query("
  SELECT ts.*, c.course_title, CONCAT(t.trainer_fname,' ',t.trainer_lname) AS trainer_name
  FROM training_sessions ts
  JOIN courses c ON ts.course_id = c.course_id
  JOIN trainer_info t ON ts.trainer_id = t.trainer_id
  WHERE ts.status = 'Scheduled'
  ORDER BY ts.session_date ASC
")->fetchAll(PDO::FETCH_ASSOC);

$myEnrolls = $pdo->prepare("
  SELECT e.*, ts.session_title, ts.session_date, c.course_title
  FROM enrollments e
  JOIN training_sessions ts ON e.session_id = ts.session_id
  JOIN courses c ON ts.course_id = c.course_id
  WHERE e.employee_id = ?
  ORDER BY ts.session_date DESC
");
$myEnrolls->execute([$employee_id]);
$myEnrolls = $myEnrolls->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- ✅ for mobile responsiveness -->
  <title>Employee - Enrollments</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body {
    background: linear-gradient(135deg, #ffe6f2, #fff6f9, #ffd6e0);
    font-family: 'Poppins', sans-serif;
    min-height: 100vh;
    padding: 15px;
  }
  .container {
    margin-top: 20px;
    max-width: 1000px;
  }
  h3, h4 {
    color: #d63384;
    font-weight: 700;
  }
  .card {
    border: none;
    border-radius: 15px;
    background: rgba(255, 255, 255, 0.95);
    box-shadow: 0 6px 15px rgba(255, 182, 193, 0.3);
    transition: 0.3s;
  }
  .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 18px rgba(247, 143, 179, 0.4);
  }
  .btn-primary {
    background-color: #f78fb3;
    border: none;
    border-radius: 10px;
    transition: 0.3s;
  }
  .btn-primary:hover {
    background-color: #f5a6c2;
    transform: scale(1.05);
  }
  .alert {
    border-radius: 12px;
    background-color: #fff0f6;
    color: #d63384;
    border: 1px solid #f5a6c2;
  }
  .table {
    background: #fff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 10px rgba(255, 182, 193, 0.3);
  }
  thead {
    background-color: #f78fb3;
    color: white;
  }
  .back-btn {
    background-color: #f8bbd0;
    border: none;
    border-radius: 8px;
    padding: 8px 15px;
    color: #5a4a4a;
    font-weight: 600;
    transition: 0.3s;
  }
  .back-btn:hover {
    background-color: #f48fb1;
    color: white;
  }
  .section-divider {
    border-top: 2px dashed #f5a6c2;
    margin: 30px 0;
  }
  /* ✅ Responsive adjustments */
  @media (max-width: 768px) {
    h3 {
      font-size: 1.4rem;
    }
    h4 {
      font-size: 1.2rem;
    }
    .card {
      padding: 1rem;
    }
    .table {
      font-size: 0.85rem;
    }
    .table th, .table td {
      padding: 8px;
    }
    .back-btn {
      font-size: 0.9rem;
      padding: 6px 12px;
    }
  }
  @media (max-width: 576px) {
    .d-flex {
      flex-direction: column;
      gap: 10px;
    }
    .btn-primary {
      font-size: 0.9rem;
    }
    .card h5 {
      font-size: 1rem;
    }
  }
</style>
</head>
<body>
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
      <h3>🎓 Training Enrollments</h3>
      <button class="back-btn" onclick="history.back()">← Back</button>
    </div>

    <?php if (!empty($message)): ?>
      <div class="alert text-center"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <h4 class="mb-3">🌷 Available Sessions</h4>
    <div class="row g-3">
      <?php if (empty($sessions)): ?>
        <div class="alert alert-info text-center">No available sessions right now.</div>
      <?php else: ?>
        <?php foreach ($sessions as $s): ?>
        <div class="col-md-6 col-sm-12">
          <div class="card p-3">
            <h5 class="text-primary"><?= htmlspecialchars($s['session_title']) ?></h5>
            <p><strong>📘 Course:</strong> <?= htmlspecialchars($s['course_title']) ?></p>
            <p><strong>👨‍🏫 Trainer:</strong> <?= htmlspecialchars($s['trainer_name']) ?></p>
            <p><strong>🗓 Date/Time:</strong> <?= $s['session_date'] ?> <?= $s['session_time'] ?></p>
            <form method="post">
              <input type="hidden" name="session_id" value="<?= $s['session_id'] ?>">
              <button name="enroll" class="btn btn-primary btn-sm w-100">💖 Enroll Now</button>
            </form>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div class="section-divider"></div>

    <h4 class="mb-3">📚 My Enrollments</h4>
    <?php if (empty($myEnrolls)): ?>
      <div class="alert alert-info text-center">You haven’t enrolled in any sessions yet.</div>
    <?php else: ?>
      <div class="table-responsive"> <!-- ✅ makes table scrollable on mobile -->
        <table class="table table-striped text-center align-middle">
          <thead>
            <tr>
              <th>#</th>
              <th>Session</th>
              <th>Course</th>
              <th>Date</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($myEnrolls as $m): ?>
            <tr>
              <td><?= $m['enrollment_id'] ?></td>
              <td><?= htmlspecialchars($m['session_title']) ?></td>
              <td><?= htmlspecialchars($m['course_title']) ?></td>
              <td><?= $m['session_date'] ?></td>
              <td><span class="badge bg-success"><?= $m['status'] ?: 'Enrolled' ?></span></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
