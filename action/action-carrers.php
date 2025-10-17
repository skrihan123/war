<?php
require_once('../admin/config/config.php');
$action = $_REQUEST['submit'];
switch ($action) {
  case 'addCarrers':
    $c_name = mysqli_real_escape_string($db, $_POST['crs_name']);
    $c_email = mysqli_real_escape_string($db, $_POST['crs_email']);
    $c_phone = mysqli_real_escape_string($db, $_POST['crs_phone']);
    $c_apply = mysqli_real_escape_string($db, $_POST['crs_apply']);
    $c_message = mysqli_real_escape_string($db, $_POST['crs_message']);
    
    $db->query("INSERT INTO `carrers`(`cr_name`, `cr_email`, `cr_phone`, `cr_apply`, `cr_resume`, `cr_message`, `cr_status`) VALUES ('$c_name', '$c_email', '$c_phone', '$c_apply', '', '$c_message', '1')");
    $lid = mysqli_insert_id($db);
    if ($_FILES["crs_resume"]["size"] > 0) {
      $photo = $_FILES['crs_resume']['name'];
      $randgit = rand(100, 999); // don't use leading 0s
      $rano = date('His');
      $spacer = array(' ', '-', '/', '%', '@');
      $filenamenew = str_replace(' ', '-', strtolower($c_name)) . '_' . $randgit . $rano . '_' . str_replace($spacer, '_', $photo);
      $uploadPath = "../uploads/" . $filenamenew;
      // Move the uploaded file to the uploads directory
      move_uploaded_file($_FILES['crs_resume']['tmp_name'], $uploadPath);
      $db->query("UPDATE `carrers` SET cr_resume='$filenamenew' WHERE cr_id='$lid'");
    }
    header("Location:../thankyou");
    break;
  default:
    header("Location: ../404");
}
?>