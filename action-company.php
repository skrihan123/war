<?php include 'config.php'; ?>

<?php
if (isset($_POST['register'])) {
  $fullname = $_POST['cw_name'];
  $email = $_POST['cw_email'];
  $age = $_POST['cw_age'];
  $contact = $_POST['cw_phone'];
  $position = $_POST['cw_position'];

  $query = "INSERT INTO `company` (c_fullname, c_email, c_age, c_phone, c_work, c_status) VALUES ('$fullname', '$email', '$age', '$contact', '$position', '1')";
  $data = mysqli_query($con, $query);

  header("Location: user.php");
}
?>