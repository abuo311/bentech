<?php require_once 'config.php';
// Paste your Paystack secret key (sk_test_... to try, sk_live_... to sell). Never share it.
const PAYSTACK_SECRET='';
// Full address of this site, no trailing slash
const SITE_URL='http://localhost/bentech';

function paystack($path,$body=null){
  $c=curl_init('https://api.paystack.co'.$path);
  curl_setopt_array($c,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>30,
    CURLOPT_HTTPHEADER=>['Authorization: Bearer '.PAYSTACK_SECRET,'Content-Type: application/json']]);
  if($body)curl_setopt($c,CURLOPT_POSTFIELDS,json_encode($body));
  return json_decode((string)curl_exec($c),true);
}
// Asks Paystack directly; marks paid only if status, amount and currency all match
function confirm_order($ref){
  $o=q('SELECT * FROM orders WHERE ref=?',[$ref])->fetch();
  if(!$o)return null;
  if($o['status']!=='paid'){
    $d=paystack('/transaction/verify/'.rawurlencode($ref))['data']??[];
    if(($d['status']??'')==='success'&&(int)$d['amount']===(int)$o['amount']&&$d['currency']===$o['currency']){
      q("UPDATE orders SET status='paid',paid_at=NOW() WHERE ref=?",[$ref]);$o['status']='paid';
    }
  }
  return $o;
}
