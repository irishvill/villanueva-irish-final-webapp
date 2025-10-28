<?php
require_once '../config/db.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email']);
  $password = $_POST['password'];

  // Fetch user by email
  $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
  $stmt->execute([$email]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  // Hashing migration (if user password is still plain text)
  if ($user && !password_get_info($user['password'])['algo']) {
    // If not hashed, hash it now
    $hashed = password_hash($user['password'], PASSWORD_BCRYPT);
    $pdo->prepare("UPDATE users SET password=? WHERE user_id=?")->execute([$hashed, $user['user_id']]);
    $user['password'] = $hashed;
  }

  // Verify password and proceed
  if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user'] = [
      'user_id' => $user['user_id'],
      'email' => $user['email'],
      'role' => $user['role']
    ];

    // Redirect based on role
    switch ($user['role']) {
      case 'admin':
        header('Location: admin/dashboard_admin.php');
        exit;
      case 'trainer':
        header('Location: trainer/dashboard_trainer.php');
        exit;
      case 'employee':
        header('Location: employee/dashboard_employee.php');
        exit;
      default:
        $error = "Invalid role. Please contact the administrator.";
    }
  } else {
    $error = "Invalid email or password.";
  }
}
?>
<!doctype html>
  <html lang="en">
  <head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - ETMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
    background: linear-gradient(135deg, #ffd6e0, #ffe6f2, #fff6f9);
    font-family: 'Poppins', sans-serif;
    color: #5a4a4a;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0;
    padding: 20px;
    }

    /* Login Card */
    .login-card {
      background-color: #fff;
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
      transition: transform 0.2s ease-in-out;
    }

    .login-card:hover {
      transform: translateY(-5px);
    }

    /* Title */
    .login-title {
      color: #d63384;
      font-weight: 700;
      text-align: center;
      margin-bottom: 25px;
      font-size: 1.8rem;
    }

    /* Form elements */
    .form-label {
      font-weight: 500;
      color: #6d214f;
    }

    .form-control {
      border-radius: 12px;
      border: 1px solid #f5a6c2;
      font-size: 1rem;
    }

    .form-control:focus {
      border-color: #f78fb3;
      box-shadow: 0 0 0 0.2rem rgba(247,143,179,0.25);
    }

    .btn-primary {
      background-color: #f78fb3;
      border: none;
      border-radius: 12px;
      font-weight: 600;
      font-size: 1rem;
      padding: 10px;
    }

    .btn-primary:hover {
      background-color: #f5a6c2;
      transform: scale(1.03);
    }

    /* Links */
    a {
      color: #d63384;
      text-decoration: none;
      font-weight: 500;
    }

    a:hover {
      text-decoration: underline;
    }

    /* Alert box */
    .alert {
      border-radius: 10px;
      font-size: 0.95rem;
    }

    /* ===== Responsive adjustments ===== */
    @media (max-width: 768px) {
      body {
        padding: 10px;
      }

      .login-card {
        padding: 30px 20px;
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
      }

      .login-title {
        font-size: 1.5rem;
        margin-bottom: 20px;
      }

      .form-control {
        font-size: 0.95rem;
      }

      .btn-primary {
        font-size: 0.95rem;
        padding: 9px;
      }

      p {
        font-size: 0.9rem;
      }
    }

    @media (max-width: 480px) {
      .login-card {
        padding: 25px 15px;
      }

      .login-title {
        font-size: 1.3rem;
      }

      .form-control {
        font-size: 0.9rem;
      }

      .btn-primary {
        font-size: 0.9rem;
        padding: 8px;
      }
    }

</style>
</head>
<body>
  <div class="login-card">
    <h3 class="login-title">ETMS Login</h3>

    <?php if ($error): ?>
      <div class="alert alert-danger text-center"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['registered'])): ?>
      <div class="alert alert-success text-center">Registration successful! Please log in.</div>
    <?php endif; ?>

    <form method="post">
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input name="email" type="email" class="form-control" placeholder="Enter your email" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input name="password" type="password" class="form-control" placeholder="Enter your password" required>
      </div>
      <button class="btn btn-primary w-100" type="submit">Login</button>
    </form>

    <p class="mt-3 text-center">
      Don’t have an account? <a href="register.php">Create one</a>
    </p>
  </div>
</body>
</html>
