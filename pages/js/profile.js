$(document).ready(function(){
  $("#file").click(function(){
    var input = document.createElement("INPUT");
    input.type="file";
    input.click();
    input.onchange = function(){
      var file = this.files[0];
      var form = new FormData();
      form.append('photo',file);
      $.ajax({
        type:"POST",
        url:"http://localhost/php/project/liveproject/php/upload.php",
        data:form,
        contentType:false,
        processData:false,
        xhr:function () {
          var request = new XMLHttpRequest();
          request.onprogress = function (e) {
            // console.log(e);
          var loaded =   e.loaded/1024/1024;
          var total = e.total/1024/1024;
          var per = (loaded*100)/total;
          $(".uploadProgress").css({
            width:per+"%"
          });
          }
          return request;
        },
        beforeSend:function(){
          $("#uploadStatus").html("wait....");
          $("#file").css({
            opacity:0.5,
            pointerEvents:'none'
          });
            $("#uploadMessage").html("Loading..");
        },
        success:function(res){
          console.log(res);
          $("#uploadMessage").html(res);
          $("#uploadStatus").html("");
          $("#file").css({
            opacity:1,
            pointerEvents:''
          });
          $(".uploadProgress").css({
            width:"0%"
          });
          if (res!="file exists upload other file or rename file") {
            var data =JSON.parse(res);
            var freeSpace = data[0];
            if (freeSpace!="Unlimited") {
              var totalstorage = data[1];
            var imgcount = data[2];
            var remSize = data[3];
            $("#freeSpace").html(freeSpace);
            $("#memoryStatus").html(remSize+" MB /"+totalstorage+" MB ");
            var per = (remSize*100)/totalstorage;
            $(".progress_status").css({
              width:per+"%"
            });
            $("#imgCount").html(imgcount+" Photos")
            $("#uploadMessage").html("Uploaded Success");
            setTimeout(function () {
              $("#uploadMessage").html("");
            },2000);
          };
            if (freeSpace=="Unlimited") {

            var imgcount = data[1];
            var usedSize = data[2];
            $("#freeSpace").html(freeSpace);
            $("#memoryStatus").html("Used Memory : "+usedSize+" MB ");
            $("#imgCount").html(imgcount+" Photos");
            $("#uploadMessage").html("Uploaded Success");
            setTimeout(function () {
              $("#uploadMessage").html("");
            },2000);
          }
          }


      },
      });
    }
  });
});
