<?php
require __DIR__.'/../includes/functions.php';
header('Content-Type: application/json'); header('Cache-Control: no-store');
$t=($_GET['type']??'')==='videos'?'videos':'posters';
$q=is_string($_GET['q']??null)?$_GET['q']:'';
$off=max(0,(int)($_GET['offset']??0));
try{
 $g=fn($k)=>is_string($_GET[$k]??null)?$_GET[$k]:'';
 $w=''; $a=['%'.addcslashes($q,'%_\\').'%'];
 foreach(['category'=>'category=?','date'=>'DATE(publish_at + INTERVAL 330 MINUTE)=?']+($t==='videos'?['platform'=>'platform=?']:[]) as $k=>$c) if($g($k)!==''){ $w.=" AND $c"; $a[]=$g($k); }
 $s=db()->prepare("SELECT * FROM $t WHERE status='published' AND publish_at<=UTC_TIMESTAMP() AND title LIKE ?$w ORDER BY publish_at DESC,id DESC LIMIT 13 OFFSET $off");
 $s->execute($a); $r=$s->fetchAll(PDO::FETCH_ASSOC);
 echo json_encode(['items'=>array_slice($r,0,12),'more'=>count($r)>12]);
}catch(PDOException $x){ http_response_code(500); echo json_encode(['error'=>'Unavailable']); }
