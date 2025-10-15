<?php

$alldata = "89562314789520124589652314";
$otp = [];
$len = strlen($alldata)-1;
for($i=0;$i<6;$i++){
  $num = rand(0,$len);
  $otp[] = $alldata[$num];
}
$strotp = implode($otp);
echo $strotp;
?>
