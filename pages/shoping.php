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
  $plan = $res['plan'];
  $exp_date= "";
  $today_date="";
  if ($plan!='free') {
    $exp_date = $res['expiry_date'];
    $today_date = date("Y-m-d");
    }
  $starter = '<div class="col-md-6 p-5 ">
    <ul class="list-group" >
      <li class="list-group-item bg-success text-white text-center"> <h2>Startar Plan </h2> </li>
      <li class="list-group-item ">1 GB Memory </li>
      <li class="list-group-item" style="color:#ddd;"> Data Security</li>
      <li class="list-group-item" style="color:#ddd;"> 24*7 Hour Support</li>
      <li class="list-group-item" style="color:#ddd;"> Chat Support</li>
     <li class="list-group-item bg-success text-white text-center purchase" amount="99" plan="startar"> <h2> <i class="fa fa-rupee"></i> 99/ Month </h2> </li>
    </ul>
  </div>';
  $exclusive = '<div class="col-md-6 p-5 ">
    <ul class="list-group" >
      <li class="list-group-item bg-warning text-white text-center "> <h2>Exclusive Plans </h2> </li>
      <li class="list-group-item "> Unlimeted Memory</li>
      <li class="list-group-item" > Data Security</li>
      <li class="list-group-item" > 24*7 Hour Support</li>
      <li class="list-group-item"> Chat Support</li>
     <li class="list-group-item bg-warning text-white text-center purchase" amount="599" plan="exclusive"> <h2> <i class="fa fa-rupee"></i> 599/ Month </h2> </li>
    </ul>
  </div>';
  $exclusiveMsg = '<div class="col-12 "><button class="btn btn-light rounded-0 w-100">
  <h3>Curently your using our most expensive plan </h3>
  </button></div>';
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
     <style media="screen">
       .purchase:hover{
         cursor: pointer;
         color: yellow !important;
       }
     </style>
   </head>
   <body style="background-color:darkred; color:white;">
     <nav class="navbar navbar-expend-sm bg_two" >
       <div class="container-fluid">
         <a class="navbar-brand" style="text-transform:capitalize; color:black"><?php echo $fullname; ?></a>
         <ul class="navbar-nav ms-auto">
           <li class="nav-item">
             <a class="nav-link active" href="../php/logout.php" style="color:black">Logout</a>
           </li>
         </ul>
       </div>
     </nav>
     <div class="container-fluid p-2">
       <div class="row">
        <?php
        if ($exp_date<=$today_date) {
            echo $starter;
            echo $exclusive;
        }else {
          if ($plan=='startar') {
            echo $exclusive;
          }
          if ($plan=='exclusive') {
          echo $exclusiveMsg;
          };
          if ($plan=='free') {
            echo $starter;
            echo $exclusive;
          };
        }





        ?>


       </div>
     </div>

        <script src="js/shoping.js?time=<?php echo Time() ?>"></script>
   </body>
 </html>
