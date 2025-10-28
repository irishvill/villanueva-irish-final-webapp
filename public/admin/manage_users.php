<?php
require_once '../../config/db.php';
require_once '../../helpers/auth.php';
require_role('admin');

if (isset($_GET['delete_user'])) {
    $id = $_GET['delete_user'];
    try {
        $pdo->prepare("DELETE FROM users WHERE user_id=?")->execute([$id]);
        header("Location: manage_users.php?deleted=true");
        exit;
    } catch (PDOException $e) {
        $error = "Failed to delete user: " . $e->getMessage();
    }
}

$sql = "
    SELECT 
        u.user_id, u.email, u.role, u.created_at,
        ei.emp_fname, ei.emp_midinit, ei.emp_lname,
        ti.trainer_fname, ti.trainer_midinit, ti.trainer_lname,
        ai.admin_fname, ai.admin_midinit, ai.admin_lname
    FROM users u
    LEFT JOIN employee_info ei ON u.user_id = ei.user_id
    LEFT JOIN trainer_info ti ON u.user_id = ti.user_id
    LEFT JOIN admin_info ai ON u.user_id = ai.user_id
    ORDER BY u.role, u.email
";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

function getFullName(array $u): string {
    $role = $u['role'];
    if ($role === 'employee') $name = [$u['emp_fname'], $u['emp_midinit'], $u['emp_lname']];
    elseif ($role === 'trainer') $name = [$u['trainer_fname'], $u['trainer_midinit'], $u['trainer_lname']];
    else $name = [$u['admin_fname'], $u['admin_midinit'], $u['admin_lname']];
    
    $fullName = trim(implode(' ', array_filter($name)));
    return !empty($fullName) ? htmlspecialchars($fullName) : 'Name Missing';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Manage Users - ETMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    background: linear-gradient(135deg, #ffe6f2, #fff0f5, #ffd6e0);
    color: #4a4a4a;
    overflow-x: hidden;
    }

    /* ===== SIDEBAR ===== */
    .sidebar {
    position: fixed;
    top: 0; left: 0;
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
    margin-bottom: 30px;
    text-align: center;
    }
    .sidebar a {
    color: white;
    text-decoration: none;
    margin-bottom: 15px;
    padding: 10px 15px;
    border-radius: 12px;
    display: block;
    font-size: 15px;
    transition: 0.2s;
    }
    .sidebar a:hover, .sidebar a.active {
    background-color: rgba(255,255,255,0.3);
    }

    /* ===== TOGGLE BUTTON ===== */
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

    /* ===== MAIN CONTENT ===== */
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

    /* ===== TABLE ===== */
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

    /* ===== BUTTONS ===== */
    .btn-primary, .btn-warning, .btn-danger, .btn-success {
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s;
    }
    .btn-primary {
    background: linear-gradient(135deg,#f78fb3,#f5a6c2);
    border:none;
    }
    .btn-primary:hover {
    transform: scale(1.05);
    }
    .btn-warning {
    background-color:#ffb3c6;
    border:none; color:#fff;
    }
    .btn-warning:hover { background-color:#ffa3b8; }
    .btn-danger {
    background-color:#ff7f91; border:none; color:#fff;
    }
    .btn-danger:hover { background-color:#ff6f80; }
    .btn-success {
    background-color:#ffd1e0; border:none; color:#d63384;
    }
    .btn-success:hover { background-color:#ffc1d1; }

    /* ===== ALERT ===== */
    .alert {
    border-radius: 12px;
    font-weight: 500;
    }
    .alert-success {
    background-color: #ffe6f2;
    color: #d63384;
    border: 1px solid #f5a6c2;
    }

    /* ===== RESPONSIVE DESIGN ===== */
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

    <!-- Mobile toggle button -->
    <button class="toggle-btn" onclick="toggleSidebar()">☰</button>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
    <h4>ETMS Admin</h4>
    <a href="dashboard_admin.php">Dashboard</a>
    <a href="manage_users.php" class="active">Manage Users</a>
    <a href="manage_courses.php">Courses</a>
    <hr style="border-color: rgba(255,255,255,0.3);">
    <a href="../../public/logout.php" class="text-center">Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main">
    <div class="container-card">
        <h3 class="mb-3 text-center">Manage Users</h3>

        <?php if(isset($_GET['deleted'])): ?>
        <div class="alert alert-success text-center">🗑️ User deleted successfully!</div>
        <?php endif; ?>

        <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
            <tr>
                <th>ID</th>
                <th>Name</th> 
                <th>Email</th>
                <th>Role</th>
                <th>Created</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody>
            <?php if(!empty($users)): ?>
                <?php foreach($users as $u): ?>
                <tr>
                    <td><?= $u['user_id'] ?></td>
                    <td><?= getFullName($u) ?></td> 
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td>
                    <span class="badge 
                        <?php if ($u['role']=='admin') echo 'bg-danger';
                            elseif ($u['role']=='trainer') echo 'bg-primary';
                            else echo 'bg-secondary'; ?>">
                        <?= ucfirst($u['role']) ?>
                    </span>
                    </td>
                    <td><?= htmlspecialchars($u['created_at']) ?></td>
                    <td>
                    <a href="edit_user.php?id=<?= $u['user_id'] ?>" class="btn btn-warning btn-sm me-2">Edit</a>
                    <a href="?delete_user=<?= $u['user_id'] ?>" class="btn btn-danger btn-sm" 
                        onclick="return confirm('Are you sure you want to delete <?= getFullName($u) ?>?');">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center">No users found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
        <a href="add_user.php" class="btn btn-success mt-3">➕ Add New User</a>
    </div>
    </div>

<script src="../../assets/js/admin-js.js"></script>
</body>
</html>
