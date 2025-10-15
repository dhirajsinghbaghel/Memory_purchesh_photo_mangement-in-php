<?php
session_start();
//db connection
require ("../php/database.php");
 $auth = $_SESSION['email'];
 if (empty($auth)) {
   header("Location:../index.php");
   exit;
 }
 $plan = $_GET['plan'];
 $razorpay_payment_id = $_GET['razorpay_payment_id'];
 $amt = $_GET['amt'];
// print_r($razorpay_payment_id);
$todayDate = date('Y-m-d');
$cal_Date =  new DateTime();
$cal_Date->add(new DateInterval('P30D'));
$exdate = $cal_Date->format('Y-m-d');
// print_r($todayDate);
if ($plan=="startar") {
  $checkpaymentId= "SELECT * FROM ragistration WHERE email='$auth' AND payment_id='$razorpay_payment_id'";
    $checkpaymentId_res = $db->query($checkpaymentId);
    $user_data = $checkpaymentId_res->fetch_assoc();
    $oldSize = $user_data['memory_size']==''?10:$user_data['memory_size'];
    $final_memorySize = $oldSize+1024;
    if ($checkpaymentId_res->num_rows<1) {
      // print_r($final_memorySize);
      $update_sqlcode = "UPDATE ragistration SET memory_size='$final_memorySize',plan='startar',purchesh_date='$todayDate',expiry_date='$exdate',payment_id='$razorpay_payment_id' WHERE email='$auth'";
      if ($db->query($update_sqlcode)) {

        // echo "success";
        $_SESSION['payment_msg']="payment Success";
        header("Location:profile.php");
      }else {
        // echo "failed";
        $_SESSION['payment_msg']="payment Failed";
            header("Location:profile.php");
      }
  }else {
    echo "something wrong";
  }
}

if ($plan=="exclusive") {
  $checkpaymentId= "SELECT * FROM ragistration WHERE email='$auth' AND payment_id='$razorpay_payment_id'";
    $checkpaymentId_res = $db->query($checkpaymentId);
    $user_data = $checkpaymentId_res->fetch_assoc();
    // $oldSize = $user_data['memory_size']==''?10:$user_data['memory_size'];
    // $final_memorySize = $oldSize+1024;
    if ($checkpaymentId_res->num_rows<1) {
      // print_r($final_memorySize);
      $update_sqlcode = "UPDATE ragistration SET memory_size='0',plan='exclusive',purchesh_date='$todayDate',expiry_date='$exdate',payment_id='$razorpay_payment_id' WHERE email='$auth'";
      if ($db->query($update_sqlcode)) {

        // echo "success";
        $_SESSION['payment_msg']="payment Success";
        header("Location:profile.php");
      }else {
        // echo "failed";
        $_SESSION['payment_msg']="payment Failed";
            header("Location:profile.php");
      }
  }else {
    echo "something wrong";
  }
}


 ?>
