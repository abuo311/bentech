<?php require 'paystack.php';require 'layout.php';
$id=(int)($_GET['id']??0);
$p=q('SELECT * FROM projects WHERE id=?',[$id])->fetch();
if(!$p){http_response_code(404);exit('Project not found. <a href="index.php">Back</a>');}
$media=q('SELECT * FROM media WHERE project_id=? ORDER BY type DESC,id',[$id])->fetchAll();
$plans=q('SELECT * FROM plans WHERE project_id=? ORDER BY price',[$id])->fetchAll();
$wa=preg_replace('/\D/','',setting('order_phone'));
layout_top($p['title']); ?>
<article class="mx-auto max-w-4xl px-4 pt-8"><a href="projects.php" class="font-semibold text-ember">← All projects</a>
<h1 class="mt-3 font-head text-3xl font-extrabold text-ink sm:text-5xl"><?=e($p['title'])?></h1>
<p class="mt-4 whitespace-pre-line break-words"><?=e($p['content'])?></p>
<div class="mt-6 grid gap-4 sm:grid-cols-2">
<?php foreach($media as $m): if($m['type']==='video'): ?>
<video controls preload="metadata" playsinline class="w-full rounded-xl bg-black sm:col-span-2" src="uploads/<?=e($m['file'])?>"></video>
<?php else: ?><img loading="lazy" class="w-full rounded-xl" alt="<?=e($p['title'])?> screenshot" src="uploads/<?=e($m['file'])?>">
<?php endif; endforeach; ?></div>
<?php if($plans): ?><h2 class="mb-4 mt-10 font-head text-2xl font-semibold">Payment plans</h2>
<div class="grid gap-4 sm:grid-cols-3"><?php foreach($plans as $pl): ?>
<div class="box flex flex-col border-t-4 border-ember"><h3 class="font-semibold"><?=e($pl['name'])?></h3>
<p class="font-head text-2xl font-extrabold text-ink"><?=e(setting('currency','GHS'))?> <?=number_format($pl['price'],2)?></p><p class="text-sm"><?=e($pl['period'])?></p>
<p class="my-3 flex-1 whitespace-pre-line text-sm"><?=e($pl['features'])?></p>
<?php if(PAYSTACK_SECRET&&$pl['price']>0): ?><form method="post" action="pay.php" class="mb-2 space-y-2"><?=token()?><input type="hidden" name="plan" value="<?=$pl['id']?>">
<input class="field" type="email" name="email" placeholder="Email" required><input class="field" type="tel" name="phone" placeholder="Phone number">
<button class="btn w-full">Pay with MoMo or card</button></form><?php endif; ?>
<?php if($wa): ?><a class="btn text-center" href="https://wa.me/<?=$wa?>?text=<?=rawurlencode("I want the {$pl['name']} plan for {$p['title']}")?>">Order on WhatsApp</a><?php endif; ?></div>
<?php endforeach; ?></div><?php endif; ?></article>
<?php layout_bottom();
