$(document).ready(function(){
  $(".edit_icon").each(function(){
    $(this).click(function(){
      // alert("test")
      var location = $(this).attr("location");
      var id = $(this).attr("id");
      var footer = this.parentElement;
      var loader = footer.getElementsByClassName("loader")[0];
      var span = footer.getElementsByTagName("span")[0];
      var editBtn = this;
      var oldtmpName = span.innerHTML+"."+location.split('.')[3];
      span.contentEditable=true;
      span.focus();
      var save_icon = footer.getElementsByClassName("save_icon")[0];
      var loader = footer.getElementsByClassName("loader")[0];
      $(save_icon).removeClass("d-none");
      $(this).addClass("d-none");
      $(save_icon).click(function(){
        $.ajax({
          type:"POST",
          url:"http://localhost/php/project/liveproject/php/rename.php",
          data:{
            old_name:location,
            new_name:span.innerHTML,
            id:id
          },
          success :function (res) {
            var newLoc = location.replace(oldtmpName,span.innerHTML+"."+location.split('.')[3]);
            $(editBtn).attr("location",newLoc);
            $("#toastNotice").toast("show");
            $("#toastMsg").html("<h2>"+res+"</h2>");
            $(loader).addClass("d-none");
            $(save_icon).addClass("d-none");
            $(editBtn).removeClass("d-none");
            if(res=="success"){
              $("#imgHeaderNotice").removeClass("bg-danger");
              $("#imgHeaderNotice").addClass("bg-success text-white");
              span.contentEditable=false;
            }else {
              $("#imgHeaderNotice").removeClass("bg-danger");
              $("#imgHeaderNotice").addClass("bg-danger text-white");
            }
          }
        })
      })
    })
  })
});

// download coding start
$(document).ready(function(){
  $(".download_icon").click(function(){
    var location = $(this).attr("location");
    var name = $(this).attr("imagename");
    // console.log(name);
    var aTag = document.createElement("A");
    aTag.href = location;
    aTag.download = name;
    aTag.click();
  })
})
// download coding end

// delete coding start
$(document).ready(function(){
  $(".delete_icon").click(function(){
    var card = this.parentElement.parentElement;
    console.log(card);
    var footer = this.parentElement;
    var loader = footer.getElementsByClassName("loader")[0];
    var id = $(this).attr("id");
    var email = $(this).attr("email");
    var check = window.confirm("Do you want a Delete ?");
    if(check){
      $.ajax({
        type:"POST",
        url:"http://localhost/php/project/liveproject/php/delete_file.php",
        data:{
          id:id,
          email:email
        },
        beforeSend:function(){
          $(loader).removeClass("d-none");
        },
        success:function(res){
          $(loader).addClass("d-none");
          $("#toastNotice").toast('show');
          if(res=="success"){
            $("#imgHeaderNotice").removeClass("bg-danger");
            $("#imgHeaderNotice").addClass("bg-success text-white");
            $("#toastMsg").html("<h2>"+res+"</h2>");
            $(card).remove();
          }else {
            $("#imgHeaderNotice").addClass("bg-success");
            $("#imgHeaderNotice").removeClass("bg-danger text-white");
            $("#toastMsg").html("<h2>"+res+"</h2>");
          }
        }
      })
    }
  });
});
// delete coding start

// pic zoomIn code start
$(document).ready(function(){
  $(".pic").click(function(){

    var link = $(this).attr("location");
    var img = document.createElement("IMG");
    // alert(img);
    img.src=link;
// alert(x);
    img.style.width="100%";
    $("#bigPicModal").modal("show");
    $("#bigSizePic").html(img);
  });
  var span =$("span");
    for (var i = 0; i < span.length; i++) {
      spantag = span[i];
      if (spantag.innerHTML.length<15) {

      }else {
          spantag.innerHTML="Image";
      }
    }
});



// pic zoomIn code end
