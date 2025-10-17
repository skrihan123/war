<?php include 'config.php'; ?>
<?php
$c_id = isset($_POST['c_id']) ? $_POST['c_id'] : (isset($_GET['c_id']) ? $_GET['c_id'] : '');
if (isset($_POST['update'])) {
  $firstname = $_POST['cw_name'];
  $email = $_POST['cw_email'];
  $age = $_POST['cw_age'];
  $contact = $_POST['cw_phone'];
  $position = $_POST['cw_position'];

  $update = "UPDATE `company` SET c_fullname='$firstname', c_email='$email', c_age='$age', c_phone='$contact', c_work='$position' WHERE c_id='$c_id'";
  $data = mysqli_query($con, $update);

  header("Location:user.php");
}
?>