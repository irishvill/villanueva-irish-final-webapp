<?php
require_once '../../config/db.php';
require_once '../../helpers/auth.php';
require_role('admin');

$message = '';
$error = '';

// Fetch courses and trainers for dropdowns
$courses = $pdo->query("SELECT * FROM courses ORDER BY course_title")->fetchAll(PDO::FETCH_ASSOC);
$trainers = $pdo->query("SELECT * FROM trainer_info ORDER BY trainer_lname")->fetchAll(PDO::FETCH_ASSOC);

// Add new training session
if (isset($_POST['add'])) {
    $stmt = $pdo->prepare("INSERT INTO training_sessions (course_id, trainer_id, session_title, session_date, session_time, status)
                           VALUES (?, ?, ?, ?, ?, 'Scheduled')");
    $stmt->execute([$_POST['course_id'], $_POST['trainer_id'], $_POST['title'], $_POST['date'], $_POST['time']]);
    $message = "Training session added successfully!";
}

// Delete session
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM training_sessions WHERE session_id=?")->execute([$_GET['delete']]);
    $message = "Training session deleted successfully!";
}

// Edit session
$editSession = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM training_sessions WHERE session_id=?");
    $stmt->execute([$_GET['edit']]);
    $editSession = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Update session
if (isset($_POST['edit'])) {
    $stmt = $pdo->prepare("UPDATE training_sessions SET course_id=?, trainer_id=?, session_title=?, session_date=?, session_time=? WHERE session_id=?");
    $stmt->execute([$_POST['course_id'], $_POST['trainer_id'], $_POST['title'], $_POST['date'], $_POST['time'], $_POST['session_id']]);
    $message = "Training session updated successfully!";
}

