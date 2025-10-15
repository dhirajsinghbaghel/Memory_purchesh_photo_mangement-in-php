<?php
require ("../php/database.php");
  session_start();
  $auth = $_SESSION['email'];
  if(empty($auth)){
    header("Location:../index.php");
    exit;
  }
  $query ="SELECT * FROM ragistration WHERE email='$auth'";
  $res = $db->query($query);
  $res = $res->fetch_assoc();
  $fullname = $res['fullname'];
  ?>
 <!DOCTYPE html>
 <html lang="en" dir="ltr">
   <head>
     <meta charset="utf-8">
     <title></title>
     <link rel="stylesheet" href="css/gallery.css?time=<?php echo time ()?>">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

     <meta name="viewport" content="width=device-width, initial-scale=1">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
     <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>

     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
   </head>
   <body style="background-color:darkred; color:white;">
     <nav class="navbar navbar-expend-sm bg_two" >
       <div class="container-fluid">
         <a class="navbar-brand" id="UserName"><?php echo $fullname; ?></a>
         <ul class="navbar-nav ms-auto">
           <li class="nav-item">
             <a class="nav-link active" href="../php/logout.php" style="color:black">Logout</a>
           </li>
         </ul>
       </div>
     </nav>

     <div class="conainer-fluid p-5">
       <div class="row">
         <?php
          $table = $_SESSION['table'];
          $getData = "SELECT * FROM $table";
          $rowData = $db->query($getData);
          while($data=$rowData->fetch_assoc()){
            $location = $data['image_path'];
            $thumblocation = $data['thumb_path'];
            $imageName = $data['image_name'];
            // print_r($imageName);
            $path = pathinfo($location);
            // print_r($path);
            $filename = $path['filename'];
            $id = $data['id'];

            echo "<div class='col-md-3'>";
            echo "<div class='card 'id='card'>";
            echo "<div class='card-body d-flex justify-content-center align-items-center'>";
            echo "<img src='".$thumblocation."'location ='".$location."'style='width:100px;height:100px;'
            class='rounded-circle pic'/>";
            echo "</div>";
            echo "<div class='card-footer  d-flex justify-content-around align-items-center' id='footer'>";
            echo "<span>".$filename."</span>";
            echo "<i class='fa fa-edit edit_icon' id='".$id."' location='".$location."'></i>";
            echo "<i class='fa fa-save d-none save_icon' id='".$id."' location='".$location."'></i>";
            echo "<i class='fa fa-circle-o-notch fa-spin  d-none loader' location='".$location."'></i>";
            echo "<i class='fa fa-download download_icon' id='".$id."' imagename='".$imageName."' location='".$location."'></i>";
            echo "<i class='fa fa-trash delete_icon' email='".$auth."' id='".$id."' location='".$location."'></i>";
            echo "</div>";
            echo "</div>";
            echo "</div>";
          }
         ?>
       </div>
     </div>

     <!-- toast notification code  start-->
    <div class="toast mt-3 animate__animated animate__slideInRight"
     id="toastNotice" style="position:fixed;top:20px;right:30px;">
     <div class="toast-header" id="imgHeaderNotice">
     Notification
     </div>
     <div class="toast-body" id="toastMsg" style="color:black">

     </div>
   </div>
     <!-- toast notification code end -->

<!-- model coding start -->
  <div class="modal" id="bigPicModal">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content" style="position:relative;">
      <i class="fa fa-times-circle text-white" data-bs-dismiss="modal"
      style="position:absolute;top:-13px; right:0px;"></i>
      <div class="modal-body p-2" id="bigSizePic">

      </div>
    </div>
  </div>
</div>
<!-- model coding start -->


        <script src="js/gallery.js?time=<?php echo Time() ?>"></script>
   </body>
 </html>
