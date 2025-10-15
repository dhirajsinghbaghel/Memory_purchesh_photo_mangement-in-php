// signIn tab open start

$(document).ready(function () {
  $("#ac_signIN").click(function () {
    $("#ragisterBox").addClass("d-none");
    $("#loginBox").removeClass("d-none");
  });
});
// signIn tab open close


// // signUp tab open start
$(document).ready(function () {
  $("#ac_signUP").click(function () {
    $("#loginBox").addClass("d-none");
    $("#ragisterBox").removeClass("d-none");
  });
});
// signup tab open end

// Generate password coding start
$(document).ready(function(){
 $("#gen_btn").click(function(){
   $.ajax({
     type:"GET",
     url:"http://localhost/php/project/liveproject/php/generate_password.php",
     beforeSend:function(){
       $("#pass_loader").removeClass("d-none")
     },
     success:function(data){
       $("#pass_loader").addClass("d-none");
       $("#password_input").attr("type","text");
       $("#password_input").val(data);
       $("#pass_eye").css({opacty:1});
     }
   });
 });
});
// Generate coding end

// hide and show password start
$(document).ready(function(){
  $("#pass_eye").click(function(){
    // alert("test");
    var type = $("#password_input").attr("type");
    if(type=="password"){
      $("#password_input").attr("type","text");
      $("#pass_eye").css({opacity:1});
    }else {
      $("#password_input").attr("type","password");
      $("#pass_eye").css({opacity:0.5});
    }
  });
});

$(document).ready(function(){
  $("#loginpass_eye").click(function(){
    // alert("test");
    var type = $("#loginPassword").attr("type");
    if(type=="password"){
      $("#loginPassword").attr("type","text");
      $("#loginpass_eye").css({opacity:1});
    }else {
      $("#loginPassword").attr("type","password");
      $("#loginpass_eye").css({opacity:0.5});
    }
  });
});

// hide and show password end

// $checkUser coding start
$(document).ready(function(){
  $("#email_input").on("change",function(){
    // alert("test")
    var email = $(this).val();
    $.ajax({
      type:"GET",
      url:"http://localhost/php/project/liveproject/php/check_user.php?email="+email,
      beforeSend:function(){

      },
      success:function(data){
        if(data=="user exist"){
          $("#submit_btn").attr("disabled","disabled");
        }
        if(data=="new user"){
          $("#submit_btn").attr("disabled",false);
        }
      }
    });
  });
});
// $checkUser coding start

// signup coding start

$(document).ready(function () {
  $("#submit_form").submit(function(event){
    event.preventDefault();
  var fname = document.getElementById('fname');
  var email_input = document.getElementById('email_input');
  var password_input = document.getElementById('password_input');
if (!fname.value=="") {
  if (!email_input.value=="") {
    if (!password_input.value=="" && password_input.value.length>=6 ) {
      $.ajax({
        type:"POST",
        url:"http://localhost/php/project/liveproject/php/signup.php",
        data:{
          fullname:$("#fname").val(),
          email:$("#email_input").val(),
          password:$("#password_input").val()
        },
        beforeSend:function(){
          $("#submit_btn").html("Please wait");
          $("#submit_btn").attr("disabled",true);
        },
        success:function(res){
          console.log(res);
          $("#submit_btn").html("Register");
          $("#submit_btn").attr("disabled",false);
          if(res=="Please check your email to get activation code is"){
            $("#submit_form").addClass("d-none");
            $(".activation_form").removeClass("d-none");
            $(".notice").removeClass(" d-none");
            $(".notice").addClass("alert-success");
            $(".notice").html("<b>Please check your email to get activation code.</b>");
            setTimeout(function(){
              $(".notice").html("");
              $(".notice").removeClass(" alert-success");
              $(".notice").addClass("d-none");
            },5000);
          }else {
            $("#submit_form").removeClass("d-none");
            $(".activation_form").addClass("d-none");
            $(".notice").removeClass("d-none");
            $(".notice").addClass("alert-danger");
            $(".notice").html("<b>User Already Ragistered</b>");
            setTimeout(function(){
              $(".notice").removeClass("alert-danger");
              $(".notice").addClass("d-none");
              $(".notice").html("<b></b>");
            },5000);
          }
        }
      });

    }else {
      $(password_input).css({
        border:'2px solid yellow',
      });
      $(".notice").removeClass("d-none");
      $(".notice").addClass("alert-danger");
      $(".notice").html("<b>Enter Password Minimum 6 digit password </b>");
      setTimeout(function(){
        $(".notice").addClass("d-none");
          $(".notice").removeClass("alert-danger");
          $(".notice").html("<b></b>");
        $(password_input).css({
          border:'2px solid black'
        });
      },5000);
    }
  }else {
    $(email_input).css({
      border:'2px solid yellow',
    });
    $(".notice").removeClass("d-none");
    $(".notice").addClass("alert-danger");
    $(".notice").html("<b>Enter Email </b>");
    setTimeout(function(){
      $(".notice").addClass("d-none");
        $(".notice").removeClass("alert-danger");
        $(".notice").html("<b></b>");
      $(email_input).css({
        border:'2px solid black'
      });
    },5000);
  }
}else {
  $(fname).css({
    border:'2px solid yellow',
  });
  $(".notice").removeClass("d-none");
  $(".notice").addClass("alert-danger");
  $(".notice").html("<b>Enter Full Name </b>");
  setTimeout(function(){
    $(".notice").addClass("d-none");
      $(".notice").removeClass("alert-danger");
      $(".notice").html("<b></b>");
    $(fname).css({
      border:'2px solid black'
    });
  },5000);
}
  });
});


