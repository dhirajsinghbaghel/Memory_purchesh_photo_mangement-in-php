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
  $data = $res->fetch_assoc();
  $fullname = $data['fullname'];
  $plan = $data['plan'];
  $status =  "" ;
  $hideClass ="";

    if ($plan=='free'|| $plan=='startar') {
      $total = $data['memory_size'];
      $used = $data['used_memory'];
      $status =  $used." MB /".$total." MB" ;
      $per =($used*100)/$total;
      $freeSpace = round($total-$used,2);
      $hideClass ="d-block";

      if($per>=80){
        $color="bg-danger";
      }else {
        $color="bg-primary";
      }

    }
    if ($plan=="exclusive") {
      $color="";
      $freeSpace = "Unlimited";
      $status = "Used Memory : ".$data['used_memory']." MB";
      $hideClass ="d-none";
    }
  ?>
 <!DOCTYPE html>
 <html lang="en" dir="ltr">
   <head>
     <meta charset="utf-8">
     <title></title>
     <meta name="viewport" content="width=device-width, initial-scale=1">
     <link rel="stylesheet" href="css/profile.css?time=<?php echo Time(); ?>">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
     <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>

     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
   </head>
   <body>
     <nav class="navbar navbar-expend-sm bg_two" >
       <div class="container-fluid">
         <a class="navbar-brand text-dark" id="UserName"><?php echo $fullname; ?></a>
         <ul class="navbar-nav ms-auto">
           <li class="nav-item">
             <a class="nav-link active" href="../php/logout.php" style="color:black">Logout</a>
           </li>
         </ul>
       </div>
     </nav>
     <div class="container-fluid p-3" style="position:fixed; top:0px;left:0px;">
        <center>
         <span> <b id="uploadMessage"> </b> </span>
       </center>
       </div>
     </div>

     <?php
     if ($plan!='free') {
       $exp_date = $data['expiry_date'];
       $today_date = date("Y-m-d");
       $cal_Date = date_Create($exp_date);
       $cal_Date->sub(new DateInterval('P5D'));
       $before5day = $cal_Date->format('Y-m-d');

       if ($today_date>=$before5day) {
         $manualExpDate = date_Create($exp_date);
         $manualTodayDate = date_Create($today_date);
         $diff = date_diff($manualTodayDate,$manualExpDate);
         $days =$diff->format('%a');
         echo "<div class='alert alert-danger  postition-fixed fixed-top'> You have only ".$days." left to renew your plan</div>";
         if ($exp_date<=$today_date) {
           echo "<div class='alert alert-danger postition-fixed fixed-top'>Plan Expired Renew Now</div>";
           header("Location:shoping.php");
         }
       }
     }


      ?>
     <div class="conainer-fluid p-5">
       <div class="row">
         <div class="col-md-3 p-4">
           <div class=" shadow-lg p-4 text-center bg_two" id="boxBorder">
             <div class="d-flex justify-content-center align-item-center">
               <i class="fa fa-file mb-1 color_three" style="font-size:70px;" id="file"></i>
             </div>
             <h3 class="uploadStatus" id="uploadStatus"></h3>
             <p class="color_three">Free Space : <span id="freeSpace"> <?php echo $freeSpace; ?></span> MB</p>
             <div class="progress-bar " style="height:10px;background-color:grey">
               <div class="progress-bar progress-bar-animated bg-warning progress-bar-striped uploadProgress" style="height:10px;width:0%;">

               </div>
             </div>

           </div>

           <div class=" shadow-lg p-4 text-center mt-4 bg_two" id="boxBorder">
             <div class="d-flex justify-content-center align-items-center">
               <i class="fa fa-database mb-1 color_three" style="font-size:70px;"></i>
             </div>
             <h5 class="text-center ankarDesign mt-2 color_four">MEMORY STATUS</h5>
             <p >
               <p id="memoryStatus"><?php echo $status; ?></p>
             </p>
             <div class="progress-bar <?php echo $hideClass; ?>" style="height:10px;background-color:grey;">
               <div class="progress-bar progress-bar-animated progress-bar-striped progress_status <?php echo $color; ?>"style="height:10px;width:<?php echo $per ;?>%;">

               </div>
             </div>
           </div>
         </div>
         <div class="col-md-6">

         </div>
         <div class="col-md-3">
           <div class=" shadow-lg p-4 text-center mb-5 bg_two" id="boxBorder">
             <div class="d-flex justify-content-center align-item-center">
               <i class="fa fa-image mb-1 color_three" style="font-size:70px;" id="file"></i>
             </div>
             <h5 class="text-center"><a href="gallery.php" class="ankarDesign color_four">GALLERY</a></h5>
             <p id="imgCount">
               <?php
               $getMemory = "SELECT * FROM ragistration WHERE email='$auth'";
               $res = $db->query($getMemory);
               $data = $res->fetch_assoc();
               $id = $data['id'];
               $table ="user_".$id;
               $_SESSION['table']=$table;
               $countPhoto = "SELECT COUNT(id) AS result FROM $table";
               $res = $db->query($countPhoto);
               $photoData = $res->fetch_assoc();
               echo $photoData['result']." Photos";
                ?>
             </p>
           </div>

           <div class=" shadow-lg p-4 text-center mb-5 bg_two"id="boxBorder">
             <div class="d-flex justify-content-center align-item-center">
               <i class="fa fa-shopping-cart mb-1 color_three" style="font-size:70px;"></i>
             </div>
               <h6 class="text-center color_three">SHOP MEMORY</h6>
             <p>
               <h5><a href="shoping.php" class="ankarDesign color_four">Plan</a></h5>


             </p>
           </div>
         </div>
       </div>
     </div>

        <script src="js/profile.js?time=<?php echo Time() ?>"></script>
   </body>
 </html>
