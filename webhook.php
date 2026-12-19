<?php require 'paystack.php';
$raw=file_get_contents('php://input');
if(!PAYSTACK_SECRET||!hash_equals(hash_hmac('sha512',$raw,PAYSTACK_SECRET),$_SERVER['HTTP_X_PAYSTACK_SIGNATURE']??'')){http_response_code(401);exit;}
$ev=json_decode($raw,true);
if(($ev['event']??'')==='charge.success'){
  $o=confirm_order($ev['data']['reference']??'');
  if($o&&$o['status']!=='paid')http_response_code(500); // Paystack will retry
}
