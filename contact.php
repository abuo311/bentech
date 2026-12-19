<?php require 'layout.php';$wa=preg_replace('/\D/','',setting('order_phone'));$mail=setting('email');layout_top('Contact'); ?>
<section class="bg-ink px-4 py-14 text-white"><div class="mx-auto max-w-6xl"><p class="eyebrow">Contact</p><h1 class="mt-2 font-head text-4xl font-extrabold sm:text-5xl">Let's talk about your project</h1></div></section>
<section class="mx-auto grid max-w-6xl gap-8 px-4 pt-12 lg:grid-cols-2">
<div class="space-y-4"><?php foreach(['email'=>'Email','order_phone'=>'Phone / WhatsApp','address'=>'Visit us'] as $k=>$l) if($v=setting($k)): ?>
<div class="box break-words"><p class="eyebrow"><?=$l?></p><p class="mt-1 text-lg font-semibold text-ink"><?=e($v)?></p></div><?php endforeach; ?></div>
<form id="cf" class="box space-y-3"><h2 class="font-head text-2xl font-extrabold text-ink">Send a message</h2>
<input class="field" id="n" placeholder="Your name" required><textarea class="field" id="m" rows="5" placeholder="Tell us about your project" required></textarea>
<?php if($wa): ?><button class="btn w-full" data-t="wa">Send on WhatsApp</button><?php endif; ?>
<?php if($mail): ?><button class="btn2 w-full !border-ink/20 !text-ink hover:!bg-ink/5" data-t="mail">Send by email</button><?php endif; ?></form></section>
<script>
document.getElementById('cf').onsubmit=e=>e.preventDefault();
document.querySelectorAll('#cf button').forEach(b=>b.onclick=()=>{const f=document.getElementById('cf');if(!f.reportValidity())return;
const t=encodeURIComponent(n.value+': '+m.value);
location.href=b.dataset.t==='wa'?'https://wa.me/<?=$wa?>?text='+t:'mailto:<?=e($mail)?>?subject=Project enquiry&body='+t});
</script>
<?php layout_bottom();
