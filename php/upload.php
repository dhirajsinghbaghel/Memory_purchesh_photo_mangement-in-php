<?php
session_start();
require ("database.php");
$file = $_FILES['photo'];
$tmp_loc = $file['tmp_name'];
// print_r($file);
// exit;
$name = $file['name'];
$fileType = $file['type'];
$fileSize = round($file['size']/1024/1024,2);
$email = $_SESSION['email'];
$query = "SELECT * FROM ragistration WHERE email='$email'";
$res = $db->query($query);
if($res->num_rows>0){
  $res = $res->fetch_assoc();
  if ($res['plan']=="free"|| $res['plan']=="startar") {
    $folderName = "user_".$res['id']."/".$name;
    $completePath = "../gallery/".$folderName;
    $thumbName = "user_".$res['id']."/"."thumb_".$name;
    $thumbcompletePath = "../gallery/".$thumbName;
    $used = $res['used_memory'];
    $total_storage = $res['memory_size'];
    $freeSpace = $total_storage-$used;
    if($fileSize<=$freeSpace){
      if(file_exists($completePath)){
        echo "file exists upload other file or rename file";
      }else {
        $tableName = "user_".$res['id'];
        $insertData = "INSERT INTO $tableName (image_name,image_size,image_path,thumb_path)
        VALUES('$name','$fileSize','$completePath','$thumbcompletePath')";
        if($db->query($insertData)){
          $updateSize = $used+$fileSize;
          $updateSize = round($updateSize,2);
          $updateData = "UPDATE ragistration SET used_memory='$updateSize' WHERE email='$email'";
          if($db->query($updateData)){
            // Example = "../gallery/user_29/abc.png"
            if(move_uploaded_file($tmp_loc,"../gallery/".$folderName)){
              $countImage = "SELECT COUNT(id) AS result FROM $tableName";
              $countImageres = $db->query($countImage);
              $countImageres = $countImageres->fetch_assoc();
              $count = $countImageres['result'];
              $freeSpace = round($total_storage-$updateSize,2);
              $allres = [$freeSpace,$total_storage,$count,$updateSize];
              if($fileType=="image/jpeg"){
                $pixel = imagecreatefromjpeg("../gallery/".$folderName);
                $o_w = imagesx($pixel);
                $o_h= imagesy($pixel);
                $ratio = 100/$o_w;// kitni widh rakhni hai / $o_w;
                $h = $ratio*$o_h;
                $canvas = imagecreatetruecolor(100,100);
                imagecopyresampled($canvas,$pixel,0,0,0,0,100,$h,$o_w,$o_h);
                imagejpeg($canvas,$thumbcompletePath);
                imagedestroy($pixel);
              }
              if($fileType=="image/png"){
                $pixel = imagecreatefrompng("../gallery/".$folderName);
                $o_w = imagesx($pixel);
                $o_h= imagesy($pixel);
                $ratio = 100/$o_w;// kitni widh rakhni hai / $o_w;
                $h = $ratio*$o_h;
                $canvas = imagecreatetruecolor(100,100);
                imagecopyresampled($canvas,$pixel,0,0,0,0,100,$h,$o_w,$o_h);
                imagepng($canvas,$thumbcompletePath);
                imagedestroy($pixel);
              }
              if($fileType=="image/svg"){
                $pixel = imagecreatefromsvg("../gallery/".$folderName);
                $o_w = imagesx($pixel);
                $o_h= imagesy($pixel);
                $ratio = 100/$o_w;// kitni widh rakhni hai / $o_w;
                $h = $ratio*$o_h;
                $canvas = imagecreatetruecolor(100,100);
                imagecopyresampled($canvas,$pixel,0,0,0,0,100,$h,$o_w,$o_h);
                imagesvg($canvas,$thumbcompletePath);
                imagedestroy($pixel);
              }
              if($fileType=="image/gif"){
                $pixel = imagecreatefromgif("../gallery/".$folderName);
                $o_w = imagesx($pixel);
                $o_h= imagesy($pixel);
                $ratio = 100/$o_w;// kitni widh rakhni hai / $o_w;
                $h = $ratio*$o_h;
                $canvas = imagecreatetruecolor(100,100);
                imagecopyresampled($canvas,$pixel,0,0,0,0,100,$h,$o_w,$o_h);
                imagegif($canvas,$thumbcompletePath);
                imagedestroy($pixel);
              }
              if($fileType=="image/webp"){
                $pixel = imagecreatefromwebp("../gallery/".$folderName);
                $o_w = imagesx($pixel);
                $o_h= imagesy($pixel);
                $ratio = 100/$o_w;// kitni widh rakhni hai / $o_w;
                $h = $ratio*$o_h;
                $canvas = imagecreatetruecolor(100,100);
                imagecopyresampled($canvas,$pixel,0,0,0,0,100,$h,$o_w,$o_h);
                imagewebp($canvas,$thumbcompletePath);
                imagedestroy($pixel);
              }
              if($fileType=="image/avif"){
                $pixel = imagecreatefromavif("../gallery/".$folderName);
                $o_w = imagesx($pixel);
                $o_h= imagesy($pixel);
                $ratio = 100/$o_w;// kitni widh rakhni hai / $o_w;
                $h = $ratio*$o_h;
                $canvas = imagecreatetruecolor(100,100);
                imagecopyresampled($canvas,$pixel,0,0,0,0,100,$h,$o_w,$o_h);
                imageavif($canvas,$thumbcompletePath);
                imagedestroy($pixel);
              }
              echo json_encode($allres);
            }else {
              echo "falied";
            }
          }else {
            echo "upload failed";
          }
        }else {
          echo "something went wrong !!!!";
        }
      }
    }else {
      echo "file is to large upload other image purchase some memory";
    }

  }
// exclusive plan code
if ($res['plan']=="exclusive") {
$folderName = "user_".$res['id']."/".$name;
$completePath = "../gallery/".$folderName;
$thumbName = "user_".$res['id']."/"."thumb_".$name;
$thumbcompletePath = "../gallery/".$thumbName;
$used = $res['used_memory'];
$total_storage = $res['memory_size'];
  if(file_exists($completePath)){
    echo "file exists upload other file or rename file";
  }else {
    $tableName = "user_".$res['id'];
    $insertData = "INSERT INTO $tableName (image_name,image_size,image_path,,thumb_path)
    VALUES('$name','$fileSize','$completePath',,'$thumbcompletePath')";
    if($db->query($insertData)){
      $updateSize = $used+$fileSize;
      $updateSize = round($updateSize,2);
      $updateData = "UPDATE ragistration SET used_memory='$updateSize' WHERE email='$email'";
      if($db->query($updateData)){
        // Example = "../gallery/user_29/abc.png"
        if(move_uploaded_file($tmp_loc,"../gallery/".$folderName)){
          $countImage = "SELECT COUNT(id) AS result FROM $tableName";
          $countImageres = $db->query($countImage);
          $countImageres = $countImageres->fetch_assoc();
          $count = $countImageres['result'];
          $freeSpace = round($total_storage-$updateSize,2);
          $allres = ["Unlimited",$count,$updateSize];
          if($fileType=="image/jpeg"){
            $pixel = imagecreatefromjpeg("../gallery/".$folderName);
            $o_w = imagesx($pixel);
            $o_h= imagesy($pixel);
            $ratio = 100/$o_w;// kitni widh rakhni hai / $o_w;
            $h = $ratio*$o_h;
            $canvas = imagecreatetruecolor(100,100);
            imagecopyresampled($canvas,$pixel,0,0,0,0,100,$h,$o_w,$o_h);
            imagejpeg($canvas,$thumbcompletePath);
            imagedestroy($pixel);
          }
          if($fileType=="image/png"){
            $pixel = imagecreatefrompng("../gallery/".$folderName);
            $o_w = imagesx($pixel);
            $o_h= imagesy($pixel);
            $ratio = 100/$o_w;// kitni widh rakhni hai / $o_w;
            $h = $ratio*$o_h;
            $canvas = imagecreatetruecolor(100,100);
            imagecopyresampled($canvas,$pixel,0,0,0,0,100,$h,$o_w,$o_h);
            imagepng($canvas,$thumbcompletePath);
            imagedestroy($pixel);
          }
          if($fileType=="image/svg"){
            $pixel = imagecreatefromsvg("../gallery/".$folderName);
            $o_w = imagesx($pixel);
            $o_h= imagesy($pixel);
            $ratio = 100/$o_w;// kitni widh rakhni hai / $o_w;
            $h = $ratio*$o_h;
            $canvas = imagecreatetruecolor(100,100);
            imagecopyresampled($canvas,$pixel,0,0,0,0,100,$h,$o_w,$o_h);
            imagesvg($canvas,$thumbcompletePath);
            imagedestroy($pixel);
          }
          if($fileType=="image/gif"){
            $pixel = imagecreatefromgif("../gallery/".$folderName);
            $o_w = imagesx($pixel);
            $o_h= imagesy($pixel);
            $ratio = 100/$o_w;// kitni widh rakhni hai / $o_w;
            $h = $ratio*$o_h;
            $canvas = imagecreatetruecolor(100,100);
            imagecopyresampled($canvas,$pixel,0,0,0,0,100,$h,$o_w,$o_h);
            imagegif($canvas,$thumbcompletePath);
            imagedestroy($pixel);
          }
          if($fileType=="image/webp"){
            $pixel = imagecreatefromwebp("../gallery/".$folderName);
            $o_w = imagesx($pixel);
            $o_h= imagesy($pixel);
            $ratio = 100/$o_w;// kitni widh rakhni hai / $o_w;
            $h = $ratio*$o_h;
            $canvas = imagecreatetruecolor(100,100);
            imagecopyresampled($canvas,$pixel,0,0,0,0,100,$h,$o_w,$o_h);
            imagewebp($canvas,$thumbcompletePath);
            imagedestroy($pixel);
          }
          if($fileType=="image/avif"){
            $pixel = imagecreatefromavif("../gallery/".$folderName);
            $o_w = imagesx($pixel);
            $o_h= imagesy($pixel);
            $ratio = 100/$o_w;// kitni widh rakhni hai / $o_w;
            $h = $ratio*$o_h;
            $canvas = imagecreatetruecolor(100,100);
            imagecopyresampled($canvas,$pixel,0,0,0,0,100,$h,$o_w,$o_h);
            imageavif($canvas,$thumbcompletePath);
            imagedestroy($pixel);
          }
          echo json_encode($allres);
        }else {
          echo "something went wrong try after some ";
        }
      }else {
        echo "upload failed";
      }
    }else {
      echo "something went wrong !!!!";
    }
  }
}
}else {
  echo " rows exist!! please type again later after some time";
}

 ?>
