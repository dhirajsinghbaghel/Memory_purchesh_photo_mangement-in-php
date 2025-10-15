<?php
  require("database.php");
  session_start();
  $id = $_POST['id'];
  $oldName = $_POST['old_name'];
  $path = pathinfo($oldName);
  $ext = $path['extension'];
  $newName = $_POST['new_name'];
  $cmpNew = $newName.".".$ext;
  $tmpName = $cmpNew;
  $cmpNew = $path['dirname']."/".$cmpNew;
  $check = file_exists($cmpNew);
  if($check){
    echo "file already exists please upload other file";
  }else {
    $table = $_SESSION['table'];
    rename($oldName,$cmpNew);
    $sql_code = "UPDATE $table   SET image_name='$tmpName',
    image_path='$cmpNew' WHERE id='$id'";
    // print_r($sql_code);
    $db->query($sql_code);
    echo "success";
  }
  // rename("../gallery/user_1/d.jpg","../gallery/user_1/keerti.jpg");
 ?>
