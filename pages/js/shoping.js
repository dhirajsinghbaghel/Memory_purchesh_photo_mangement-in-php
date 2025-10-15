$(document).ready(function () {
  $(".purchase").each(function(){
    $(".purchase").click(function () {
      var plan = $(this).attr('plan');
      var amount = $(this).attr('amount');
      window.location="purchesh.php?plan="+plan+"&amt="+amount;
    });
  });
});
