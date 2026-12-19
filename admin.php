<?php require 'layout.php';
$msg=$_SESSION['msg']??'';unset($_SESSION['msg']);
function go($to,$m){$_SESSION['msg']=$m;header("Location: $to");exit;}
function upload($f,$pid){
  $ok=['image/jpeg'=>['jpg','image'],'image/png'=>['png','image'],'image/webp'=>['webp','image'],'video/mp4'=>['mp4','video'],'video/webm'=>['webm','video']];
  foreach((array)($f['tmp_name']??[]) as $i=>$tmp){
    if($f['error'][$i]===4)continue;
    $t=$f['error'][$i]===0?mime_content_type($tmp):'';
    if(!isset($ok[$t])||$f['size'][$i]>8*1024*1024)return false;
    [$ext,$type]=$ok[$t];$n=bin2hex(random_bytes(12)).".$ext";
    if(!move_uploaded_file($tmp,__DIR__."/uploads/$n"))return false;
    q('INSERT INTO media(project_id,type,file) VALUES(?,?,?)',[$pid,$type,$n]);
  }
  return true;
}
function drop($where,$v){foreach(q("SELECT * FROM media WHERE $where=?",[$v]) as $m){@unlink(__DIR__.'/uploads/'.$m['file']);q('DELETE FROM media WHERE id=?',[$m['id']]);}}

