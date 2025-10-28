<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register - ETMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body {
    background: linear-gradient(135deg, #ffe6f2, #fff6f9, #ffd6e0);
    font-family: 'Poppins', sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0;
    padding: 20px;
  }

  .register-card {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 25px;
    box-shadow: 0 8px 25px rgba(255, 182, 193, 0.4);
    padding: 40px;
    width: 100%;
    max-width: 500px;
    text-align: center;
    transition: transform 0.3s ease-in-out;
  }

  .register-card:hover {
    transform: translateY(-5px);
  }

  .register-card h3 {
    color: #e75480;
    font-weight: 700;
    margin-bottom: 25px;
    font-size: 1.8rem;
  }

  p {
    font-size: 1rem;
  }

  .role-btn {
    display: block;
    width: 100%;
    padding: 15px;
    border: none;
    border-radius: 14px;
    color: white;
    font-weight: 600;
    font-size: 1.05em;
    margin-bottom: 15px;
    text-decoration: none;
    transition: transform 0.3s, box-shadow 0.3s;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  }

  .role-btn:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 14px rgba(0,0,0,0.15);
  }

  .btn-admin { background: linear-gradient(135deg, #f78fb3, #f5a6c2); }
  .btn-trainer { background: linear-gradient(135deg, #ffb6f9, #f368e0); }
  .btn-employee { background: linear-gradient(135deg, #fdd3a5, #feca57); color: #5a4a4a; }
  .btn-employee:hover { color: #fff; }

  a.login-link {
    color: #e75480;
    text-decoration: none;
    font-weight: 500;
  }

  a.login-link:hover { text-decoration: underline; }

  /* ===================== Responsive Styles ===================== */
  @media (max-width: 768px) {
    body {
      padding: 15px;
    }

    .register-card {
      padding: 30px 25px;
      max-width: 90%;
      border-radius: 20px;
    }

    .register-card h3 {
      font-size: 1.5rem;
    }

    .role-btn {
      font-size: 0.95rem;
      padding: 12px;
    }

    p {
      font-size: 0.9rem;
    }
  }

  @media (max-width: 480px) {
    body {
      padding: 10px;
    }

    .register-card {
      padding: 25px 20px;
      border-radius: 18px;
    }

    .register-card h3 {
      font-size: 1.3rem;
      margin-bottom: 20px;
    }

    .role-btn {
      font-size: 0.9rem;
      padding: 10px;
    }

    p {
      font-size: 0.85rem;
    }
  }

</style>
</head>
<body>
  <div class="register-card">
    <h3>✨ Create Your Account ✨</h3>

    <!-- ROLE SELECTION -->
    <p class="text-muted mb-4">Choose your registration type:</p>

    <a href="register_admin.php" class="role-btn btn-admin">💼 Register as Admin</a>
    <a href="register_trainer.php" class="role-btn btn-trainer">🎓 Register as Trainer</a>
    <a href="register_employee.php" class="role-btn btn-employee">👷 Register as Employee</a>

    <p class="mt-3">Already have an account? <a href="index.php" class="login-link">Login here</a></p>
  </div>
</body>
</html>