// Fetch all sessions
$sessions = $pdo->query("
    SELECT ts.*, c.course_title, CONCAT(t.trainer_fname,' ',t.trainer_lname) AS trainer_name
    FROM training_sessions ts
    JOIN courses c ON ts.course_id = c.course_id
    JOIN trainer_info t ON ts.trainer_id = t.trainer_id
    ORDER BY ts.session_date DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Trainings - ETMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
        font-family:'Poppins',sans-serif;
        background:linear-gradient(135deg,#ffe6f2,#fff0f5,#ffd6e0);
        min-height:100vh;
        margin:0;
        }

        /* Sidebar */
        .sidebar {
        position:fixed;
        top:0; left:0;
        width:220px;
        height:100%;
        background:linear-gradient(180deg,#f78fb3,#f5a6c2);
        padding:30px 15px;
        color:white;
        display:flex;
        flex-direction:column;
        z-index:10;
        transition:0.3s;
        }
        .sidebar h4 { font-weight:700; margin-bottom:30px; }
        .sidebar a {
        color:white;
        text-decoration:none;
        margin-bottom:15px;
        padding:10px 15px;
        border-radius:12px;
        display:block;
        transition:0.2s;
        }
        .sidebar a:hover, .sidebar a.active {
        background-color:rgba(255,255,255,0.3);
        }
        .toggle-btn {
        display:none;
        position:fixed;
        top:15px; left:15px;
        z-index:20;
        background:#f78fb3;
        color:white;
        border:none;
        border-radius:8px;
        padding:8px 12px;
        font-weight:600;
        }

        /* Main Content */
        .main {
        margin-left:240px;
        padding:30px;
        transition:0.3s;
        }
        .container-card {
        background:rgba(255,255,255,0.95);
        border-radius:25px;
        padding:30px;
        box-shadow:0 15px 40px rgba(255,182,193,0.4);
        }
        table { border-radius:15px; overflow:hidden; background:#fff0f5; font-size:0.9rem; }
        th, td { text-align:center; vertical-align:middle; }
        thead { background:linear-gradient(135deg,#f78fb3,#f5a6c2); color:#fff; }

        /* Buttons */
        .btn { border-radius:12px; font-weight:600; transition:0.3s; }
        .btn-primary {
        background:linear-gradient(135deg,#f78fb3,#f5a6c2);
        border:none; color:#fff;
        }
        .btn-primary:hover { background:linear-gradient(135deg,#f5a6c2,#f78fb3); transform:scale(1.03); }
        .btn-warning { background-color:#ffb3c6; border:none; color:#fff; }
        .btn-warning:hover { background-color:#ffa3b8; }
        .btn-danger { background-color:#ff6b81; border:none; color:#fff; }
        .btn-danger:hover { background-color:#ff4c69; }
        .btn-info { background-color:#fcbad3; color:#fff; border:none; }
        .btn-info:hover { background-color:#fa9ebd; }

        /* Alerts */
        .alert { border-radius:12px; font-weight:500; margin-bottom:20px; }
        .alert-success { background-color:#ffe6f2; color:#d63384; border:1px solid #f5a6c2; }

        /* Responsive */
        @media (max-width: 991px) {
        .toggle-btn { display:block; }
        .sidebar {
            transform:translateX(-100%);
            position:fixed;
        }
        .sidebar.active { transform:translateX(0); }
        .main { margin-left:0; padding:20px; }
        }
        @media (max-width: 768px) {
        table { font-size:0.8rem; }
        th, td { padding:6px; }
        .container-card { padding:20px; }
        }
        @media (max-width: 576px) {
        .row.g-2 > * { flex: 0 0 100%; max-width:100%; }
        }
    </style>
</head>
<body>

    <button class="toggle-btn" onclick="document.querySelector('.sidebar').classList.toggle('active')">☰</button>

    <div class="sidebar">
    <h4>ETMS Admin</h4>
    <a href="dashboard_admin.php">Dashboard</a>
    <a href="manage_courses.php">Courses</a>
    <a href="manage_trainings.php" class="active">Trainings</a>
    <a href="manage_users.php">Users</a>
    <hr style="border-color:rgba(255,255,255,0.3);">
    <a href="../../public/logout.php" class="text-center">Logout</a>
    </div>

    <div class="main">
    <div class="container-card">
        <h3 class="mb-3 text-center">Manage Training Sessions</h3>

        <?php if($message): ?><div class="alert alert-success text-center"><?= $message ?></div><?php endif; ?>
        <?php if($error): ?><div class="alert alert-danger text-center"><?= $error ?></div><?php endif; ?>

        <!-- Add/Edit Form -->
        <form method="POST" class="mb-3">
        <div class="row g-2">
            <div class="col-md-3">
            <select name="course_id" class="form-select" required>
                <option value="">Select Course</option>
                <?php foreach($courses as $c): ?>
                <option value="<?= $c['course_id'] ?>" <?= ($editSession && $editSession['course_id']==$c['course_id'])?'selected':'' ?>><?= $c['course_title'] ?></option>
                <?php endforeach; ?>
            </select>
            </div>
            <div class="col-md-3">
            <select name="trainer_id" class="form-select" required>
                <option value="">Select Trainer</option>
                <?php foreach($trainers as $t): ?>
                <option value="<?= $t['trainer_id'] ?>" <?= ($editSession && $editSession['trainer_id']==$t['trainer_id'])?'selected':'' ?>><?= $t['trainer_fname'].' '.$t['trainer_lname'] ?></option>
                <?php endforeach; ?>
            </select>
            </div>
            <div class="col-md-3">
            <input name="title" class="form-control" placeholder="Session Title" value="<?= $editSession['session_title'] ?? '' ?>" required>
            </div>
            <div class="col-md-2">
            <input name="date" type="date" class="form-control" value="<?= $editSession['session_date'] ?? '' ?>" required>
            </div>
            <div class="col-md-1">
            <input name="time" type="time" class="form-control" value="<?= $editSession['session_time'] ?? '' ?>" required>
            </div>
        </div>
        <?php if($editSession): ?>
            <input type="hidden" name="session_id" value="<?= $editSession['session_id'] ?>">
            <button class="btn btn-warning mt-2" name="edit">Update Session</button>
            <a href="manage_trainings.php" class="btn btn-secondary mt-2">Cancel</a>
        <?php else: ?>
            <button class="btn btn-primary mt-2" name="add">Add Session</button>
        <?php endif; ?>
        </form>

        <!-- Table of Sessions -->
        <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
            <tr><th>ID</th><th>Course</th><th>Trainer</th><th>Title</th><th>Date</th><th>Time</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
            <?php if(!empty($sessions)): ?>
                <?php foreach ($sessions as $s): ?>
                <tr>
                <td><?= $s['session_id'] ?></td>
                <td><?= htmlspecialchars($s['course_title']) ?></td>
                <td><?= htmlspecialchars($s['trainer_name']) ?></td>
                <td><?= htmlspecialchars($s['session_title']) ?></td>
                <td><?= $s['session_date'] ?></td>
                <td><?= $s['session_time'] ?></td>
                <td><?= $s['status'] ?></td>
                <td>
                    <a href="?edit=<?= $s['session_id'] ?>" class="btn btn-info btn-sm mb-1">Edit</a>
                    <a href="?delete=<?= $s['session_id'] ?>" class="btn btn-danger btn-sm mb-1" onclick="return confirm('Are you sure you want to delete this session?')">Delete</a>
                </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="8" class="text-center">No sessions found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>

    </div>
    </div>

<script src="../../assets/js/admin-js.js"></script>
</body>
</html>
