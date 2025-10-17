<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Signup Form</title>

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

    .signup-form {
      background-color: #ffffff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      width: 100%;
    }

    .signup-form h2 {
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
        <div class="signup-form">
          <h2>Create Account</h2>
          <form action="signup-action.php" method="POST">
            <div class="mb-3">
              <label for="name" class="form-label">Full Name</label>
              <input type="text" name="rg_name" class="form-control" placeholder="John Doe" required>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email Address</label>
              <input type="email" name="rg_email" class="form-control" placeholder="example@domain.com" required>
            </div>

            <div class="mb-3">
              <label for="phone" class="form-label">Phone Number</label>
              <input type="tel" name="rg_phone" class="form-control" placeholder="+1 234 567 890" required>
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">Create Password</label>
              <input type="password" name="rg_password" class="form-control" placeholder="••••••••" required>
            </div>

            <div class="d-grid">
              <button type="submit" class="btn btn-custom" name="submit_btn" value="submit">Sign Up</button>
            </div>

            <p class="text-center text-muted mt-3">
              Already have an account? <a href="login.php">Login</a>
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