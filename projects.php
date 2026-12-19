<?php require 'layout.php';$rows=q(projects_sql())->fetchAll();layout_top('Projects'); ?>
<section class="bg-ink px-4 py-14 text-white"><div class="mx-auto max-w-6xl"><p class="eyebrow">Portfolio</p><h1 class="mt-2 font-head text-4xl font-extrabold sm:text-5xl">Our projects</h1><p class="mt-3 max-w-xl text-white/70">Open any project to see screenshots, a video demo and payment plans.</p></div></section>
<section class="mx-auto grid max-w-6xl gap-6 px-4 pt-10 sm:grid-cols-2 lg:grid-cols-3"><?php foreach($rows as $r)card($r); if(!$rows)echo '<p>No projects yet.</p>'; ?></section>
<?php layout_bottom();
