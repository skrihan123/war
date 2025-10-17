<?php
require_once('../admin/config/config.php');
$action = $_REQUEST['submit'];
switch ($action) {
  case 'addOpportunity':
    $o_name = mysqli_real_escape_string($db, $_POST['opt_name']);
    $o_email = mysqli_real_escape_string($db, $_POST['opt_email']);
    $o_c_code = mysqli_real_escape_string($db, $_POST['opt_country_code']);
    $o_phone = mysqli_real_escape_string($db, $_POST['opt_phone']);
    $o_opportunity = mysqli_real_escape_string($db, $_POST['opt_opportunity']);

    $db->query("INSERT INTO `opportunity`(`op_name`, `op_email`,`op_countrycode`, `op_phone`, `op_document`, `op_opportunity`, `op_status`) VALUES ('$o_name', '$o_email', '$o_c_code',  '$o_phone', '', '$o_opportunity', '1')");
    $lid = mysqli_insert_id($db);
    if ($_FILES["opt_document"]["size"] > 0) {
      //echo $lid;exit;
      $photo = $_FILES['opt_document']['name'];
      $randgit = rand(100, 999); // don't use leading 0s
      $rano = date('His');
      $spacer = array(' ', '-', '/', '%', '@');
      $filenamenew = str_replace(' ', '-', strtolower($o_name)) . '_' . $randgit . $rano . '_' . str_replace($spacer, '_', $photo);
      $uploadPath = "../uploads/" . $filenamenew;
      // Move the uploaded file to the uploads directory
      move_uploaded_file($_FILES['opt_document']['tmp_name'], $uploadPath);
      $db->query("UPDATE `opportunity` SET op_document='$filenamenew' WHERE op_id='$lid'");
    }
    header("Location:../thankyou");
    break;
  default:
    header("Location: ../404");
}
?>