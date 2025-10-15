<?php
require("database.php");
session_start();

  $email= $_POST['email'];
  $password = md5($_POST['password']);

  $checkUser ="SELECT email FROM ragistration WHERE email='$email'";
  $checkUserRes = $db->query($checkUser);
  if($checkUserRes->num_rows>0){
    $checkPass ="SELECT activation_code FROM ragistration WHERE email='$email' AND password = '$password'";
    $checkPassRes = $db->query($checkPass);
    if($checkPassRes->num_rows>0){
      $checkStatus = "SELECT email FROM ragistration WHERE email='$email' AND
      password='$password' AND status='active'";
      $checkStatusRes = $db->query($checkStatus);
      if($checkStatusRes->num_rows>0){
        $_SESSION = array(
          "email"=>$email
        );
        echo "Login Success";
      }else {
        $oldData = $checkPassRes->fetch_assoc();
        $strotp = $oldData['activation_code'];
        $check = mail($email, "singup","Thank You   Your Account Activation OTP Is  ".$strotp);
        echo "Panding";
      }
    }else {
      echo "Wrong credentaials";
    }
  }else {
    echo "Wrong credentaials";
  }
?>
