<?php include 'config.php'; ?>

<?php
if (isset($_POST['submit_btn'])) {
  $fullname = $_POST['rg_name'];
  $email =  $_POST['rg_email'];
  $contact = $_POST['rg_phone'];
  $pass = $_POST['rg_password'];

  $query = "INSERT INTO `register`(r_fullname, r_email, r_phone, r_pass, r_status) VALUES ('$fullname', '$email', '$contact', '$pass', '1')";
  $data = mysqli_query($con, $query);
  header("Location: login.php");
}
?>