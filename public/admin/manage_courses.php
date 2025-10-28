<?php
require_once '../../config/db.php';
require_once '../../helpers/auth.php';
require_role('admin');

// Get current logged-in admin_id
$user_id = $_SESSION['user']['user_id'];
$stmt = $pdo->prepare("SELECT admin_id FROM admin_info WHERE user_id=?");
$stmt->execute([$user_id]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);
$admin_id = $admin['admin_id'] ?? null;
if (!$admin_id) {
    die("Your admin profile is missing. Cannot manage courses.");
}

// Add course
if (isset($_POST['add'])) {
    $title = trim($_POST['title']);
    $desc = trim($_POST['description']);
    $stmt = $pdo->prepare("INSERT INTO courses (admin_id, course_title, course_description) VALUES (?, ?, ?)");
    $stmt->execute([$admin_id, $title, $desc]);
    header("Location: manage_courses.php?added=true");
    exit;
}

// Edit course
if (isset($_POST['edit'])) {
    $id = $_POST['course_id'];
    $title = trim($_POST['title']);
    $desc = trim($_POST['description']);
    $stmt = $pdo->prepare("UPDATE courses SET course_title = ?, course_description = ? WHERE course_id = ?");
    $stmt->execute([$title, $desc, $id]);
    header("Location: manage_courses.php?updated=true");
    exit;
}

// Delete course
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM courses WHERE course_id=?")->execute([$id]);
    header("Location: manage_courses.php?deleted=true");
    exit;
}

