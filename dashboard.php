<?php include 'header.php'; ?>
<!-- Admin Dashboard Welcome Section -->
<div class="welcome-dashboard text-center bg-white p-5 shadow rounded-4">
  <h1 class="display-5 fw-bold gradient-text mb-3">
    <i class="fas fa-user-shield me-2"></i>Welcome Admin
  </h1>

</div>

<style>
  .welcome-dashboard {
    background: #ffffff;
    border-radius: 1rem;
    transition: 0.3s ease-in-out;
  }

  .welcome-dashboard:hover {
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
  }

  .welcome-dashboard .btn {
    border-radius: 8px;
    padding: 12px 24px;
    background: linear-gradient(to right, #6a11cb, #2575fc);
  }

  .gradient-text {
    background: linear-gradient(to right, #6a11cb, #2575fc);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    color: transparent;
  }
</style>

<?php include 'footer.php'; ?>