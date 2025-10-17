<?php
include 'config.php';
session_start();

if (isset($_POST['login_btn'])) {
  $l_email = $_POST['login_email'];
  $l_pass = $_POST['login_password'];

  $login = "SELECT * FROM `register` WHERE r_email='$l_email' AND `r_pass`='$l_pass' AND `r_status`='1'";
  $result = mysqli_query($con, $login);

  if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);

    $sid = session_id();
    $_SESSION['WADMIN'] = $sid;
    $_SESSION['logintype'] = 'user';
    $_SESSION['r_id'] = $row['r_id'];
    $_SESSION['login_email'] = $row['r_email'];
    $_SESSION['login_password'] = $_row['r_pass'];

    header("Location:dashboard.php");
    exit;
  } else {
    header("Location: login.php");
    exit;
  }
}

$user_input = $_POST['captcha_input'] ?? '';

if (empty($user_input)) {
  die("Please enter the verification code.");
}

if (strtoupper($user_input) !== $_SESSION['captcha']) {
  die("Incorrect CAPTCHA. Please try again.");
}

// If valid
echo "CAPTCHA matched! Proceed with form submission.";

?>