<?php require_once 'config.php';
const LINKS=['website','facebook','instagram','x','linkedin','youtube','tiktok','whatsapp','telegram','github','pinterest','snapchat','threads'];
const FONTS=['Bricolage Grotesque','Poppins','Playfair Display','Space Grotesk'];
const SHAPES=['Pill'=>'999px','Rounded'=>'12px','Square'=>'0'];
const COLORS=['color_flame'=>['#e11d0a','Primary'],'color_ember'=>['#f26a0f','Secondary'],'color_gold'=>['#ffb400','Accent'],'color_ink'=>['#15131a','Dark background'],'color_cream'=>['#fff8f1','Page background']];
function col($k){$v=setting($k,COLORS[$k][0]);return preg_match('/^#[0-9a-f]{6}$/i',$v)?$v:COLORS[$k][0];}
function head_font(){$f=setting('font_head');return in_array($f,FONTS)?$f:FONTS[0];}
function logo_html($cls='',$h=null,$t='text-ink'){
  $l=setting('logo');$s=($l&&is_file(__DIR__."/uploads/$l"))?"uploads/$l":(is_file(__DIR__.'/logo.svg')?'logo.svg':(is_file(__DIR__.'/logo.png')?'logo.png':''));$n=e(setting('site_name','Bentech Software Development'));
  return $s?'<img src="'.$s.'" alt="'.$n.'"'.($h?' style="height:'.(int)$h.'px"':'').' class="w-auto max-w-[70vw] object-contain '.$cls.'">':'<span class="font-head text-xl font-extrabold '.$t.'">'.$n.'</span>';}
function layout_top($title){ $name=setting('site_name','Bentech Software Development'); $cur=basename($_SERVER['SCRIPT_NAME']);
$nav=['index.php'=>'Home','projects.php'=>'Projects','about.php'=>'About','contact.php'=>'Contact']; ?>
<!doctype html><html lang="en" class="scroll-smooth"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($title)?> | <?=e($name)?></title>
<link rel="manifest" href="manifest.php"><meta name="theme-color" content="<?=col('color_ink')?>">
<link rel="icon" href="icon-192.png"><link rel="apple-touch-icon" href="icon-192.png">
<link href="https://fonts.googleapis.com/css2?family=<?=str_replace(' ','+',head_font())?>:wght@600;700&family=Figtree:wght@400;600&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<script>tailwind.config={theme:{extend:{colors:{ink:'<?=col('color_ink')?>',flame:'<?=col('color_flame')?>',ember:'<?=col('color_ember')?>',gold:'<?=col('color_gold')?>',cream:'<?=col('color_cream')?>'},fontFamily:{sans:['Figtree','sans-serif'],head:['"<?=head_font()?>"','sans-serif']}}}}</script>
<style type="text/tailwindcss">
.btn{@apply inline-block rounded-full bg-gradient-to-r from-flame to-ember px-6 py-3 font-semibold text-white shadow-lg shadow-ember/30 transition hover:-translate-y-0.5 hover:shadow-xl focus-visible:ring-4 ring-gold/60}
.btn2{@apply inline-block rounded-full border border-white/30 px-6 py-3 font-semibold text-white transition hover:bg-white/10}
.field{@apply w-full rounded-xl border border-slate-300 bg-white p-3 focus:border-ember focus:outline-none focus:ring-2 ring-ember/30}
.box{@apply rounded-2xl bg-white p-5 shadow-sm ring-1 ring-black/5}
.eyebrow{@apply text-sm font-semibold uppercase tracking-widest text-ember}
.h2{@apply font-head text-3xl font-extrabold text-ink sm:text-4xl}
.grad{@apply bg-gradient-to-r from-gold via-ember to-flame bg-clip-text text-transparent}
</style><style>.btn,.btn2{border-radius:<?=SHAPES[setting('btn_shape')]??'999px'?>}</style><?php if($c=setting('custom_css'))echo '<style>'.str_replace('<','',$c).'</style>'; ?></head>
<body class="flex min-h-screen flex-col bg-cream font-sans text-slate-700 antialiased">
<header class="sticky top-0 z-30 border-b border-black/5 bg-white/90 backdrop-blur"><nav class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-2">
<a href="index.php"><?=logo_html('',min(140,max(24,(int)setting('logo_h',56))))?></a>
<button id="menu" class="rounded-lg border p-2 md:hidden" aria-label="Menu">☰</button>
<div id="links" class="absolute left-0 top-full hidden w-full flex-col gap-1 border-b bg-white p-4 md:static md:flex md:w-auto md:flex-row md:items-center md:gap-6 md:border-0 md:p-0">
<?php foreach($nav as $f=>$l): ?><a href="<?=$f?>" class="rounded-lg px-3 py-2 font-semibold hover:text-ember <?=$cur===$f?'text-ember':'text-ink'?>"><?=$l?></a><?php endforeach; ?>
<button id="install" class="btn hidden !py-2">Install app</button></div></nav></header>
<main class="flex-1">
<?php }

