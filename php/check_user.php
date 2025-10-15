<?php
require("database.php");
$email = $_GET['email'];
$check = "SELECT * FROM ragistration WHERE email='$email'";
$res = $db->query($check);
// print_r($res);
if($res->num_rows>0){
  echo "user exist";
}else {
  echo "new user";
}
 ?>
