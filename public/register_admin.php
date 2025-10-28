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

    if (!$email || !$password || !$confirm || !$fname || !$lname) {
        $error = "All required fields must be filled out.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        $check = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = "This email is already registered.";
        } else {
            $pdo->beginTransaction();
            try {
                $hashed = password_hash($password, PASSWORD_BCRYPT);

                $pdo->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, 'admin')")
                    ->execute([$email, $hashed]);
                $user_id = $pdo->lastInsertId();

                $pdo->prepare("INSERT INTO admin_info (user_id, admin_fname, admin_midinit, admin_lname)
                               VALUES (?, ?, ?, ?)")
                    ->execute([$user_id, $fname, $midinit, $lname]);

                $pdo->commit();
                $success = "🎉 Registration successful! You can now log in.";
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = "Registration failed: " . $e->getMessage();
            }
        }
    }
}
?>
<!doctype html>
    <html lang="en">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Registration - ETMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        font-family: 'Poppins', sans-serif;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: linear-gradient(135deg, #ffe6f2, #fff0f5, #ffd6e0);
        position: relative;
        overflow: hidden;
    }

    /* Floating circles */
    body::before, body::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        filter: blur(120px);
        opacity: 0.5;
        z-index: 0;
    }
    body::before {
        width: 400px; height: 400px;
        background: #fbb1c2;
        top: -100px; left: -100px;
    }
    body::after {
        width: 500px; height: 500px;
        background: #ffd1e0;
        bottom: -150px; right: -150px;
    }

    /* Floating hearts */
    .heart {
        position: absolute;
        width: 20px; height: 20px;
        background-color: #ff7fae;
        transform: rotate(45deg);
        animation: float 6s infinite;
        border-radius: 3px 0 0 3px;
    }
    .heart::before,
    .heart::after {
        content: '';
        position: absolute;
        width: 20px; height: 20px;
        background-color: #ff7fae;
        border-radius: 50%;
    }
    .heart::before { top: -10px; left: 0; }
    .heart::after { left: 10px; top: 0; }

    @keyframes float {
        0% { transform: translateY(0) rotate(45deg); opacity: 1; }
        50% { transform: translateY(-200px) rotate(45deg); opacity: 0.7; }
        100% { transform: translateY(-400px) rotate(45deg); opacity: 0; }
    }

    .register-card {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 30px;
        padding: 40px 30px;
        max-width: 500px;
        width: 100%;
        box-shadow: 0 12px 30px rgba(255, 182, 193, 0.4);
        position: relative;
        z-index: 1;
        backdrop-filter: blur(12px);
    }

    .register-card h3 {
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

    .alert-success, .alert-danger {
        border-radius: 12px;
        padding: 10px 15px;
        text-align: center;
    }
    .alert-success { background-color: #ffe6f2; color: #d63384; border: 1px solid #f5a6c2; }
    .alert-danger { background-color: #ffe6f2; color: #d63384; border: 1px solid #f5a6c2; }

    a { color: #d63384; text-decoration: none; font-weight: 500; }
    a:hover { text-decoration: underline; }
</style>
</head>
<body>

    <!-- Floating hearts -->
    <div class="heart" style="left:10%; animation-delay:0s;"></div>
    <div class="heart" style="left:30%; animation-delay:2s;"></div>
    <div class="heart" style="left:50%; animation-delay:1s;"></div>
    <div class="heart" style="left:70%; animation-delay:3s;"></div>
    <div class="heart" style="left:90%; animation-delay:2.5s;"></div>

    <div class="register-card shadow-lg">
        <h3>Admin Registration</h3>

        <?php if($error): ?>
        <div class="alert alert-danger mb-3"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if($success): ?>
        <div class="alert alert-success mb-3"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="POST">
            <input class="form-control mb-2" name="fname" placeholder="First Name *" required>
            <input class="form-control mb-2" name="midinit" placeholder="M.I.">
            <input class="form-control mb-2" name="lname" placeholder="Last Name *" required>
            <hr>
            <input class="form-control mb-2" name="email" type="email" placeholder="Email *" required>
            <input class="form-control mb-2" name="password" type="password" placeholder="Password *" required>
            <input class="form-control mb-3" name="confirm" type="password" placeholder="Confirm Password *" required>
            <button class="btn btn-primary w-100">Register</button>
        </form>

        <p class="text-center mt-3"><a href="index.php">Back to login</a></p>
    </div>
</body>
</html>
