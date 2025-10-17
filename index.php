<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Landing Page</title>

  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
    }

    .hero {
      background: linear-gradient(to right, #6a11cb, #2575fc);
      color: white;
      padding: 100px 0;
      text-align: center;
    }

    .hero h1 {
      font-size: 3rem;
      font-weight: bold;
    }

    .hero p {
      font-size: 1.2rem;
      margin-top: 20px;
    }

    .features {
      padding: 60px 0;
    }

    .features h3 {
      color: #6a11cb;
    }

    .cta {
      background-color: #f8f9fa;
      padding: 60px 0;
      text-align: center;
    }

    .cta h2 {
      margin-bottom: 20px;
    }

    footer {
      background: #343a40;
      color: white;
      padding: 20px 0;
      text-align: center;
    }

    .navbar-brand {
      font-weight: bold;
      font-size: 24px;
    }

    .nav-link {
      font-weight: 500;
      text-transform: uppercase;
      margin: 0 15px;
    }

    .navbar-nav {
      display: flex;
      justify-content: center;
      align-items: center;
      width: 100%;
    }

    .navbar-toggler {
      border: none;
    }

    .login-btn {
      margin-left: 15px;
    }

    .hero .btn {
      transition: background-color 0.3s ease;
    }

    .hero .btn:hover {
      background-color: #2575fc;
    }

    .floating-icons {
      position: fixed;
      bottom: 30px;
      right: 30px;
      z-index: 1000;
    }

    .floating-icons a {
      display: block;
      margin: 10px 0;
      font-size: 30px;
      color: #fff;
      background-color: #2575fc;
      border-radius: 50%;
      padding: 10px;
      text-align: center;
      transition: transform 0.3s ease, background-color 0.3s ease;
    }

    .floating-icons a:hover {
      transform: scale(1.1);
      background-color: #6a11cb;
    }

    .whatsapp-icon {
      background-color: #25d366 !important;
      border-radius: 50%;
      padding: 50px;
    }

    @media (max-width: 768px) {
      .login-btn {
        margin-left: 0;
        margin-top: 10px;
      }

      .navbar-nav {
        flex-direction: column;
        align-items: center;
      }

      .nav-link {
        margin: 10px 0;
      }

      .floating-icons {
        bottom: 20px;
        right: 20px;
      }

      .floating-icons a {
        font-size: 25px;
      }
    }
  </style>
</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
    <div class="container">
      <a class="navbar-brand" href="#">🚀 YourBrand</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-center w-100">
          <li class="nav-item">
            <a class="nav-link active" href="#">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Services</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Contact</a>
          </li>
        </ul>
        <a href="login.php" class="btn btn-outline-light login-btn">Login</a>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <div class="container">
      <h1>Build Your Dream Website</h1>
      <p>Fast, modern, and mobile responsive with Bootstrap 5</p>
      <a href="#contact" class="btn btn-light btn-lg mt-4">Get Started</a>
    </div>
  </section>

  <!-- Features Section -->
  <section class="features text-center">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-4">
          <h3>Modern Design</h3>
          <p>Clean, minimal, and professional design that fits all devices.</p>
        </div>
        <div class="col-md-4">
          <h3>Responsive Layout</h3>
          <p>Works perfectly on desktops, tablets, and smartphones.</p>
        </div>
        <div class="col-md-4">
          <h3>Easy to Customize</h3>
          <p>Built with Bootstrap 5 for quick and easy customization.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Call To Action -->
  <section class="cta">
    <div class="container">
      <h2>Ready to Launch?</h2>
      <p>Let’s create something great together. Contact us now.</p>
      <a href="#contact" class="btn btn-primary btn-lg">Contact Us</a>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container">
      <p>&copy; 2025 YourBrand. All rights reserved.</p>
    </div>
  </footer>

  <!-- Floating Action Icons (Services, About, Contact, WhatsApp) -->
  <div class="floating-icons">

    <a href="https://wa.me/1234567890" class="whatsapp-icon text-white" title="Chat on WhatsApp">
      <i class="bi bi-whatsapp"></i>
    </a>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Bootstrap Icons CDN for the icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
</body>

</html>