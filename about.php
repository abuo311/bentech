<?php require 'layout.php';layout_top('About'); ?>
<section class="bg-ink px-4 py-14 text-white"><div class="mx-auto max-w-6xl"><p class="eyebrow">About us</p><h1 class="mt-2 font-head text-4xl font-extrabold sm:text-5xl">We build software that <span class="grad">works for people.</span></h1></div></section>
<section class="mx-auto grid max-w-6xl gap-10 px-4 pt-12 lg:grid-cols-2">
<div><h2 class="h2">Who we are</h2><p class="mt-4 whitespace-pre-line text-lg"><?=e(setting('about_text',"Bentech Software Development builds practical software for businesses and organisations.\n\nWe turn everyday problems into simple, reliable systems, and we stay close after launch to keep them running well."))?></p></div>
<div class="grid gap-4 sm:grid-cols-2"><?php foreach([['Mission','Make good software easy to find, try and afford.'],['Vision','Businesses of every size running on tools that fit them.']] as $m): ?>
<div class="box border-t-4 border-ember"><h3 class="font-head text-xl font-semibold text-ink"><?=$m[0]?></h3><p class="mt-2"><?=$m[1]?></p></div><?php endforeach; ?></div></section>
<section class="mx-auto max-w-6xl px-4 pt-16"><h2 class="h2">What we value</h2><div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
<?php foreach([['Clarity','Plain talk and clear pricing.'],['Quality','Tested, secure and dependable systems.'],['Speed','Working software delivered quickly.'],['Support','We stay with you after launch.']] as $v): ?>
<div class="box"><h3 class="font-semibold text-ink"><span class="grad">●</span> <?=$v[0]?></h3><p class="mt-1"><?=$v[1]?></p></div><?php endforeach; ?></div>
<a href="contact.php" class="btn mt-10">Work with us</a></section>
<?php layout_bottom();
