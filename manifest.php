<?php require 'layout.php';
header('Content-Type: application/manifest+json');
$n=setting('site_name','Bentech Software Development');
echo json_encode(['name'=>$n,'short_name'=>'Bentech','start_url'=>'./index.php','scope'=>'./','display'=>'standalone',
'background_color'=>col('color_cream'),'theme_color'=>col('color_ink'),'icons'=>array_map(fn($s)=>['src'=>"icon-$s.png",'sizes'=>"{$s}x$s",'type'=>'image/png'],[192,512])]);
