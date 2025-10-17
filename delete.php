<?php include 'config.php'; ?>

<?php
$c_id = !empty($_GET['c_id']) ? $_GET['c_id'] : '';
$delete = "DELETE FROM `Company` WHERE c_id='$c_id'";
$data = mysqli_query($con, $delete);
header("Location: user.php");
?>