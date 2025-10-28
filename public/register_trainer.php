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
                $pdo->prepare("INSERT INTO users (email,password,role) VALUES (?,?, 'trainer')")
                    ->execute([$email, $hash]);
                $user_id = $pdo->lastInsertId();

                $pdo->prepare("INSERT INTO trainer_info 
                    (user_id, trainer_fname, trainer_midinit, trainer_lname, contact_number, trainer_email) 
                    VALUES (?, ?, ?, ?, ?, ?)")
                    ->execute([$user_id, $fname, $midinit, $lname, $contact, $email]);

                $pdo->commit();
                $success = "Registration successful! You can now log in.";
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = "Error: " . $e->getMessage();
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
    <title>Trainer Registration - ETMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        font-family: 'Poppins', sans-serif;
        min-height: 100vh;
        background: linear-gradient(135deg, #ffe6f2, #fff0f5, #ffd6e0);
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
        overflow: hidden;
    }

    /* Floating pastel circles */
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
        animation: fadeIn 1s ease;
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(20px);}
        to {opacity: 1; transform: translateY(0);}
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

    .alert-success {
        background-color: #ffe6f2;
        color: #d63384;
        border: 1px solid #f5a6c2;
        border-radius: 12px;
    }

    .alert-danger {
        background-color: #ffe6f2;
        color: #d63384;
        border: 1px solid #f5a6c2;
        border-radius: 12px;
    }

    a {
        color: #d63384;
        text-decoration: none;
        font-weight: 500;
    }
    a:hover {text-decoration: underline;
    }
    @media (max-width: 576px) {
        .register-card {
            padding: 25px 20px;
            border-radius: 20px;
        }
    }

</style>
</head>
<body>
    <div class="register-card shadow-lg">
        <h3>Trainer Registration</h3>

        <?php if($error): ?>
        <div class="alert alert-danger text-center mb-3"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if($success): ?>
        <div class="alert alert-success text-center mb-3"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="post">
        <input class="form-control mb-2" name="fname" placeholder="First Name" required>
        <input class="form-control mb-2" name="midinit" placeholder="M.I.">
        <input class="form-control mb-2" name="lname" placeholder="Last Name" required>
        <input class="form-control mb-2" name="contact" placeholder="Contact Number">
        <input class="form-control mb-2" name="email" type="email" placeholder="Email" required>
        <input class="form-control mb-2" name="password" type="password" placeholder="Password" required>
        <input class="form-control mb-3" name="confirm" type="password" placeholder="Confirm Password" required>
        <button class="btn btn-primary w-100">Register</button>
        </form>

        <p class="text-center mt-3"><a href="index.php">Back to login</a></p>
    </div>
</body>
</html>
