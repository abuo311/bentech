<?php
// Edit these four values for your server
const DB_HOST='localhost', DB_NAME='bentech', DB_USER='root', DB_PASS='';
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax']);
$db=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,
  [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
const SOCIALS=['facebook','instagram','x','linkedin','youtube','tiktok','whatsapp','telegram','github'];
function q($sql,$p=[]){global $db;$s=$db->prepare($sql);$s->execute($p);return $s;}
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function setting($k,$d=''){static $s;$s??=q('SELECT k,v FROM settings')->fetchAll(PDO::FETCH_KEY_PAIR);return ($s[$k]??'')!==''?$s[$k]:$d;}
function csrf(){return $_SESSION['csrf']??=bin2hex(random_bytes(16));}
function token(){return '<input type="hidden" name="csrf" value="'.csrf().'">';}

function page_top($title){ $name=setting('site_name','Bentech Software Development'); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($title)?> | <?=e($name)?></title>
<link rel="manifest" href="manifest.php"><meta name="theme-color" content="#0d3b3e">
<link rel="apple-touch-icon" href="icon-192.png">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=Figtree:wght@400;600&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<script>tailwind.config={theme:{extend:{colors:{deep:'#0d3b3e',sun:'#f4b41a',mist:'#eef4f3'},fontFamily:{sans:['Figtree','sans-serif'],head:['"Bricolage Grotesque"','sans-serif']}}}}</script>
<style type="text/tailwindcss">.btn{@apply inline-block rounded-full bg-sun px-5 py-2.5 font-semibold text-deep transition hover:brightness-95 focus-visible:ring-4 ring-deep/40}.field{@apply w-full rounded-lg border border-slate-300 bg-white p-2.5}.box{@apply rounded-2xl bg-white p-5 shadow-sm}</style>
</head><body class="bg-mist font-sans text-slate-800 min-h-screen flex flex-col">
<header class="bg-deep text-white"><nav class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 p-4">
<a href="index.php" class="font-head text-xl font-extrabold"><?=e($name)?></a>
<div class="flex items-center gap-4"><a href="index.php#projects">Projects</a><button id="install" class="btn hidden">Install app</button></div>
</nav></header><main class="flex-1">
<?php }

function page_bottom(){ ?>
</main><footer class="mt-16 bg-deep p-6 text-center text-white">
<div class="mx-auto flex max-w-6xl flex-wrap justify-center gap-3">
<?php foreach(SOCIALS as $s) if($u=setting($s)): ?>
<a class="rounded-full border border-white/30 px-4 py-2 capitalize hover:bg-sun hover:text-deep" href="<?=e($u)?>" target="_blank" rel="noopener"><?=$s?></a>
<?php endif; ?>
</div><p class="mt-4 break-words text-sm text-white/70"><?=e(setting('footer_text','© '.date('Y').' Bentech Software Development'))?></p></footer>
<script>
if('serviceWorker' in navigator)navigator.serviceWorker.register('sw.js');
const b=document.getElementById('install');let p;
addEventListener('beforeinstallprompt',ev=>{ev.preventDefault();p=ev;b.classList.remove('hidden')});
b.onclick=async()=>{if(p){p.prompt();await p.userChoice;p=null;b.classList.add('hidden')}else alert('Tap Share, then "Add to Home Screen".')};
if(/iphone|ipad/i.test(navigator.userAgent)&&!navigator.standalone)b.classList.remove('hidden');
</script></body></html>
<?php }