// Fetch all courses
$courses = $pdo->query("SELECT * FROM courses ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

// If editing, fetch course to prefill form
$editCourse = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE course_id=?");
    $stmt->execute([$id]);
    $editCourse = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Manage Courses - ETMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #ffe6f2, #fff0f5, #ffd6e0);
        min-height: 100vh;
        margin: 0;
        color: #4a4a4a;
        overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 240px;
        height: 100%;
        background: linear-gradient(180deg, #f78fb3, #f5a6c2);
        padding: 25px 15px;
        color: white;
        display: flex;
        flex-direction: column;
        z-index: 1000;
        transition: all 0.3s ease;
        }
        .sidebar h4 {
        font-weight: 700;
        text-align: center;
        margin-bottom: 30px;
        }
        .sidebar a {
        color: white;
        text-decoration: none;
        margin-bottom: 15px;
        padding: 10px 15px;
        border-radius: 12px;
        display: block;
        transition: 0.2s;
        }
        .sidebar a:hover, .sidebar a.active {
        background-color: rgba(255,255,255,0.3);
        }

        /* Toggle button */
        .toggle-btn {
        display: none;
        position: fixed;
        top: 15px;
        left: 15px;
        background: #f78fb3;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 1.2rem;
        z-index: 1100;
        cursor: pointer;
        }

        /* Main */
        .main {
        margin-left: 260px;
        padding: 30px;
        transition: margin 0.3s ease;
        }
        .container-card {
        background: rgba(255,255,255,0.95);
        border-radius: 25px;
        padding: 25px;
        box-shadow: 0 10px 25px rgba(255,182,193,0.4);
        overflow-x: auto;
        }

        /* Table */
        table {
        width: 100%;
        background: #fff0f5;
        border-radius: 15px;
        overflow: hidden;
        min-width: 600px;
        }
        thead {
        background: linear-gradient(135deg, #f78fb3, #f5a6c2);
        color: white;
        }
        th, td {
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
        }
        tbody tr:hover {
        background-color: #ffe6f2;
        transition: 0.3s;
        }

        /* Buttons */
        .btn-primary, .btn-warning, .btn-secondary, .btn-info, .btn-danger {
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s;
        }
        .btn-primary {
        background: linear-gradient(135deg,#f78fb3,#f5a6c2);
        border: none;
        }
        .btn-primary:hover { transform: scale(1.05); }
        .btn-warning {
        background-color:#ffb3c6;
        border:none; color:#fff;
        }
        .btn-warning:hover { background-color:#ffa3b8; }
        .btn-secondary {
        background-color:#f5a6c2; border:none; color:#fff;
        }
        .btn-secondary:hover { background-color:#f78fb3; }
        .btn-info {
        background-color:#ffd1e0; border:none; color:#d63384;
        }
        .btn-info:hover { background-color:#ffc1d1; }
        .btn-danger {
        background-color:#ff7f91; border:none; color:#fff;
        }
        .btn-danger:hover { background-color:#ff6f80; }

        /* Alerts */
        .alert {
        border-radius: 12px;
        font-weight: 500;
        }
        .alert-success {
        background-color: #ffe6f2;
        color: #d63384;
        border: 1px solid #f5a6c2;
        }

        /* Responsive */
        @media (max-width: 992px) {
        .sidebar {
            left: -250px;
            position: fixed;
        }
        .sidebar.active {
            left: 0;
        }
        .toggle-btn {
            display: block;
        }
        .main {
            margin-left: 0;
            padding: 20px;
        }
        .container-card {
            padding: 20px;
            border-radius: 20px;
        }
        table {
            font-size: 0.9rem;
            min-width: unset;
        }
        .btn {
            font-size: 0.8rem;
            padding: 6px 10px;
        }
        }
    </style>
</head>
<body>

    <!-- Sidebar toggle button -->
    <button class="toggle-btn" onclick="toggleSidebar()">☰</button>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
    <h4>ETMS Admin</h4>
    <a href="dashboard_admin.php">Dashboard</a>
    <a href="manage_courses.php" class="active">Manage Courses</a>
    <a href="manage_users.php">Employees</a>
    <hr style="border-color: rgba(255,255,255,0.3);">
    <a href="../../public/logout.php" class="text-center">Logout</a>
    </div>

    <!-- Main content -->
    <div class="main">
    <div class="container-card">
        <h3 class="mb-3 text-center">Manage Courses</h3>

        <?php if(isset($_GET['added'])): ?>
        <div class="alert alert-success text-center">🎉 Course added successfully!</div>
        <?php endif; ?>
        <?php if(isset($_GET['updated'])): ?>
        <div class="alert alert-success text-center">✅ Course updated successfully!</div>
        <?php endif; ?>
        <?php if(isset($_GET['deleted'])): ?>
        <div class="alert alert-success text-center">🗑️ Course deleted successfully!</div>
        <?php endif; ?>

        <form method="POST" class="mb-4">
        <input type="hidden" name="course_id" value="<?= $editCourse['course_id'] ?? '' ?>">
        <div class="mb-2">
            <input name="title" class="form-control" placeholder="Course Title" value="<?= htmlspecialchars($editCourse['course_title'] ?? '') ?>" required>
        </div>
        <div class="mb-2">
            <textarea name="description" class="form-control" placeholder="Course Description"><?= htmlspecialchars($editCourse['course_description'] ?? '') ?></textarea>
        </div>
        <?php if($editCourse): ?>
            <button class="btn btn-warning" name="edit">Update Course</button>
            <a href="manage_courses.php" class="btn btn-secondary">Cancel</a>
        <?php else: ?>
            <button class="btn btn-primary" name="add">Add Course</button>
        <?php endif; ?>
        </form>

        <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Created</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody>
            <?php if(!empty($courses)): ?>
                <?php foreach($courses as $c): ?>
                <tr>
                    <td><?= $c['course_id'] ?></td>
                    <td><?= htmlspecialchars($c['course_title']) ?></td>
                    <td><?= htmlspecialchars($c['course_description']) ?></td>
                    <td><?= htmlspecialchars($c['created_at']) ?></td>
                    <td>
                    <a href="?edit=<?= $c['course_id'] ?>" class="btn btn-info btn-sm">Edit</a>
                    <a href="?delete=<?= $c['course_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center">No courses found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>
    </div>
<script src="../../assets/js/admin-js.js"></script>
</body>
</html>
