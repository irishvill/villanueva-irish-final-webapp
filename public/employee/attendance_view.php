<?php
// public/employee/attendance_view.php
require_once '../../config/db.php';
require_once '../../helpers/auth.php';
require_role('employee');

$user_id = $_SESSION['user']['user_id'];
$stmt = $pdo->prepare("SELECT employee_id FROM employee_info WHERE user_id = ?");
$stmt->execute([$user_id]);
$emp = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$emp) die("Employee profile not found.");
$employee_id = $emp['employee_id'];

$stmt = $pdo->prepare("
  SELECT a.*, ts.session_title, ts.session_date, c.course_title
  FROM attendance a
  JOIN enrollments e ON a.enrollment_id = e.enrollment_id
  JOIN training_sessions ts ON e.session_id = ts.session_id
  JOIN courses c ON ts.course_id = c.course_id
  WHERE e.employee_id = ?
  ORDER BY a.attendance_date DESC, ts.session_date DESC
");
$stmt->execute([$employee_id]);
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>My Attendance - ETMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #fff0f6;
      font-family: 'Poppins', sans-serif;
      color: #4a4a4a;
    }

    h3 {
      color: #e75480;
      font-weight: 700;
      margin-bottom: 1rem;
      text-align: center;
    }

    .btn-back {
      background-color: #f9a1c6;
      color: white;
      border: none;
      border-radius: 20px;
      padding: 8px 18px;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .btn-back:hover {
      background-color: #f47fb6;
      box-shadow: 0 4px 10px rgba(249, 161, 198, 0.4);
    }

    .table {
      background-color: white;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(231, 84, 128, 0.15);
    }

    .table thead {
      background-color: #f9a1c6;
      color: white;
      font-weight: 600;
    }

    .table tbody tr:hover {
      background-color: #ffe0ec;
      transition: 0.3s;
    }

    .alert-info {
      background-color: #ffd9ec;
      color: #b94f75;
      border: none;
      border-radius: 10px;
    }

    .container {
      background-color: #fff;
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 5px 12px rgba(231, 84, 128, 0.1);
      max-width: 1000px;
    }

    /* ===== RESPONSIVE STYLING ===== */
    @media (max-width: 768px) {
      .container {
        padding: 20px;
        border-radius: 15px;
      }

      h3 {
        font-size: 1.4rem;
      }

      .btn-back {
        display: block;
        width: 100%;
        text-align: center;
        border-radius: 15px;
      }

      table {
        font-size: 0.9rem;
      }

      th, td {
        white-space: nowrap;
      }
    }

    @media (max-width: 576px) {
      .container {
        padding: 15px;
      }
      .table thead {
        display: none; /* Hide table header */
      }
      .table, .table tbody, .table tr, .table td {
        display: block;
        width: 100%;
      }
      .table tr {
        margin-bottom: 1rem;
        border: 1px solid #f9a1c6;
        border-radius: 10px;
        padding: 10px;
        background: #fff8fb;
      }
      .table td {
        text-align: left;
        padding: 8px 10px;
        position: relative;
      }
      .table td::before {
        content: attr(data-label);
        font-weight: 600;
        color: #e75480;
        display: block;
        margin-bottom: 5px;
      }
    }
  </style>
</head>
<body class="p-3">

  <?php include 'includes/header.php'; ?>

  <div class="container mt-3">
    <button class="btn-back mb-3" onclick="history.back()">← Back</button>
    <h3>My Attendance Records</h3>

    <?php if (empty($records)): ?>
      <div class="alert alert-info text-center">No attendance records found.</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-striped align-middle text-center">
          <thead>
            <tr>
              <th>Date</th>
              <th>Session</th>
              <th>Course</th>
              <th>Status</th>
              <th>Time</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($records as $r): ?>
            <tr>
              <td data-label="Date"><?= htmlspecialchars($r['attendance_date']) ?></td>
              <td data-label="Session"><?= htmlspecialchars($r['session_title']) ?></td>
              <td data-label="Course"><?= htmlspecialchars($r['course_title']) ?></td>
              <td data-label="Status">
                <?php if ($r['attendance_status'] === 'Present'): ?>
                  <span class="badge bg-success">Present</span>
                <?php elseif ($r['attendance_status'] === 'Absent'): ?>
                  <span class="badge bg-danger">Absent</span>
                <?php else: ?>
                  <span class="badge bg-warning text-dark"><?= htmlspecialchars($r['attendance_status']) ?></span>
                <?php endif; ?>
              </td>
              <td data-label="Time"><?= htmlspecialchars($r['session_time']) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

</body>
</html>
