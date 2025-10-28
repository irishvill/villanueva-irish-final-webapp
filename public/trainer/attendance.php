<?php
require_once '../../config/db.php';
require_once '../../helpers/auth.php';
require_role('trainer');

$user_id = $_SESSION['user']['user_id'];
$stmt = $pdo->prepare("SELECT trainer_id FROM trainer_info WHERE user_id = ?");
$stmt->execute([$user_id]);
$trainer = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$trainer) die("Trainer profile not found.");
$trainer_id = $trainer['trainer_id'];

// Handle attendance submission
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enrollment_id'])) {
    $enrollment_id = (int)$_POST['enrollment_id'];
    $status = $_POST['attendance_status'] ?? 'Present';
    $date = $_POST['attendance_date'] ?? date('Y-m-d');
    $session_time = $_POST['session_time'] ?? null;

    $v = $pdo->prepare("
      SELECT e.enrollment_id
      FROM enrollments e
      JOIN training_sessions ts ON e.session_id = ts.session_id
      WHERE e.enrollment_id = ? AND ts.trainer_id = ?
    ");
    $v->execute([$enrollment_id, $trainer_id]);
    if (!$v->fetch()) {
      $error = "You are not allowed to mark attendance for this enrollment.";
    } else {
      $stmt = $pdo->prepare("INSERT INTO attendance (enrollment_id, attendance_date, attendance_status, session_time) VALUES (?, ?, ?, ?)");
      $stmt->execute([$enrollment_id, $date, $status, $session_time]);
      header("Location: manage_sessions.php");
      exit;
    }
  }

// Load selected enrollment info
$enrollment = null;
  if (isset($_GET['enrollment_id'])) {
    $enroll_id = (int)$_GET['enrollment_id'];
    $stmt = $pdo->prepare("
      SELECT e.enrollment_id, e.session_id, emp.emp_fname, emp.emp_lname, ts.session_title, ts.session_date, ts.session_time
      FROM enrollments e
      JOIN employee_info emp ON e.employee_id = emp.employee_id
      JOIN training_sessions ts ON e.session_id = ts.session_id
      WHERE e.enrollment_id = ?
    ");
    $stmt->execute([$enroll_id]);
    $enrollment = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$enrollment) die("Enrollment not found.");
  }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mark Attendance - ETMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
  body {
    background-color: #ffeef8;
    font-family: 'Poppins', sans-serif;
    color: #4a4a4a;
  }

  h3 {
    color: #e75480;
    font-weight: 700;
    text-align: center;
    margin-bottom: 25px;
  }

  .card {
    border-radius: 20px;
    border: none;
    box-shadow: 0 5px 10px rgba(231, 84, 128, 0.15);
    background: #fff;
  }

  .card h5 {
    color: #e75480;
    font-weight: 600;
  }

  .btn-success {
    background-color: #f47fb6;
    border: none;
  }
  .btn-success:hover {
    background-color: #e75480;
  }
  .btn-secondary {
    background-color: #ffe0ec;
    border: none;
    color: #e75480;
  }
  .btn-secondary:hover {
    background-color: #f9a1c6;
    color: white;
  }

  .form-control, .form-select {
    border-radius: 12px;
    border: 1px solid #f9a1c6;
    box-shadow: none;
  }
  .form-control:focus, .form-select:focus {
    border-color: #e75480;
    box-shadow: 0 0 0 0.15rem rgba(231, 84, 128, 0.25);
  }

  .alert-info {
    background-color: #ffd9ec;
    color: #b94f75;
    border: none;
  }

  /* ===== Responsive Design ===== */
  @media (max-width: 768px) {
    .container {
      padding: 15px;
    }
    .card {
      padding: 20px;
    }
    h3 {
      font-size: 1.5rem;
    }
  }

  @media (max-width: 576px) {
    h3 {
      font-size: 1.3rem;
    }
    .card h5 {
      font-size: 1rem;
    }
    .btn {
      width: 100%;
      margin-bottom: 10px;
    }
  }
</style>
</head>
  <body class="p-3 p-md-4">

  <?php include 'includes/header.php'; ?>

  <div class="container">
    <h3>Mark Attendance</h3>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (!$enrollment): ?>
      <div class="alert alert-info text-center">
        No enrollment selected. Return to 
        <a href="manage_sessions.php" class="text-decoration-none" style="color:#e75480;">My Sessions</a>.
      </div>
    <?php else: ?>
      <div class="card p-4 mx-auto" style="max-width: 550px;">
        <h5 class="mb-2 text-center"><?= htmlspecialchars($enrollment['emp_fname'].' '.$enrollment['emp_lname']) ?></h5>
        <p class="text-center text-muted mb-4">
          <strong>Session:</strong> <?= htmlspecialchars($enrollment['session_title']) ?><br>
          <?= $enrollment['session_date'] ?> • <?= $enrollment['session_time'] ?>
        </p>

        <form method="post">
          <input type="hidden" name="enrollment_id" value="<?= $enrollment['enrollment_id'] ?>">

          <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="attendance_date" class="form-control" value="<?= $enrollment['session_date'] ?>">
          </div>

          <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="attendance_status" class="form-select">
              <option>Present</option>
              <option>Absent</option>
              <option>Late</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Session Time (optional)</label>
            <input type="time" name="session_time" class="form-control" value="<?= $enrollment['session_time'] ?>">
          </div>

          <div class="d-flex flex-wrap justify-content-center gap-2">
            <button class="btn btn-success px-4">💾 Save Attendance</button>
            <a href="manage_sessions.php?session_id=<?= $enrollment['session_id'] ?>" class="btn btn-secondary px-4">← Back</a>
          </div>
        </form>
      </div>
    <?php endif; ?>
  </div>

</body>
</html>