function card($r){ ?>
<a href="project.php?id=<?=$r['id']?>" class="group overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-black/5 transition hover:-translate-y-1 hover:shadow-2xl">
<div class="aspect-video overflow-hidden bg-gradient-to-br from-ink to-flame"><?php if($r['img']): ?><img loading="lazy" src="uploads/<?=e($r['img'])?>" alt="" class="h-full w-full object-cover transition duration-500 group-hover:scale-105"><?php endif; ?></div>
<div class="p-5"><h3 class="font-head text-xl font-semibold text-ink"><?=e($r['title'])?></h3><p class="mt-1 line-clamp-2"><?=e($r['summary'])?></p>
<div class="mt-4 flex items-center justify-between text-sm font-semibold"><span class="text-ember">View demo →</span>
<?php if($r['price']!==null): ?><span class="rounded-full bg-cream px-3 py-1 text-ink">From <?=e(setting('currency','GHS'))?> <?=number_format($r['price'])?></span><?php endif; ?></div></div></a>
<?php }
function projects_sql($limit=''){return "SELECT p.*,(SELECT file FROM media WHERE project_id=p.id AND type='image' LIMIT 1) img,(SELECT MIN(price) FROM plans WHERE project_id=p.id) price FROM projects p ORDER BY id DESC $limit";}

function layout_bottom(){ $name=setting('site_name','Bentech Software Development'); ?>
</main><footer class="mt-20 bg-ink text-white/80"><div class="mx-auto grid max-w-6xl gap-10 px-4 py-12 sm:grid-cols-2 lg:grid-cols-4">
<div class="sm:col-span-2"><?=logo_html('rounded-xl bg-white p-2',64,'text-white')?><p class="mt-4 max-w-sm"><?=e(setting('tagline','Practical software for businesses and organisations.'))?></p></div>
<div><h4 class="font-semibold text-white">Explore</h4><ul class="mt-3 space-y-2"><li><a href="index.php">Home</a></li><li><a href="projects.php">Projects</a></li><li><a href="about.php">About</a></li><li><a href="contact.php">Contact</a></li></ul></div>
<div class="min-w-0 break-words"><h4 class="font-semibold text-white">Get in touch</h4><ul class="mt-3 space-y-2"><?php foreach(['email','order_phone','address'] as $k) if($v=setting($k)) echo '<li>'.e($v).'</li>'; ?></ul></div></div>
<div class="border-t border-white/10 px-4 py-6"><div class="mx-auto flex max-w-6xl flex-wrap items-center justify-center gap-3 sm:justify-between">
<div class="flex flex-wrap justify-center gap-2"><?php foreach(LINKS as $s) if($u=setting($s)): ?><a class="rounded-full border border-white/20 px-4 py-1.5 text-sm capitalize transition hover:border-ember hover:bg-ember hover:text-white" href="<?=e($u)?>" target="_blank" rel="noopener"><?=$s?></a><?php endif; ?></div>
<p class="break-words text-center text-sm"><?=e(setting('footer_text','© '.date('Y').' '.$name))?> · <a href="admin.php" class="underline">Admin</a></p></div></div></footer>
<script>
document.getElementById('menu').onclick=()=>document.getElementById('links').classList.toggle('hidden');
if('serviceWorker' in navigator)navigator.serviceWorker.register('sw.js');
const b=document.getElementById('install');let p;
addEventListener('beforeinstallprompt',ev=>{ev.preventDefault();p=ev;b.classList.remove('hidden')});
b.onclick=async()=>{if(p){p.prompt();await p.userChoice;p=null;b.classList.add('hidden')}else alert('Tap Share, then "Add to Home Screen".')};
if(/iphone|ipad/i.test(navigator.userAgent)&&!navigator.standalone)b.classList.remove('hidden');
</script></body></html>
<?php }
