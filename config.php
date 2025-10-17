<?php
$server = "localhost";
$user = "root";
$pass = "";
$db = "war";
$con = mysqli_connect($server, $user, $pass, $db);

if($con){
  // echo "Database Is Connected";
}else{
  echo "Database Is Not Connected";
}
?>
