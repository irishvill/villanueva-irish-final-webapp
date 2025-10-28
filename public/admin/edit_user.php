<?php
require_once '../../config/db.php';
require_once '../../helpers/auth.php';
require_role('admin');

$userId = $_GET['id'] ?? null;
$message = '';
$error = '';
$user = null;

if (!$userId || !is_numeric($userId)) {
    $error = "Invalid user ID provided. Cannot edit.";
}

function updateProfileInfo(PDO $pdo, int $userId, string $role, array $data): bool {
    try {
        if ($role === 'employee') {
            $stmt = $pdo->prepare("UPDATE employee_info SET emp_fname = ?, emp_midinit = ?, emp_lname = ?, department = ?, position = ?, contact_number = ? WHERE user_id = ?");
            return $stmt->execute([$data['fname'], $data['midinit'], $data['lname'], $data['department'], $data['position'], $data['contact_number'], $userId]);
        } elseif ($role === 'trainer') {
            $stmt = $pdo->prepare("UPDATE trainer_info SET trainer_fname = ?, trainer_midinit = ?, trainer_lname = ?, contact_number = ? WHERE user_id = ?");
            return $stmt->execute([$data['fname'], $data['midinit'], $data['lname'], $data['contact_number'], $userId]);
        } elseif ($role === 'admin') {
            $stmt = $pdo->prepare("UPDATE admin_info SET admin_fname = ?, admin_midinit = ?, admin_lname = ? WHERE user_id = ?");
            return $stmt->execute([$data['fname'], $data['midinit'], $data['lname'], $userId]);
        }
    } catch (PDOException $e) {
        error_log("Database update failed for user ID $userId, Role $role: " . $e->getMessage());
        return false;
    }
    return true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $userId && !$error) {
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? '';
    $password = $_POST['password'] ?? '';
    $fname = trim($_POST['fname'] ?? '');
    $midinit = trim($_POST['midinit'] ?? '');
    $lname = trim($_POST['lname'] ?? '');
    $dept = trim($_POST['department'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $contact = trim($_POST['contact_number'] ?? '');

    if (empty($email) || empty($role) || empty($fname) || empty($lname)) {
        $error = "Please fill in all required fields (Email, Role, First Name, Last Name).";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (!in_array($role, ['admin','trainer','employee'])) {
        $error = "Invalid role selected.";
    } else {
        try {
            $pdo->beginTransaction();
            $user_updates = ['email = ?', 'role = ?'];
            $user_params = [$email, $role];
            if (!empty($password)) {
                $user_updates[] = 'password = ?';
                $user_params[] = password_hash($password, PASSWORD_DEFAULT);
            }
            $user_sql = "UPDATE users SET ".implode(', ', $user_updates)." WHERE user_id = ?";
            $user_params[] = $userId;
            $pdo->prepare($user_sql)->execute($user_params);

            $profileData = ['fname'=>$fname,'midinit'=>$midinit,'lname'=>$lname,'department'=>$dept,'position'=>$position,'contact_number'=>$contact];
            if (updateProfileInfo($pdo, $userId, $role, $profileData)) {
                $pdo->commit();
                $message = "User ID $userId successfully updated.";
            } else {
                $pdo->rollBack();
                $error = "Failed to update profile info. Check server logs.";
            }

        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = "Database error: ".$e->getMessage();
        }
    }
}

if (!$error) {
    $stmt_fetch = $pdo->prepare("
        SELECT 
            u.user_id, u.email, u.role,
            ei.emp_fname, ei.emp_midinit, ei.emp_lname, ei.department, ei.position AS emp_position, ei.contact_number AS emp_contact,
            ti.trainer_fname, ti.trainer_midinit, ti.trainer_lname, ti.contact_number AS trainer_contact,
            ai.admin_fname, ai.admin_midinit, ai.admin_lname
        FROM users u
        LEFT JOIN employee_info ei ON u.user_id = ei.user_id
        LEFT JOIN trainer_info ti ON u.user_id = ti.user_id
        LEFT JOIN admin_info ai ON u.user_id = ai.user_id
        WHERE u.user_id = ?
    ");
    $stmt_fetch->execute([$userId]);
    $user = $stmt_fetch->fetch(PDO::FETCH_ASSOC);
    if (!$user) $error = "User not found.";
}

$formData = [];
if ($user) {
    $role = $user['role'];
    if ($role==='employee') {
        $formData = ['email'=>$user['email'],'role'=>$role,'fname'=>$user['emp_fname'],'midinit'=>$user['emp_midinit'],'lname'=>$user['emp_lname'],'department'=>$user['department'],'position'=>$user['emp_position'],'contact_number'=>$user['emp_contact']];
    } elseif ($role==='trainer') {
        $formData = ['email'=>$user['email'],'role'=>$role,'fname'=>$user['trainer_fname'],'midinit'=>$user['trainer_midinit'],'lname'=>$user['trainer_lname'],'department'=>'','position'=>'','contact_number'=>$user['trainer_contact']];
    } elseif ($role==='admin') {
        $formData = ['email'=>$user['email'],'role'=>$role,'fname'=>$user['admin_fname'],'midinit'=>$user['admin_midinit'],'lname'=>$user['admin_lname'],'department'=>'','position'=>'','contact_number'=>''];
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Edit User - ETMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg,#ffe6f2,#fff0f5,#ffd6e0);
    min-height: 100vh;
    margin:0;
    overflow-x: hidden;
    }

    /* Sidebar */
    .sidebar {
    position: fixed;
    top:0; left:0;
    width:230px;
    height:100%;
    background: linear-gradient(180deg,#f78fb3,#f5a6c2);
    padding:30px 15px;
    color:white;
    display:flex;
    flex-direction:column;
    z-index:1000;
    transition: all 0.3s ease;
    }
    .sidebar h4 { font-weight:700; margin-bottom:30px; text-align:center; }
    .sidebar a {
    color:white; text-decoration:none;
    margin-bottom:15px;
    padding:10px 15px;
    border-radius:12px;
    display:block;
    transition:0.2s;
    }
    .sidebar a:hover, .sidebar a.active { background-color:rgba(255,255,255,0.3); }

    /* Toggle Button */
    .toggle-btn {
    display:none;
    position:fixed;
    top:20px; left:20px;
    background:#f78fb3;
    color:white;
    border:none;
    border-radius:10px;
    padding:8px 12px;
    font-size:1.2rem;
    z-index:1100;
    }

    /* Main */
    .main {
    margin-left:250px;
    padding:30px;
    transition: margin 0.3s ease;
    }
    .container-card {
    background: rgba(255,255,255,0.95);
    border-radius:25px;
    padding:30px;
    box-shadow:0 15px 40px rgba(255,182,193,0.4);
    }
    .btn-warning { background-color:#ffb3c6; border:none; color:#fff; border-radius:12px; font-weight:600;}
    .btn-warning:hover { background-color:#ffa3b8;}
    .btn-outline-danger { border-radius:12px; font-weight:600; }
    .alert { border-radius:12px; font-weight:500; margin-bottom:20px;}
    .alert-success { background-color:#ffe6f2; color:#d63384; border:1px solid #f5a6c2;}
    .alert-danger { background-color:#ffe6f2; color:#d63384; border:1px solid #f5a6c2;}

    /* RESPONSIVE */
    @media (max-width: 992px) {
    .sidebar { left:-250px; width:220px; }
    .sidebar.active { left:0; }
    .toggle-btn { display:block; }
    .main { margin-left:0; padding:20px; }
    .container-card { padding:20px; border-radius:20px; }
    h3 { font-size:1.4rem; text-align:center; }
    .btn, input, textarea, select { font-size:0.9rem !important; }
    }
</style>
</head>
<body>

    <button class="toggle-btn" onclick="toggleSidebar()">☰</button>

    <div class="sidebar" id="sidebar">
        <h4>👩‍🏫 ETMS Admin</h4>
        <a href="dashboard_admin.php">Dashboard</a>
        <a href="manage_users.php" class="active">Users</a>
        <a href="manage_courses.php">Courses</a>
        <a href="manage_trainers.php">Trainers</a>
        <hr style="border-color: rgba(255,255,255,0.3);">
        <a href="../../public/logout.php" class="text-center">Logout</a>
    </div>

    <div class="main">
    <div class="container-card">
        <h3 class="mb-3 text-center">Edit User ID <?= htmlspecialchars($userId) ?></h3>

        <?php if($message): ?><div class="alert alert-success text-center"><?= $message ?></div><?php endif; ?>
        <?php if($error): ?><div class="alert alert-danger text-center"><?= $error ?></div><?php endif; ?>

        <?php if($user): ?>
        <form method="POST">
        <div class="mb-3">
            <input type="email" class="form-control" name="email" placeholder="Email" value="<?= htmlspecialchars($formData['email']) ?>" required>
        </div>
        <div class="mb-3">
            <input type="password" class="form-control" name="password" placeholder="Change Password (Leave blank to keep current)">
        </div>
        <div class="mb-3">
            <select class="form-select" name="role" id="role" onchange="toggleFields()">
            <option value="admin" <?= $formData['role']==='admin'?'selected':'' ?>>Admin</option>
            <option value="trainer" <?= $formData['role']==='trainer'?'selected':'' ?>>Trainer</option>
            <option value="employee" <?= $formData['role']==='employee'?'selected':'' ?>>Employee</option>
            </select>
        </div>

        <div class="row mb-3">
            <div class="col-md-5"><input type="text" class="form-control" name="fname" placeholder="First Name" value="<?= htmlspecialchars($formData['fname']) ?>" required></div>
            <div class="col-md-2"><input type="text" maxlength="1" class="form-control" name="midinit" placeholder="M.I." value="<?= htmlspecialchars($formData['midinit']) ?>"></div>
            <div class="col-md-5"><input type="text" class="form-control" name="lname" placeholder="Last Name" value="<?= htmlspecialchars($formData['lname']) ?>" required></div>
        </div>

        <div id="conditionalFields" class="mb-3" style="display:none;">
            <input type="text" class="form-control mb-2" name="contact_number" placeholder="Contact Number" value="<?= htmlspecialchars($formData['contact_number']) ?>">
            <input type="text" class="form-control mb-2" name="position" placeholder="Position" value="<?= htmlspecialchars($formData['position']) ?>">
            <input type="text" class="form-control" name="department" placeholder="Department" value="<?= htmlspecialchars($formData['department']) ?>">
        </div>

        <button type="submit" class="btn btn-warning w-100 mt-3">Save Changes</button>
        </form>

        <hr>
        <div class="text-center">
        <a href="manage_users.php?delete_user=<?= htmlspecialchars($userId) ?>" class="btn btn-outline-danger" onclick="return confirm('Are you sure you want to delete this user?');">Delete This User</a>
        </div>
        <?php endif; ?>
    </div>
    </div>

<script>
    function toggleFields(){
    const role = document.getElementById('role').value;
    const container = document.getElementById('conditionalFields');
    container.style.display = 'none';
    if(role==='employee' || role==='trainer') container.style.display='block';
    }
    document.addEventListener('DOMContentLoaded', toggleFields);

    function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('active');
    }
</script>

</body>
</html>