// signup coding end

// signup activation code start
$(document).ready(function(){
  $(".activation_form").submit(function(event){
    event.preventDefault();
    var activation_code = document.getElementById("activation_code");
    if (!activation_code.value=="") {
      $.ajax({
        type:"POST",
        url:"http://localhost/php/project/liveproject/php/activation.php",
        data:{
          activation_code:$("#activation_code").val(),
          email:$("#email_input").val(),
        },
        beforeSend:function(){
          $("#activation_code").html("Please wait");
          $("#activation_code").attr("disabled",true);
        },
        success:function(res){
          $("#activation_btn").html("Activate");
          $("#activation_code").attr("disabled",false);
          if(res=="Activation success"){
            $(".notice").removeClass("d-none");
            $(".notice").addClass("alert-success");
            $(".notice").html("<b>Account Activated Login now </b>");
            setTimeout(function(){
              window.location = location.href;
            },5000)
          }else {
            $(".notice").removeClass("d-none");
            $(".notice").addClass("alert-danger");
            $(".notice").html("<b>Activation Failed</b>");
            setTimeout(function(){
                $(".notice").removeClass("alert-danger");
                $(".notice").html("<b></b>");
              $(".notice").addClass("d-none");
              $(".notice").html("");
            },5000)
          }
        }
      })
    }else {
      $(activation_code).css({
        border:'2px solid yellow',
      });
      $(".notice").removeClass("d-none");
      $(".notice").addClass("alert-danger");
      $(".notice").html("<b>Enter Activation code</b>");
      setTimeout(function(){
        $(".notice").removeClass("alert-danger");
        $(".notice").addClass("d-none");
        $(activation_code).css({
          border:'2px solid black'
        });
      },5000);
    }
  });
});

//  signup activation code end

