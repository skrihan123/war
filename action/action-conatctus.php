<?php
require_once('../admin/config/config.php');
$action = $_REQUEST['submit'];
switch ($action) {
    case 'addContact':
        $c_name = mysqli_real_escape_string($db, $_POST['c_name']);
        $c_email = mysqli_real_escape_string($db, $_POST['c_email']);
        $c_phone = mysqli_real_escape_string($db, $_POST['c_phone']);
        $c_subject = mysqli_real_escape_string($db, $_POST['c_subject']);
        $c_message = mysqli_real_escape_string($db, $_POST['c_message']);


        $db->query("INSERT INTO `contact`(`ct_name`, `ct_email`, `ct_phone`, `ct_subject`, `ct_message`, `ct_status`) VALUES ('$c_name', '$c_email', '$c_phone', '$c_subject', '$c_message', '1')");

        header("Location:../thankyou");
        break;
    default:
        header("Location: ../404");
}
?>