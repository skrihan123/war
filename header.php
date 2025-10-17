<?php
include 'config.php';
session_start();
if (!empty($_SESSION['WADMIN'])) {
  if ($_SESSION['WADMIN'] != session_id() && $_SESSION['logintype'] != 'user') {
    header("Location:login.php");
    exit;
  }
} else {
  header("Location:login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Custom CSS -->
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
    }

    .sidebar {
      height: 100vh;
      position: fixed;
      width: 250px;
      background: linear-gradient(to right, #6a11cb, #2575fc);
      color: white;
      padding-top: 20px;
      transition: all 0.3s ease;
    }

    .sidebar h2 {
      text-align: center;
      margin-bottom: 30px;
      font-weight: bold;
    }

    .sidebar a {
      color: white;
      padding: 15px 20px;
      display: block;
      text-decoration: none;
      font-size: 16px;
      transition: 0.3s;
    }

    .sidebar a:hover {
      background-color: rgba(255, 255, 255, 0.1);
      border-left: 4px solid #fff;
    }

    .main-content {
      margin-left: 250px;
      padding: 20px;
    }

    .topbar {
      background: linear-gradient(to right, #6a11cb, #2575fc);
      color: white;
      padding: 15px 20px;
      border-radius: 8px;
    }

    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
      transition: 0.3s;
    }

    .card:hover {
      transform: translateY(-3px);
    }

    .logout-btn {
      position: absolute;
      bottom: 20px;
      left: 20px;
      right: 20px;
      background-color: rgba(255, 255, 255, 0.2);
      border: none;
      color: white;
      padding: 12px;
      font-size: 16px;
      border-radius: 6px;
      text-align: center;
      cursor: pointer;
      transition: 0.3s;
    }

    .logout-btn:hover {
      background-color: rgba(255, 255, 255, 0.4);
    }

    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
      }

      .main-content {
        margin-left: 0;
      }
    }

    /* Sticky topbar inside main content */
    .sticky-topbar {
      position: sticky;
      top: 0;
      z-index: 1000;
      background: linear-gradient(to right, #6a11cb, #2575fc);
      color: white;
      padding: 15px 20px;
      border-radius: 8px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    /* Footer styling */
    footer {
      color: #6c757d;
    }

    .sidebar .dropdown-menu {
      background: rgba(0, 0, 0, 0.3);
      border: none;
      margin-left: 10px;
      width: 90%;
    }

    .sidebar .dropdown-item {
      color: white;
    }

    .sidebar .dropdown-item:hover {
      background-color: rgba(255, 255, 255, 0.1);
    }
  </style>
</head>

<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
    <!-- Sidebar Dropdown for Users -->
    <div class="dropdown">
      <a class="dropdown-toggle text-white d-block px-3 py-2" href="#" id="usersDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fas fa-users me-2"></i>Users
      </a>
      <ul class="dropdown-menu dropdown-menu-dark bg-gradient" aria-labelledby="usersDropdown">
        <li><a class="dropdown-item" href="update.php"><i class="fas fa-list me-2"></i>Update Users</a></li>
      </ul>
    </div>

    <a href="#"><i class="fas fa-cog me-2"></i>Settings</a>
    <a href="#"><i class="fas fa-chart-line me-2"></i>Reports</a>
    <a class="logout-btn" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <!-- Sticky Topbar -->
    <div class="topbar sticky-topbar d-flex justify-content-between align-items-center mb-4">
      <h4 class="mb-0">Welcome, Admin</h4>
      <span><i class="fas fa-user-circle me-1"></i> Admin</span>
    </div>