<?php
include 'config.php';
session_start();

if (!empty($_SESSION['WADMIN'])) {
  if ($_SESSION['WADMIN'] == session_id() && $_SESSION['logintype'] != '') {
    header("Location: dashboard.php");
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Form</title>

  <!-- Bootstrap 5 CSS CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    body {
      background: linear-gradient(to right, #6a11cb, #2575fc);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', sans-serif;
      padding: 20px;
    }

    .login-form {
      background-color: #ffffff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      width: 100%;
    }

    .login-form h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #6a11cb;
      font-weight: 700;
    }

    .form-control:focus {
      border-color: #6a11cb;
      box-shadow: 0 0 0 0.2rem rgba(106, 17, 203, 0.25);
    }

    .btn-custom {
      background-color: #6a11cb;
      border-color: #6a11cb;
      color: #fff;
      transition: 0.3s ease-in-out;
    }

    .btn-custom:hover {
      background-color: #2575fc;
      border-color: #2575fc;
    }

    .text-muted a {
      color: #2575fc;
      text-decoration: none;
    }

    .text-muted a:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>

  <div class="container">
    <div class="row justify-content-center">
      <!-- Medium width: 6 columns, Large width: 5 -->
      <div class="col-md-6 col-lg-5">
        <div class="login-form">
          <h2>Login</h2>
          <form action="login_action.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
              <label for="email" class="form-label">Email Address</label>
              <input type="email" name="login_email" class="form-control" placeholder="example@domain.com" required>
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" name="login_password" class="form-control" placeholder="••••••••" required>
            </div>

            <div class="mb-3">
              <label for="captcha" class="form-label">Verification Code</label>
              <input type="text" class="form-control" name="captcha_input" placeholder="Enter code" required>
              <br>
              <img src="captcha.php" alt="Verification Code" id="captcha-img" style="cursor:pointer;" onclick="this.src='captcha.php?' + Math.random();">
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-custom" name="login_btn" value="submit">Login</button>
            </div>

            <p class="text-center text-muted mt-3">
              Don't have an account? <a href="signup.php">Sign Up</a>
            </p>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap 5 JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>