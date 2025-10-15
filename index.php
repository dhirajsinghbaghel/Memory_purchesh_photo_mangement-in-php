<!DOCTYPE html>
<html lang="en" dir="ltr">
<title>Purchash Memory/Accounts</title>
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="css/index.css?time=<?php echo time ()?>">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
</head>
<body>
  <div class="container-fluid">
    <div class="row heigh_100vh">
      <div class="col-md-3 "></div>
      <div class="col-md-6 h-100 bg_two text-center" id="main_box">
          <img src="images/purchesh_memory_thumb.png" width="100px"  class="rounded-4 "alt="logo">
        <h3 class="color_three text-center" id="brandName">Purchash Memory</h3>
            <div class="shadow-lg d-none" id="loginBox">
              <h3 class="color_two">SignIN</h3>
              <form id="loginForm" class="" >
                <div class="form-group">
                  <label>Email Id</label>
                  <input type="text" class="form-control" id="loginInput"/>
                </div>
                <div class="form-group  mt-4" style="position:relative">
                  <label>Password</label>
                  <input type="password" class="form-control" id="loginPassword"/>
                  <i class="fa fa-eye" id="loginpass_eye"></i>
                </div>
                <div class=" text-center mt-4">
                  <button type="submit"class="btn btn-warning text-end rounded-2 w-50 text-center  loginBtn" >Login</button>
                </div>
                <div class="text-center mt-4">
                  <p>Create New Account <button type="button" class="btn border border-dark text-end rounded-2 w-25 text-center" id="ac_signUP">SignUp</button> </p>
                </div>
              </form>
              <form class="d-none" id="loginActivationFrom">
                <div class="mb-2">
                  <label>Activation Code </label>
                  <input type="text"class="form-control" id="loginActivation"/>
                </div>
                <div class="mt-2">
                  <button type="submit" class="btn btn-warning text-end rounded-0" id="login_ActiveBtn">Activation</button>
                </div>

              </form>
              <br/>
              <div class="loginNotice alert d-none bg-warning mt-2">

              </div>
            </div>

            <div class="shadow-lg" id="ragisterBox">
              <h3 class="color_two">SignUP</h3>
              <form id="submit_form">
                <div class="form-group">
                  <label>Fullname</label>
                  <input type="text" class="form-control" id="fname">
                </div>
                <div class="form-group ">
                  <label>Email</label>
                  <input type="email" class="form-control" id="email_input">
                </div>
                <div class="form-group  " id="pass_box">
                  <label>Paasword</label>
                  <input type="text" class="form-control" id="password_input">
                  <i class="fa fa-circle-o-notch fa-spin d-none" id="pass_loader"></i>
                  <i class="fa fa-eye" id="pass_eye"></i>
                </div>
                <div class="btn-group mt-2">
                  <button type="button" class="btn text-start rounded-0 color_four">Click To Generate Security</button>
                  <button type="button" class="btn btn-success text-end rounded-0"id="gen_btn">Generate</button>
                </div>
                <div class="text-center mt-4">
                  <button type="submit"
                  class="btn btn-warning text-end rounded-2 w-50 text-center" id="submit_btn">Register</button>
                </div>
                <div class="text-center mt-4">
                  <p>Already Have Account <button type="button" class="btn border border-dark text-end rounded-2 w-25 text-center" id="ac_signIN">SignIN</button> </p>
                </div>
              </form>
              <form class="d-none activation_form">
                <div class="form-group">
                  <label>Activation code</label>
                  <input type="text" class="form-control" id="activation_code">
                </div>
                <button type="submit" class="btn btn-warning text-white mt-2"id="activation_btn">Activation</button>
              </form>
              <div class="notice alert mt-2 d-none">
              </div>

            </div>

      </div>
      <div class="col-md-3"></div>
    </div>
  </div>

<script src="js/signup.js?time=<?php echo time ()?>"></script>
</body>
</html>
