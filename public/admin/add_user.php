<?php
require_once '../../config/db.php';
require_once '../../helpers/auth.php';
require_role('admin');

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';
    $fname = trim($_POST['fname'] ?? '');
    $midinit = trim($_POST['midinit'] ?? '');
    $lname = trim($_POST['lname'] ?? '');

    if (empty($email) || empty($password) || empty($role) || empty($fname) || empty($lname)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (!in_array($role, ['admin', 'trainer', 'employee'])) {
        $error = "Invalid role selected.";
    } else {
        try {
            $pdo->beginTransaction();
            $check_stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
            $check_stmt->execute([$email]);
            if ($check_stmt->fetchColumn()) {
                $error = "A user with this email already exists.";
                $pdo->rollBack();
            } else {
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                $pdo->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, ?)")
                    ->execute([$email, $hashed_password, $role]);
                $new_user_id = $pdo->lastInsertId();

                $contact = trim($_POST['contact_number'] ?? '');
                $position = trim($_POST['position'] ?? '');
                $department = trim($_POST['department'] ?? '');

                if ($role === 'employee') {
                    $pdo->prepare("INSERT INTO employee_info (user_id, emp_fname, emp_midinit, emp_lname, department, position, contact_number)
                                   VALUES (?, ?, ?, ?, ?, ?, ?)")
                        ->execute([$new_user_id, $fname, $midinit, $lname, $department, $position, $contact]);
                } elseif ($role === 'trainer') {
                    $pdo->prepare("INSERT INTO trainer_info (user_id, trainer_fname, trainer_midinit, trainer_lname, contact_number)
                                   VALUES (?, ?, ?, ?, ?)")
                        ->execute([$new_user_id, $fname, $midinit, $lname, $contact]);
                } elseif ($role === 'admin') {
                    $pdo->prepare("INSERT INTO admin_info (user_id, admin_fname, admin_midinit, admin_lname, contact_number, position)
                                   VALUES (?, ?, ?, ?, ?, ?)")
                        ->execute([$new_user_id, $fname, $midinit, $lname, $contact, $position]);
                }

                $pdo->commit();
                $message = "User '{$email}' successfully created with role: " . ucfirst($role) . ".";
                $_POST = [];
            }
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = "Database error: " . $e->getMessage();
        }
    }
}
?>
<!doctype html>
    <html lang="en">
    <head>
    <meta charset="utf-8">
    <title>Add New User - ETMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../../assets/css/style.css" rel="stylesheet">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
    body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #ffe6f2, #fff0f5);
    min-height: 100vh;
    margin: 0;
    }
    .sidebar {
    background: linear-gradient(180deg, #ffb6c1, #ff99b9, #ffcce0);
    padding: 25px 15px;
    color: white;
    min-height: 100vh;
    border-radius: 0 20px 20px 0;
    box-shadow: 4px 0 15px rgba(0,0,0,0.1);
    }
    .sidebar h4 { font-weight: 700; text-align: center; margin-bottom: 30px; }
    .sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    margin: 8px 0;
    padding: 10px 15px;
    border-radius: 12px;
    transition: all 0.3s ease;
    }
    .sidebar a:hover, .sidebar a.active { background-color: rgba(255,255,255,0.3); }
    .form-card {
    background: #fff;
    padding: 35px;
    border-radius: 25px;
    box-shadow: 0 12px 35px rgba(255,182,193,0.4);
    margin-top: 20px;
    }
    .form-card h3 { color: #e75480; font-weight: 700; }
    .btn-primary {
    background: linear-gradient(90deg,#ff99c8,#ff66b3);
    border: none;
    }
    .btn-primary:hover { background: linear-gradient(90deg,#ff66b3,#ff3399); }
    .alert { border-radius: 12px; }
    input, select { border-radius: 12px !important; }

    /* Responsive layout */
    @media (max-width: 992px) {
    .sidebar {
        width: 100%;
        min-height: auto;
        border-radius: 0;
        text-align: center;
    }
    .main {
        padding: 20px;
    }
    }
    @media (max-width: 576px) {
    .form-card { padding: 25px 20px; }
    .form-card h3 { font-size: 1.3rem; }
    }
</style>
</head>
<body>
    <div class="container-fluid">
    <div class="row flex-nowrap">
        <!-- SIDEBAR -->
        <div class="col-lg-3 col-md-4 col-12 sidebar mb-3 mb-md-0">
        <h4>ETMS Admin</h4>
        <a href="dashboard_admin.php">Dashboard</a>
        <a href="manage_users.php" class="active">Manage Users</a>
        <a href="manage_courses.php">Manage Courses</a>
        <a href="manage_employees.php">Employees</a>
        <a href="manage_trainers.php">Trainers</a>
        <hr style="border-color: rgba(255,255,255,0.3);">
        <a href="../../public/logout.php" class="text-center">Logout</a>
        </div>

        <!-- MAIN CONTENT -->
        <div class="col-lg-9 col-md-8 col-12 main">
        <button class="btn btn-outline-secondary mb-4" onclick="window.location.href='manage_users.php'">← Back to Users</button>
        <div class="form-card">
            <h3 class="text-center mb-4">Add New User</h3>

            <?php if($message): ?>
            <div class="alert alert-success text-center"><?= $message ?></div>
            <?php endif; ?>
            <?php if($error): ?>
            <div class="alert alert-danger text-center"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
            <div class="mb-3">
                <label>Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label>Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control" name="password" required>
            </div>
            <div class="mb-3">
                <label>Role <span class="text-danger">*</span></label>
                <select class="form-select" name="role" onchange="toggleConditionalFields()" required>
                <option value="">Select Role</option>
                <option value="admin" <?= ($_POST['role'] ?? '')==='admin'?'selected':'' ?>>Admin</option>
                <option value="trainer" <?= ($_POST['role'] ?? '')==='trainer'?'selected':'' ?>>Trainer</option>
                <option value="employee" <?= ($_POST['role'] ?? '')==='employee'?'selected':'' ?>>Employee</option>
                </select>
            </div>

            <hr>
            <h5 class="text-secondary">Personal Information</h5>
            <div class="row g-2 mb-3">
                <div class="col-md-5"><input class="form-control" placeholder="First Name *" name="fname" value="<?= htmlspecialchars($_POST['fname'] ?? '') ?>" required></div>
                <div class="col-md-2"><input class="form-control" placeholder="M.I." name="midinit" maxlength="1" value="<?= htmlspecialchars($_POST['midinit'] ?? '') ?>"></div>
                <div class="col-md-5"><input class="form-control" placeholder="Last Name *" name="lname" value="<?= htmlspecialchars($_POST['lname'] ?? '') ?>" required></div>
            </div>

            <div id="conditionalFields" class="d-none">
                <div class="mb-3 d-none" id="contactNumberField">
                <label>Contact Number</label>
                <input class="form-control" name="contact_number" value="<?= htmlspecialchars($_POST['contact_number'] ?? '') ?>">
                </div>
                <div class="mb-3 d-none" id="positionField">
                <label>Position</label>
                <input class="form-control" name="position" value="<?= htmlspecialchars($_POST['position'] ?? '') ?>">
                </div>
                <div class="mb-3 d-none" id="departmentField">
                <label>Department</label>
                <input class="form-control" name="department" value="<?= htmlspecialchars($_POST['department'] ?? '') ?>">
                </div>
                <p id="trainerNote" class="d-none text-muted small">Trainers only require name and contact information.</p>
            </div>

            <button class="btn btn-primary w-100 mt-4">Create User</button>
            </form>
        </div>
        </div>
    </div>
    </div>

<script>
    function toggleConditionalFields(){
    const role = document.querySelector('select[name="role"]').value;
    const fields = document.getElementById('conditionalFields');
    const contact = document.getElementById('contactNumberField');
    const position = document.getElementById('positionField');
    const department = document.getElementById('departmentField');
    const note = document.getElementById('trainerNote');

    fields.classList.add('d-none');
    contact.classList.add('d-none');
    position.classList.add('d-none');
    department.classList.add('d-none');
    note.classList.add('d-none');

    if(role){
        fields.classList.remove('d-none');
        if(role==='employee'){ contact.classList.remove('d-none'); position.classList.remove('d-none'); department.classList.remove('d-none'); }
        if(role==='trainer'){ contact.classList.remove('d-none'); note.classList.remove('d-none'); }
        if(role==='admin'){ contact.classList.remove('d-none'); position.classList.remove('d-none'); }
    }
    }
    document.addEventListener('DOMContentLoaded', toggleConditionalFields);
</script>
</body>
</html>
