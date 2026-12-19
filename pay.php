<?php require 'paystack.php';require 'layout.php';
function show($title,$text){layout_top($title);echo '<div class="box mx-auto mt-10 max-w-lg break-words"><h1 class="font-head text-2xl font-extrabold text-ink">'.e($title).'</h1><p class="my-3">'.e($text).'</p><a class="btn" href="index.php">Back to projects</a></div>';layout_bottom();exit;}
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(!hash_equals(csrf(),$_POST['csrf']??''))show('Page expired','Go back, refresh and try again.');
  $pl=q('SELECT pl.*,p.title FROM plans pl JOIN projects p ON p.id=pl.project_id WHERE pl.id=?',[(int)$_POST['plan']])->fetch();
  $email=filter_var($_POST['email']??'',FILTER_VALIDATE_EMAIL);
  $phone=substr(trim($_POST['phone']??''),0,20);
  if(!$pl||!$email||$pl['price']<=0)show('Check your details','Choose a plan and enter a valid email.');
  $ref='BT-'.bin2hex(random_bytes(8));$amount=(int)round($pl['price']*100);$cur=setting('currency','GHS');
  q('INSERT INTO orders(ref,item,amount,currency,email,phone) VALUES(?,?,?,?,?,?)',[$ref,"{$pl['title']} ({$pl['name']}, {$pl['period']})",$amount,$cur,$email,$phone]);
  $r=paystack('/transaction/initialize',['email'=>$email,'amount'=>$amount,'currency'=>$cur,'reference'=>$ref,
    'channels'=>['mobile_money','card'],'callback_url'=>SITE_URL.'/pay.php']);
  if(empty($r['status']))show('Payment could not start','Please try again shortly.');
  header('Location: '.$r['data']['authorization_url']);exit;
}
$o=confirm_order($_GET['reference']??'');
if($o&&$o['status']==='paid')show('Payment received',"Thank you for buying {$o['item']}. Keep this reference: {$o['ref']}");
show('Payment not confirmed','If money left your account, do not pay again. Contact us'.($o?" with reference {$o['ref']}.":'.'));
