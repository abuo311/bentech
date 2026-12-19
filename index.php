<?php require 'layout.php';
$rows=q(projects_sql('LIMIT 3'))->fetchAll();$n=q('SELECT COUNT(*) FROM projects')->fetchColumn();
layout_top('Home'); ?>
<section class="relative overflow-hidden bg-ink text-white">
<div class="absolute -left-20 -top-20 h-80 w-80 rounded-full bg-flame/40 blur-3xl"></div><div class="absolute -bottom-24 right-0 h-96 w-96 rounded-full bg-ember/30 blur-3xl"></div>
<div class="relative mx-auto grid max-w-6xl items-center gap-10 px-4 py-16 lg:grid-cols-2 lg:py-24">
<div><p class="eyebrow">Software development studio</p>
<h1 class="mt-3 font-head text-4xl font-extrabold leading-tight sm:text-6xl"><?=e(setting('headline','Software that'))?> <span class="grad">grows your business.</span></h1>
<p class="mt-5 max-w-xl text-lg text-white/75"><?=e(setting('intro','We design and build web and mobile systems. Watch a demo, choose a payment plan and get started.'))?></p>
<div class="mt-8 flex flex-wrap gap-3"><a href="projects.php" class="btn">See our projects</a><a href="contact.php" class="btn2">Talk to us</a></div>
<div class="mt-10 flex gap-8"><div><p class="font-head text-3xl font-extrabold"><?=$n?></p><p class="text-sm text-white/60">Systems to explore</p></div><div><p class="font-head text-3xl font-extrabold">Demo</p><p class="text-sm text-white/60">Watch before you buy</p></div><div><p class="font-head text-3xl font-extrabold">MoMo</p><p class="text-sm text-white/60">and card payments</p></div></div></div>
<div class="mx-auto w-full max-w-md rotate-2 rounded-3xl bg-white p-6 shadow-2xl ring-8 ring-white/10"><?=logo_html('w-full mx-auto')?></div></div></section>

<section class="mx-auto max-w-6xl px-4 pt-20"><p class="eyebrow">What we do</p><h2 class="h2 mt-2">Built around how you work</h2>
<div class="mt-8 grid gap-5 md:grid-cols-3">
<?php foreach([['Web systems','Dashboards, portals and management systems that run in any browser.'],['Mobile-ready apps','Installable apps that work on phones and desktops, with no app store needed.'],['Support and care','Training, updates and friendly support after your system goes live.']] as $i=>$s): ?>
<div class="box transition hover:-translate-y-1 hover:shadow-xl"><span class="grid h-11 w-11 place-items-center rounded-xl bg-gradient-to-br from-flame to-ember font-head font-extrabold text-white">0<?=$i+1?></span>
<h3 class="mt-4 font-head text-xl font-semibold text-ink"><?=$s[0]?></h3><p class="mt-2"><?=$s[1]?></p></div><?php endforeach; ?></div></section>

<section class="mx-auto max-w-6xl px-4 pt-20"><div class="flex flex-wrap items-end justify-between gap-3"><div><p class="eyebrow">Our work</p><h2 class="h2 mt-2">Latest projects</h2></div><a href="projects.php" class="font-semibold text-ember">View all →</a></div>
<div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3"><?php foreach($rows as $r)card($r); if(!$rows)echo '<p>Projects will appear here soon.</p>'; ?></div></section>

<section class="mx-auto max-w-6xl px-4 pt-20"><p class="eyebrow">How it works</p><h2 class="h2 mt-2">From idea to launch in four steps</h2>
<ol class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4"><?php foreach(['Explore a demo','Pick a payment plan','We set it up','Launch and support'] as $i=>$s): ?>
<li class="box"><p class="grad font-head text-5xl font-extrabold"><?=$i+1?></p><p class="mt-2 font-semibold text-ink"><?=$s?></p></li><?php endforeach; ?></ol></section>

<section class="mx-auto mt-20 max-w-6xl px-4"><div class="rounded-3xl bg-gradient-to-r from-flame to-ember p-8 text-center text-white sm:p-12">
<h2 class="font-head text-3xl font-extrabold sm:text-4xl">Ready to start your project?</h2><p class="mx-auto mt-3 max-w-xl text-white/90">Tell us what you need and we will reply with the best way forward.</p>
<a href="contact.php" class="mt-6 inline-block rounded-full bg-white px-7 py-3 font-semibold text-flame shadow-lg transition hover:-translate-y-0.5">Contact us</a></div></section>
<?php layout_bottom();
