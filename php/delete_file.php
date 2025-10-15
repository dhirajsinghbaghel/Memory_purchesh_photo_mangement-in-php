<?php
  require("database.php");
  session_start();
  $id = $_POST['id'];
  $email = $_POST['email'];
  $tableName = $_SESSION['table'];

  $sqlCode = "SELECT * FROM $tableName WHERE id='$id'";
  $res = $db->query($sqlCode);
  if($res->num_rows>0){
    $row = $res->fetch_assoc();
    $oldSize = $row['image_size'];
    $image_path = $row['image_path'];
    $deleteData = "DELETE FROM $tableName WHERE id='$id'";
    if($db->query($deleteData)){
      $getUserData = "SELECT * FROM ragistration WHERE email='$email'";
      $dataRes = $db->query($getUserData);
      // print_r($dataRes);
      if($dataRes->num_rows>0){
        $userRes = $dataRes->fetch_assoc();
        $used_memory = $userRes['used_memory'];
        $remSize = $used_memory-$oldSize;
        // print_r($remsize);
        $updateData = "UPDATE ragistration SET used_memory='$remSize'WHERE email='$email'";
        if($db->query($updateData)){
          if(unlink($image_path)){
            echo "success";
          }else {
            echo "Failed";
          }
        }else {
          echo "something went wrong !!";
        }
      }else {
        echo "user not found";
      }
    }else {
      echo "something went wrong !!";
    }
  }else {
    echo "image not found";
  }
?>