if($_SERVER['REQUEST_METHOD']==='POST'){
  if(!hash_equals(csrf(),$_POST['csrf']??''))go('admin.php','Session expired or upload too large. Try again.');
  $a=$_POST['action'];$id=(int)($_POST['id']??0);
  if($a==='login'){
    $u=q('SELECT * FROM admins WHERE username=?',[$_POST['username']])->fetch();
    if($u&&password_verify($_POST['password'],$u['password'])){session_regenerate_id(true);$_SESSION['admin']=$u['id'];go('admin.php','Signed in.');}
    sleep(2);go('admin.php','Wrong username or password.');
  }
  if(empty($_SESSION['admin']))go('admin.php','Sign in first.');
  if($a==='logout'){session_destroy();header('Location: admin.php');exit;}
  if($a==='save'){
    $v=[trim($_POST['title']),trim($_POST['summary']),trim($_POST['content'])];
    if($id)q('UPDATE projects SET title=?,summary=?,content=? WHERE id=?',[...$v,$id]);
    else{q('INSERT INTO projects(title,summary,content) VALUES(?,?,?)',$v);$id=$db->lastInsertId();}
    $ok=upload($_FILES['files']??[],$id);
    go("admin.php?edit=$id",$ok?'Project saved.':'Saved, but a file was rejected. Use JPG, PNG, WEBP, MP4 or WEBM up to 8 MB.');
  }
  if($a==='delete'){drop('project_id',$id);q('DELETE FROM projects WHERE id=?',[$id]);go('admin.php','Project deleted.');}
  $back='admin.php?edit='.(int)($_POST['project_id']??0);
  if($a==='delmedia'){drop('id',$id);go($back,'File deleted.');}
  if($a==='plan'){
    $v=[(int)$_POST['project_id'],$_POST['name'],(float)$_POST['price'],$_POST['period'],$_POST['features']];
    if($id)q('UPDATE plans SET project_id=?,name=?,price=?,period=?,features=? WHERE id=?',[...$v,$id]);
    else q('INSERT INTO plans(project_id,name,price,period,features) VALUES(?,?,?,?,?)',$v);
    go($back,'Plan saved.');
  }
  if($a==='delplan'){q('DELETE FROM plans WHERE id=?',[$id]);go($back,'Plan deleted.');}
  if($a==='logo'){
    $f=$_FILES['logo']??[];$t=($f['error']??4)===0?mime_content_type($f['tmp_name']):'';
    $ext=['image/png'=>'png','image/jpeg'=>'jpg','image/webp'=>'webp'][$t]??null;
    if(!$ext&&strtolower(pathinfo($f['name']??'',PATHINFO_EXTENSION))==='svg'&&in_array($t,['image/svg+xml','text/xml','text/plain','application/xml'])){
      $x=(string)file_get_contents($f['tmp_name']);
      if(preg_match('/<\s*svg/i',$x)&&!preg_match('/<\s*(script|foreignObject|iframe|embed|object)|\son\w+\s*=|javascript:|<!ENTITY/i',$x))$ext='svg';}
    if(!$ext||$f['size']>2*1024*1024)go('admin.php','Use an SVG, PNG, JPG or WEBP logo under 2 MB.');
    $n='logo-'.bin2hex(random_bytes(6)).".$ext";move_uploaded_file($f['tmp_name'],__DIR__."/uploads/$n");
    if($o=setting('logo'))@unlink(__DIR__."/uploads/$o");
    q('REPLACE INTO settings(k,v) VALUES(?,?)',['logo',$n]);go('admin.php','Logo updated.');
  }
  if($a==='logoreset'){if($o=setting('logo'))@unlink(__DIR__."/uploads/$o");q("DELETE FROM settings WHERE k='logo'");go('admin.php','Original logo restored.');}
  if($a==='settings'){
    foreach($_POST['s'] as $k=>$v){
      $v=trim($v);if(str_starts_with($k,'color_')&&!preg_match('/^#[0-9a-f]{6}$/i',$v))continue;if($k==='logo_h'&&!(ctype_digit($v)&&$v>=24&&$v<=140))continue;if($k==='custom_css')$v=str_replace('<','',$v);if($k==='font_head'&&!in_array($v,FONTS))continue;if($k==='btn_shape'&&!isset(SHAPES[$v]))continue;if(in_array($k,LINKS)&&$v!==''&&!preg_match('#^https?://#i',$v))$v="https://$v";
      q('REPLACE INTO settings(k,v) VALUES(?,?)',[$k,$v]);
    }
    go('admin.php','Settings saved.');
  }
}
function act($a,$label,$id,$pid=0){return '<form method="post" onsubmit="return confirm(\'Are you sure?\')">'.token()."<input type=hidden name=action value=$a><input type=hidden name=id value=$id><input type=hidden name=project_id value=$pid><button class='text-red-700 underline'>$label</button></form>";}
layout_top('Admin'); echo '<div class="mx-auto max-w-4xl space-y-6 p-4">';
if($msg)echo '<p class="box border-l-4 border-ember">'.e($msg).'</p>';
if(empty($_SESSION['admin'])): ?>
<form method="post" class="box mx-auto max-w-sm space-y-3"><?=token()?><input type="hidden" name="action" value="login">
<input class="field" name="username" placeholder="Username" required><input class="field" type="password" name="password" placeholder="Password" required><button class="btn">Sign in</button></form>
<?php else:
$id=(int)($_GET['edit']??0);$p=$id?q('SELECT * FROM projects WHERE id=?',[$id])->fetch():null; ?>
<div class="flex justify-between"><a class="underline" href="admin.php">New project and settings</a>
<form method="post"><?=token()?><button name="action" value="logout" class="underline">Sign out</button></form></div>
<form method="post" enctype="multipart/form-data" class="box space-y-3"><?=token()?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?=$p['id']??0?>">
<h2 class="font-head text-xl"><?=$p?'Edit project':'Add project'?></h2>
<input class="field" name="title" placeholder="Title" required value="<?=e($p['title']??'')?>">
<input class="field" name="summary" placeholder="Short summary" maxlength="255" value="<?=e($p['summary']??'')?>">
<textarea class="field" name="content" rows="6" placeholder="Full description"><?=e($p['content']??'')?></textarea>
<label class="block">Pictures and demo video (8 MB max each)<input class="field" type="file" name="files[]" multiple accept="image/jpeg,image/png,image/webp,video/mp4,video/webm"></label>
<button class="btn">Save project</button></form>
<?php if($p): ?>
<div class="box flex flex-wrap gap-4"><?php foreach(q('SELECT * FROM media WHERE project_id=?',[$id]) as $m): ?>
<div><?php if($m['type']==='image'): ?><img class="h-24 rounded" src="uploads/<?=e($m['file'])?>" alt=""><?php else: ?><video class="h-24" src="uploads/<?=e($m['file'])?>" controls></video><?php endif; echo act('delmedia','Delete',$m['id'],$id); ?></div>
<?php endforeach; ?></div>
<h2 class="font-head text-xl">Payment plans</h2>
<?php $plans=q('SELECT * FROM plans WHERE project_id=?',[$id])->fetchAll();$plans[]=[];
foreach($plans as $pl): ?><div class="box"><form method="post" class="grid gap-2 sm:grid-cols-3"><?=token()?><input type="hidden" name="action" value="plan"><input type="hidden" name="project_id" value="<?=$id?>"><input type="hidden" name="id" value="<?=$pl['id']??0?>">
<input class="field" name="name" placeholder="Plan name" required value="<?=e($pl['name']??'')?>">
<input class="field" name="price" type="number" step="0.01" min="0" placeholder="Price" required value="<?=e($pl['price']??'')?>">
<select class="field" name="period"><?php foreach(['One-time','Monthly','Yearly','Installment'] as $o)echo '<option'.(($pl['period']??'')===$o?' selected':'').">$o</option>"; ?></select>
<textarea class="field sm:col-span-3" name="features" placeholder="Features, one per line"><?=e($pl['features']??'')?></textarea>
<button class="btn"><?=$pl?'Update plan':'Add plan'?></button></form><?php if($pl)echo act('delplan','Delete plan',$pl['id'],$id); ?></div>
<?php endforeach; echo act('delete','Delete this project',$id);
else: ?>
<div class="box"><h2 class="font-head text-xl">Projects</h2><?php foreach(q('SELECT id,title FROM projects ORDER BY id DESC') as $r)echo "<a class='block py-1 underline' href='admin.php?edit={$r['id']}'>".e($r['title']).'</a>'; ?></div>
<div class="box overflow-x-auto"><h2 class="font-head text-xl">Latest orders</h2><table class="w-full whitespace-nowrap text-left text-sm"><tr><th class="p-2">Date</th><th>Item</th><th class="px-2">Amount</th><th>Buyer</th><th class="px-2">Status</th><th>Reference</th></tr>
<?php foreach(q('SELECT * FROM orders ORDER BY id DESC LIMIT 100') as $o): ?><tr class="border-t"><td class="p-2"><?=e($o['created_at'])?></td><td><?=e($o['item'])?></td><td class="px-2"><?=e($o['currency']).' '.number_format($o['amount']/100,2)?></td><td><?=e($o['email'].' '.$o['phone'])?></td><td class="px-2 font-semibold"><?=e($o['status'])?></td><td><?=e($o['ref'])?></td></tr><?php endforeach; ?></table></div>
<div class="box"><h2 class="font-head text-xl">Logo</h2><div class="my-3 rounded-xl bg-slate-100 p-3"><?=logo_html('',64)?></div>
<form method="post" enctype="multipart/form-data" class="flex flex-wrap items-center gap-3"><?=token()?><input type="hidden" name="action" value="logo"><input class="field !w-auto" type="file" name="logo" accept=".svg,image/svg+xml,image/png,image/jpeg,image/webp" required><button class="btn">Upload logo</button></form>
<form method="post" class="mt-2"><?=token()?><input type="hidden" name="action" value="logoreset"><button class="text-sm underline">Use the original logo file</button></form></div>
<form method="post" class="box grid gap-3 sm:grid-cols-2"><?=token()?><input type="hidden" name="action" value="settings"><h2 class="font-head text-xl sm:col-span-2">Appearance</h2>
<?php foreach(COLORS as $k=>$c): ?><label><?=$c[1]?> colour<input class="field h-12 cursor-pointer !p-1" type="color" name="s[<?=$k?>]" value="<?=col($k)?>" data-d="<?=$c[0]?>"></label><?php endforeach; ?>
<label>Heading font<select class="field" name="s[font_head]"><?php foreach(FONTS as $f)echo '<option'.(head_font()===$f?' selected':'').">$f</option>"; ?></select></label>
<label>Button style<select class="field" name="s[btn_shape]"><?php foreach(SHAPES as $n=>$r)echo '<option'.(setting('btn_shape','Pill')===$n?' selected':'').">$n</option>"; ?></select></label>
<label>Header logo height (24 to 140 px)<input class="field" type="number" min="24" max="140" name="s[logo_h]" value="<?=e(setting('logo_h',56))?>"></label>
<label class="sm:col-span-2">Custom CSS (advanced)<textarea class="field font-mono text-sm" rows="5" name="s[custom_css]" placeholder=".btn { letter-spacing: .05em; }"><?=e(setting('custom_css'))?></textarea></label>
<div class="flex flex-wrap gap-3 sm:col-span-2"><button class="btn">Save appearance</button><button type="button" class="rounded-full border px-5 py-2.5" onclick="document.querySelectorAll('[data-d]').forEach(i=>i.value=i.dataset.d)">Reset to logo colours</button></div></form>
<form method="post" class="box grid gap-3 sm:grid-cols-2"><?=token()?><input type="hidden" name="action" value="settings"><h2 class="font-head text-xl sm:col-span-2">Site settings</h2>
<?php foreach(array_merge(['site_name','headline','intro','tagline','about_text','footer_text','currency','order_phone','email','address'],LINKS) as $k): ?>
<label class="capitalize"><?=str_replace('_',' ',$k)?><input class="field" name="s[<?=$k?>]" value="<?=e(setting($k))?>"></label><?php endforeach; ?>
<p class="text-sm sm:col-span-2">Leave a social link blank to hide it. Order phone is your WhatsApp number with country code, e.g. 233XXXXXXXXX.</p>
<button class="btn">Save settings</button></form>
<?php endif; endif; echo '</div>'; layout_bottom();
