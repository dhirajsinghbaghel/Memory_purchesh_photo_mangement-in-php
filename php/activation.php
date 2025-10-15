<?php
 require("database.php");
 $activation_code = $_POST['activation_code'];
 $email = $_POST['email'];
 $getData = "SELECT * FROM ragistration WHERE activation_code='$activation_code'AND email='$email'";

 $res = $db->query($getData);
 if($res->num_rows>0){
   $data = $res->fetch_assoc();
   $id = $data['id'];
   $update = "UPDATE ragistration SET status='active' WHERE id='$id'";
   $update_res = $db->query($update);
   if($update_res){
     $table_name = "user_".$id;
     mkdir("../gallery/".$table_name);
     $createTable = "CREATE TABLE $table_name(
       id INT(255) NOT NULL AUTO_INCREMENT,
       image_name VARCHAR (255),
       image_size VARCHAR (255),
       image_path VARCHAR (255),
        thumb_path VARCHAR (255),
       create_date DATETIME DEFAULT CURRENT_TIMESTAMP,
       PRIMARY KEY(id)
     )";
     $res = $db->query($createTable);
     if($res){
     echo "Activation success";
     }else {
       echo "Activation failed";
     }

   }
 }else {
   echo "Activation wrong";
 }
?>