// login code start
$(document).ready(function(){
  $("#loginForm").submit(function(event){
    event.preventDefault();
    var loginInput = document.getElementById("loginInput");
    if (!loginInput.value=="") {
      var loginPassword = document.getElementById("loginPassword");
      if (!loginPassword.value=="") {
        $.ajax({
          type:"POST",
          url:"http://localhost/php/project/liveproject/php/login.php",

          beforeSend:function(){
            $(".loginBtn").html("PLease wait...");
            $(".loginBtn").attr("disabled",true);
          },
          data:{
            email:$("#loginInput").val(),
            password:$("#loginPassword").val()
          },
          success:function(res){
            $(".loginBtn").html("Login");
            $(".loginBtn").attr("disabled",false);

            if(res=="Wrong credentaials"){
              $(".loginNotice").removeClass("d-none");
              $(".loginNotice").addClass("alert-danger");
              $(".loginNotice").html("<b>Wrong Information</b>");
              setTimeout(function(){
                $(".notice").removeClass("alert-danger");
                $(".loginNotice").addClass("d-none");
                $(".loginNotice").html("");
              },5000);
            }

            if(res=="Panding"){
              $("#loginForm").fadeOut(500);
                $(".loginNotice").removeClass("d-none");
                $(".loginNotice").addClass("alert-success");
                $(".loginNotice").html("<b>Please check your email to get activation code.</b>");
                setTimeout(function(){
                  $(".loginNotice").removeClass("alert-success");
                  $(".loginNotice").addClass("d-none");
                  $(".loginNotice").html("<b></b>");
                },5000);
                // login activation code start
              $("#loginActivationFrom").removeClass("d-none");
              $("#loginActivationFrom").submit(function(event){
                event.preventDefault();
                var loginActivation = document.getElementById("loginActivation");
                if (!loginActivation.value=="") {
                  $.ajax({
                    type:"POST",
                    url:"http://localhost/php/project/liveproject/php/activation.php",
                    data:{
                      activation_code:$("#loginActivation").val(),
                      email:$("#loginInput").val()
                    },
                    beforeSend:function() {
                      $("#login_ActiveBtn").attr("disabled",true);
                      $("#login_ActiveBtn").html("Please Wait");
                    },
                    success:function(res){
                      $("#login_ActiveBtn").attr("disabled",false);
                      $("#login_ActiveBtn").html("Activation");
                      $(".loginNotice").html("");
                      if(res=="Activation success"){
                        $(".loginNotice").removeClass("d-none");
                        $(".loginNotice").addClass("alert-success");
                        $(".loginNotice").html("<b>Account Activated</b>");
                        setTimeout(function(){
                          $(".loginNotice").removeClass("alert-success");
                          $(".loginNotice").addClass("d-none");
                          window.location="pages/profile.php";
                        },2000);
                      }

                      if (res=="Activation wrong") {
                        $(".loginNotice").removeClass("d-none");
                        $(".loginNotice").addClass("alert-danger");
                        $(".loginNotice").html("<b>Enter Correct Activation Code.</b>");
                        setTimeout(function(){
                        $(".notice").removeClass("alert-danger");
                        $(".loginNotice").addClass("d-none");
                        $(".loginNotice").html("");
                      },3000);
                      }
                    }
                  });

                }else {
                  $(loginActivation).css({
                    border:'2px solid yellow'
                  });
                  $(".loginNotice").removeClass("d-none");
                  $(".loginNotice").addClass("alert-danger");
                  $(".loginNotice").html("<b>Enter activation code.</b>");
                  setTimeout(function(){
                    $(".loginNotice").removeClass("alert-success");
                    $(".loginNotice").addClass("d-none");
                    $(".loginNotice").html("<b></b>");
                    $(loginActivation).css({
                      border:'2px solid gray'
                    });
                  },5000);
                }
              });
            }
            if(res=="Login Success"){
              $(".loginNotice").removeClass("d-none");
              $(".loginNotice").addClass("alert-success");
              $(".loginNotice").html("<b>Login Success</b>");
              setTimeout(function(){
                $(".loginNotice").removeClass("alert-success");
                $(".loginNotice").addClass("d-none");
                $(".loginNotice").html("<b></b>");
                window.location="pages/profile.php"
              },2500)
            }
          }
        });

      }else {
        $(loginPassword).css({
          border:'2px solid yellow'
        });
        $(".loginNotice").removeClass("d-none");
        $(".loginNotice").addClass("alert-danger");
        $(".loginNotice").html("<b>Enter Password.</b>");
        setTimeout(function(){
          $(".loginNotice").removeClass("alert-danger");
          $(".loginNotice").addClass("d-none");
          $(".loginNotice").html("");
          $(loginPassword).css({
            border:'2px solid gray'
          });

        },5000);
      }
    }else {
      $(loginInput).css({
        border:'2px solid yellow'
      });
      $(".loginNotice").removeClass("d-none");
      $(".loginNotice").addClass("alert-danger");
      $(".loginNotice").html("<b>Enter Ragistered Email Id.</b>");
      setTimeout(function(){
        $(".loginNotice").removeClass("alert-danger");
        $(".loginNotice").addClass("d-none");
        $(".loginNotice").html("");
        $(loginInput).css({
          border:'2px solid gray'
        });

      },5000);
    }
  });
});
//login code end
//
