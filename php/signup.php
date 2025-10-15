<?php
require("database.php");

$alldata = "89562314789520124589652314";
$otp = [];
$len = strlen($alldata)-1;
for($i=0;$i<6;$i++){
  $num = rand(0,$len);
  $otp[] = $alldata[$num];
}
$strotp = implode($otp);

$clientemail = $_POST['email'];

$checkUser = "SELECT * FROM ragistration WHERE email ='$clientemail'";

$check_res = $db->query($checkUser);

if($check_res->num_rows>0){
  echo "User Exist";
}else{
  $fullname = $_POST['fullname'];
  $email = $_POST['email'];
  $pass = md5($_POST['password']);
  $store_code = "INSERT INTO ragistration (fullname,email,password,activation_code)
  VALUES ('$fullname','$email','$pass','$strotp')";
  if($db->query($store_code)){
    $check = mail($email, "singup","Thank You ".$fullname."  Your Account Activation OTP Is  ".$strotp);
    echo "Please check your email to get activation code is";
  }else {
     echo "user Not register";
  }
};
?>
