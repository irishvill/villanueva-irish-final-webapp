<?php
require_once '../../config/db.php';
session_start();

// Restrict access to admin only
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// ==================== HANDLE ATTENDANCE UPDATE ====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enrollment_id'], $_POST['status'], $_POST['session_time'])) {
    $enrollmentId = $_POST['enrollment_id'];
    $status = $_POST['status'];
    $sessionTime = $_POST['session_time'];

    $stmt = $pdo->prepare("
        INSERT INTO attendance (enrollment_id, attendance_status, attendance_date, session_time)
        VALUES (?, ?, NOW(), ?)
        ON DUPLICATE KEY UPDATE 
            attendance_status = VALUES(attendance_status),
            session_time = VALUES(session_time),
            attendance_date = NOW()
    ");
    $stmt->execute([$enrollmentId, $status, $sessionTime]);
    header('Location: record_attendance.php?updated=1');
    exit;
}

// ==================== FETCH ATTENDANCE RECORDS ====================
$stmt = $pdo->query("
    SELECT 
        en.enrollment_id,
        CONCAT(ei.emp_fname, ' ', IFNULL(ei.emp_midinit,''), ' ', ei.emp_lname) AS full_name,
        c.course_title,
        COALESCE(a.attendance_status, 'Not Marked') AS status,
        a.session_time
    FROM enrollments AS en
    JOIN employee_info AS ei ON en.employee_id = ei.employee_id
    JOIN courses AS c ON en.course_id = c.course_id
    LEFT JOIN attendance AS a ON a.enrollment_id = en.enrollment_id
    ORDER BY c.course_title, ei.emp_lname
");
$attendanceRecords = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Record Attendance - ETMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
  body {
    background: #fff6f9;
    font-family: 'Poppins', sans-serif;
    color: #4a4a4a;
    margin: 0;
  }

  /* ===== SIDEBAR ===== */
  .sidebar {
    width: 250px;
    height: 100vh;
    background: linear-gradient(180deg, #f8a5c2, #f78fb3);
    color: #fff;
    position: fixed;
    top: 0;
    left: 0;
    padding-top: 30px;
    box-shadow: 2px 0 10px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
  }

  .sidebar h4 {
    text-align: center;
    font-weight: bold;
    margin-bottom: 30px;
  }

  .sidebar a {
    display: block;
    color: #fff;
    text-decoration: none;
    padding: 12px 25px;
    border-radius: 10px;
    margin: 5px 10px;
    transition: all 0.3s ease;
    font-size: 15px;
  }

  .sidebar a:hover, .sidebar a.active {
    background: rgba(255,255,255,0.2);
  }

  /* ===== MAIN CONTENT ===== */
  .main {
    margin-left: 270px;
    padding: 30px;
    transition: margin 0.3s ease;
  }

  .header {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
  }

  .header h3 {
    color: #d63071;
    font-weight: 600;
    font-size: 1.5rem;
  }

  .card {
    border-radius: 20px;
    border: none;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    background: #fff;
    overflow-x: auto;
  }

  /* ===== TABLE ===== */
  .table {
    width: 100%;
    border-collapse: collapse;
  }

  .table thead {
    background-color: #f8a5c2;
    color: #fff;
  }

  .table th, .table td {
    vertical-align: middle !important;
    white-space: nowrap;
  }

  .badge {
    font-size: 0.9rem;
    padding: 0.5em 0.8em;
  }

  .btn-status {
    border-radius: 12px;
    padding: 6px 12px;
    font-size: 0.85rem;
    font-weight: 500;
    border: none;
    margin: 2px;
  }

  .btn-present { background-color: #77dd77; color: #fff; }
  .btn-late { background-color: #ffd966; color: #000; }
  .btn-absent { background-color: #ff6961; color: #fff; }
  .btn-present:hover, .btn-late:hover, .btn-absent:hover { opacity: 0.9; }

  /* ===== RESPONSIVE ===== */
  @media (max-width: 992px) {
    .sidebar {
      position: fixed;
      width: 220px;
      height: 100%;
      left: -250px;
      z-index: 1000;
      transition: left 0.3s ease;
    }

    .sidebar.active {
      left: 0;
    }

    .main {
      margin-left: 0;
      padding: 20px;
    }

    .toggle-btn {
      display: inline-block;
      background: #f8a5c2;
      color: white;
      border: none;
      border-radius: 10px;
      padding: 8px 12px;
      cursor: pointer;
      font-size: 1rem;
    }

    .header {
      flex-direction: column;
      align-items: flex-start;
    }

    .card {
      padding: 10px;
    }

    .table th, .table td {
      font-size: 0.85rem;
    }
  }
</style>
</head>
<body>
  <!-- SIDEBAR -->
  <div class="sidebar">
    <h4><i class="fa-solid fa-user-gear"></i> Admin Panel</h4>
    <a href="dashboard_admin.php"><i class="fa-solid fa-chart-line me-2"></i>Dashboard</a>
    <a href="manage_courses.php"><i class="fa-solid fa-book me-2"></i>Manage Courses</a>
    <a href="manage_users.php"><i class="fa-solid fa-users me-2"></i>Manage Employees</a>
    <a href="manage_trainings.php"><i class="fa-solid fa-folder-open me-2"></i>Enrollments</a>
    <a href="record_attendance.php" class="active"><i class="fa-solid fa-calendar-check me-2"></i>Record Attendance</a>
    <a href="reports.php"><i class="fa-solid fa-chart-pie me-2"></i>Reports</a>
    <a href="../logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a>
  </div>

  <!-- MAIN CONTENT -->
  <div class="main">
    <div class="header">
      <h3>🕒 Record Attendance</h3>
      <?php if(isset($_GET['updated'])): ?>
        <div class="alert alert-success py-2 px-3 mb-0">✅ Attendance updated successfully!</div>
      <?php endif; ?>
    </div>

    <div class="card p-4">
      <p class="text-muted mb-3">Mark and monitor attendance for each enrolled employee in their respective courses.</p>

      <table class="table table-bordered table-hover text-center align-middle">
        <thead>
          <tr>
            <th>Employee</th>
            <th>Course</th>
            <th>Session Time</th>
            <th>Status</th>
            <th>Mark Attendance</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($attendanceRecords as $record): ?>
          <tr>
            <td><?= htmlspecialchars($record['full_name']) ?></td>
            <td><?= htmlspecialchars($record['course_title']) ?></td>
            <td><?= htmlspecialchars($record['session_time'] ?? 'N/A') ?></td>
            <td>
              <?php
                $status = strtolower($record['status']);
                if ($status === 'present') echo '<span class="badge bg-success">Present</span>';
                elseif ($status === 'late') echo '<span class="badge bg-warning text-dark">Late</span>';
                elseif ($status === 'absent') echo '<span class="badge bg-danger">Absent</span>';
                else echo '<span class="badge bg-secondary">Not Marked</span>';
              ?>
            </td>
            <td>
              <form method="POST" class="d-inline">
                <input type="hidden" name="enrollment_id" value="<?= $record['enrollment_id'] ?>">
                <input type="hidden" name="session_time" value="<?= $record['session_time'] ?? '' ?>">
                <button name="status" value="present" class="btn btn-status btn-present">Present</button>
                <button name="status" value="late" class="btn btn-status btn-late">Late</button>
                <button name="status" value="absent" class="btn btn-status btn-absent">Absent</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>
