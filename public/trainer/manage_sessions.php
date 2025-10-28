<?php
// public/trainer/manage_sessions.php
require_once '../../config/db.php';
require_once '../../helpers/auth.php';
require_role('trainer');

// find trainer_id for logged in user
$user_id = $_SESSION['user']['user_id'];
$stmt = $pdo->prepare("SELECT trainer_id FROM trainer_info WHERE user_id = ?");
$stmt->execute([$user_id]);
$trainer = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$trainer) {
  die("Trainer profile not found. Contact admin.");
}
$trainer_id = $trainer['trainer_id'];

// fetch sessions assigned to trainer
$stmt = $pdo->prepare("
  SELECT ts.*, c.course_title
  FROM training_sessions ts
  LEFT JOIN courses c ON ts.course_id = c.course_id
  WHERE ts.trainer_id = ?
  ORDER BY ts.session_date DESC, ts.session_time DESC
");
$stmt->execute([$trainer_id]);
$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// optionally view enrollments for a session
$enrollments = [];
if (isset($_GET['session_id'])) {
  $session_id = (int)$_GET['session_id'];
  $stmt = $pdo->prepare("
    SELECT e.enrollment_id, e.status, emp.employee_id, emp.emp_fname, emp.emp_lname, u.email
    FROM enrollments e
    JOIN employee_info emp ON e.employee_id = emp.employee_id
    JOIN users u ON emp.user_id = u.user_id
    WHERE e.session_id = ?
    ORDER BY emp.emp_lname, emp.emp_fname
  ");
  $stmt->execute([$session_id]);
  $enrollments = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Trainer - My Sessions</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
      body {
        background: linear-gradient(135deg, #ffe6f2, #fff0f5, #ffd6e0);
        font-family: 'Poppins', sans-serif;
        padding: 20px;
        color: #444;
      }

      .container {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 10px 25px rgba(255, 182, 193, 0.4);
      }

      h3, h4 {
        color: #d63384;
        font-weight: 700;
        text-align: center;
        margin-bottom: 20px;
      }

      table {
        border-radius: 15px;
        overflow: hidden;
        background: #fff;
      }

      thead {
        background-color: #ffd6e0;
        color: #d63384;
      }

      th, td {
        vertical-align: middle !important;
        text-align: center;
      }

      .btn-outline-primary {
        color: #d63384;
        border-color: #d63384;
      }

      .btn-outline-primary:hover {
        background-color: #f78fb3;
        color: #fff;
        border-color: #f78fb3;
      }

      .btn-success {
        background-color: #f5a6c2;
        border: none;
      }

      .btn-success:hover {
        background-color: #f78fb3;
      }

      @media (max-width: 768px) {
        .table-responsive {
          border-radius: 10px;
          overflow-x: auto;
        }

        table {
          font-size: 14px;
        }

        h3, h4 {
          font-size: 1.3rem;
        }

        .container {
          padding: 15px;
        }
      }
  </style>
</head>
<body>

  <?php include 'includes/header.php'; ?>

  <div class="container mt-4 shadow-lg">
    <h3>My Training Sessions</h3>

    <?php if (empty($sessions)): ?>
      <div class="alert alert-info text-center">You have no assigned sessions.</div>
    <?php else: ?>
      <div class="table-responsive mb-4">
        <table class="table table-striped align-middle">
          <thead>
            <tr>
              <th>ID</th>
              <th>Course</th>
              <th>Title</th>
              <th>Date</th>
              <th>Time</th>
              <th>Status</th>
              <th>Enrollments</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($sessions as $s): ?>
            <tr>
              <td><?= $s['session_id'] ?></td>
              <td><?= htmlspecialchars($s['course_title']) ?></td>
              <td><?= htmlspecialchars($s['session_title']) ?></td>
              <td><?= $s['session_date'] ?></td>
              <td><?= $s['session_time'] ?></td>
              <td><?= htmlspecialchars($s['status']) ?></td>
              <td>
                <a class="btn btn-sm btn-outline-primary" 
                  href="manage_sessions.php?session_id=<?= $s['session_id'] ?>">
                  View (<?php
                    $c = $pdo->prepare("SELECT COUNT(*) FROM enrollments WHERE session_id = ?");
                    $c->execute([$s['session_id']]);
                    echo (int)$c->fetchColumn();
                  ?>)
                </a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

    <?php if (!empty($enrollments)): ?>
      <h4>Enrollments for Session <?= htmlspecialchars($_GET['session_id']) ?></h4>
      <div class="table-responsive">
        <table class="table table-bordered align-middle">
          <thead>
            <tr>
              <th>Enroll ID</th>
              <th>Employee</th>
              <th>Email</th>
              <th>Status</th>
              <th>Mark Attendance</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($enrollments as $en): ?>
            <tr>
              <td><?= $en['enrollment_id'] ?></td>
              <td><?= htmlspecialchars($en['emp_fname'].' '.$en['emp_lname']) ?></td>
              <td><?= htmlspecialchars($en['email']) ?></td>
              <td><?= htmlspecialchars($en['status']) ?></td>
              <td>
                <a class="btn btn-sm btn-success" 
                  href="attendance.php?enrollment_id=<?= $en['enrollment_id'] ?>&session_id=<?= (int)$_GET['session_id'] ?>">
                  Mark
                </a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

</body>
</html>
