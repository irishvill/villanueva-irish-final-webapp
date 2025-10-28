<?php
require_once __DIR__ . '/../config/db.php';
session_start();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];
    $fname = trim($_POST['fname']);
    $midinit = strtoupper(trim($_POST['midinit']));
    $lname = trim($_POST['lname']);
    $department = trim($_POST['department']);
    $position = trim($_POST['position']);
    $contact = trim($_POST['contact']);

    if (!$email || !$password || !$confirm || !$fname || !$lname) {
        $error = "All required fields must be filled.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        $check = $pdo->prepare("SELECT user_id FROM users WHERE email=?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = "Email already exists.";
        } else {
            $pdo->beginTransaction();
            try {
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $pdo->prepare("INSERT INTO users (email,password,role) VALUES (?,?, 'employee')")
                    ->execute([$email, $hash]);
                $user_id = $pdo->lastInsertId();
                $pdo->prepare("INSERT INTO employee_info 
                    (user_id, emp_fname, emp_midinit, emp_lname, department, position, contact_number)
                    VALUES (?,?,?,?,?,?,?)")
                    ->execute([$user_id,$fname,$midinit,$lname,$department,$position,$contact]);
                $pdo->commit();
                $success = "🎉 Registration successful! You can now log in.";
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = "Error: ".$e->getMessage();
            }
        }
    }
}
?>
<!doctype html>
    <html lang="en">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- ✅ Important for mobile -->
    <title>Employee Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        font-family: 'Poppins', sans-serif;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: linear-gradient(135deg, #ffe6f2, #fff0f5, #ffd6e0);
        margin: 0;
        padding: 20px;
    }

    .register-card {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 25px;
        padding: 40px 30px;
        width: 100%;
        max-width: 500px;
        box-shadow: 0 12px 30px rgba(255, 182, 193, 0.4);
        backdrop-filter: blur(12px);
        position: relative;
        z-index: 1;
    }

    h3 {
        color: #d63384;
        font-weight: 700;
        text-align: center;
        margin-bottom: 25px;
    }

    .form-control {
        border-radius: 15px;
        border: 1px solid #f5a6c2;
        background-color: #fff0f5;
        padding: 12px 15px;
        transition: 0.3s;
    }
    .form-control:focus {
        border-color: #f78fb3;
        box-shadow: 0 0 8px rgba(247, 143, 179, 0.4);
    }

    .btn-primary {
        background: linear-gradient(135deg, #f78fb3, #f5a6c2);
        border: none;
        border-radius: 15px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-primary:hover {
        transform: scale(1.03);
        background: linear-gradient(135deg, #f5a6c2, #f78fb3);
    }

    .alert {
        border-radius: 12px;
        padding: 10px 15px;
        text-align: center;
        margin-bottom: 15px;
    }
    .alert-success {
        background-color: #ffe6f2;
        color: #d63384;
        border: 1px solid #f5a6c2;
    }
    .alert-danger {
        background-color: #ffe6f2;
        color: #d63384;
        border: 1px solid #f5a6c2;
    }

    a {
        color: #d63384;
        text-decoration: none;
        font-weight: 500;
    }
    a:hover {
        text-decoration: underline;
    }

    /* ✅ Make layout more mobile-friendly */
    @media (max-width: 576px) {
        .register-card {
            padding: 25px 20px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(255, 182, 193, 0.3);
        }

        h3 {
            font-size: 1.3rem;
        }

        .btn-primary {
            font-size: 0.95rem;
            padding: 10px;
        }

        .form-control {
            font-size: 0.9rem;
            padding: 10px 12px;
        }

        body {
            padding: 10px;
        }
    }
</style>
</head>

<body>
    <div class="register-card shadow-lg">
        <h3>Employee Registration</h3>

        <?php if($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="row">
                <div class="col-md-6 mb-2">
                    <input class="form-control" name="fname" placeholder="First Name *" required>
                </div>
                <div class="col-md-3 mb-2">
                    <input class="form-control" name="midinit" placeholder="M.I.">
                </div>
                <div class="col-md-3 mb-2">
                    <input class="form-control" name="lname" placeholder="Last Name *" required>
                </div>
            </div>

            <input class="form-control mb-2" name="department" placeholder="Department">
            <input class="form-control mb-2" name="position" placeholder="Position">
            <input class="form-control mb-2" name="contact" placeholder="Contact Number">

            <input class="form-control mb-2" name="email" type="email" placeholder="Email *" required>
            <input class="form-control mb-2" name="password" type="password" placeholder="Password *" required>
            <input class="form-control mb-3" name="confirm" type="password" placeholder="Confirm Password *" required>

            <button class="btn btn-primary w-100">Register</button>
        </form>

        <p class="text-center mt-3"><a href="index.php">Back to login</a></p>
    </div>
</body>
</html>
