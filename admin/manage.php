<?php require '_inc.php'; guard();
$t=($_GET['type']??'')==='videos'?'videos':'posters'; $v=$t==='videos'; $file=$v?'thumbnail':'image_path';
$self="manage.php?type=$t"; $err=''; $ist=new DateTimeZone('Asia/Kolkata'); $utc=new DateTimeZone('UTC');
$id=(int)($_GET['edit']??0); $row=[];
if($id){ $q=db()->prepare("SELECT * FROM $t WHERE id=?"); $q->execute([$id]); $row=$q->fetch(PDO::FETCH_ASSOC)?:[]; if(!$row) go($self); }
function removeFile($p){ if($p && preg_match('#^uploads/(posters|thumbnails)/[a-f0-9]{32}\.(jpg|png|webp)$#',$p)) @unlink(__DIR__.'/../'.$p); }
function upload($dir){ $f=$_FILES['image']??null;
 if(!$f||$f['error']===UPLOAD_ERR_NO_FILE) return null;
 if($f['error']||$f['size']>5*1048576) throw new Exception('Upload failed. Maximum size is 5 MB.');
 $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']); $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;
 $dim=getimagesize($f['tmp_name']); if(!$ext||!$dim||$dim[0]>6000||$dim[1]>6000) throw new Exception('Use a JPG, PNG or WEBP image up to 6000 px.');
 $path="uploads/$dir/".bin2hex(random_bytes(16)).".$ext";
 if(!move_uploaded_file($f['tmp_name'],__DIR__.'/../'.$path)) throw new Exception('Could not save the image.'); return $path; }
function parseVideo($u){
 if(preg_match('#^https://(?:www\.)?youtube\.com/(?:watch\?v=|shorts/)([\w-]{11})(?:[?&].*)?$#',$u,$m)||preg_match('#^https://youtu\.be/([\w-]{11})(?:\?.*)?$#',$u,$m)) return ['youtube',$m[1]];
 if(preg_match('#^https://(?:www\.)?instagram\.com/(?:reel|p)/([\w-]{5,40})/?(?:\?.*)?$#',$u,$m)) return ['instagram',$m[1]];
 throw new Exception('Enter a valid YouTube or Instagram video link.'); }
if($_SERVER['REQUEST_METHOD']==='POST'){ check();
 $p=fn($k)=>trim((string)($_POST[$k]??'')); $act=$p('action'); $pid=(int)$p('id');
 if($act==='delete'||$act==='toggle'){
  $q=db()->prepare("SELECT * FROM $t WHERE id=?"); $q->execute([$pid]); $r=$q->fetch(PDO::FETCH_ASSOC);
  if($r && $act==='delete'){ db()->prepare("DELETE FROM $t WHERE id=?")->execute([$pid]); removeFile($r[$file]); }
  if($r && $act==='toggle') db()->prepare("UPDATE $t SET status=? WHERE id=?")->execute([$r['status']==='published'?'inactive':'published',$pid]);
  go($self); }
 $new=null;
 try{
  $when=DateTime::createFromFormat('Y-m-d\TH:i',$p('publish_at'),$ist);
  if($p('title')===''||!$when||!in_array($p('status'),['draft','published','inactive'],true)) throw new Exception('Enter a title, date and status.');
  $d=['title'=>mb_substr($p('title'),0,255),'category'=>mb_substr($p('category'),0,100),'description'=>$p('description'),'status'=>$p('status'),'publish_at'=>$when->setTimezone($utc)->format('Y-m-d H:i:s')];
  if($v){ [$plat,$vid]=parseVideo($p('video_url')); $d+=['platform'=>$plat,'video_id'=>$vid,'video_url'=>$p('video_url'),'duration'=>mb_substr($p('duration'),0,20)]; }
  else $d+=['enable_enquiry'=>isset($_POST['enable_enquiry'])?1:0,'session_topic'=>mb_substr($p('session_topic'),0,255)];
  $new=upload($v?'thumbnails':'posters'); if($new) $d[$file]=$new;
  if(!$v && !$new && !$row) throw new Exception('Choose a poster image.');
  if($v && $d['platform']==='instagram' && !$new && empty($row['thumbnail'])) throw new Exception('Instagram videos need a thumbnail.');
  $cols=array_keys($d);
  if($row){ db()->prepare("UPDATE $t SET ".implode(',',array_map(fn($c)=>"$c=?",$cols))." WHERE id=?")->execute([...array_values($d),$id]); if($new) removeFile($row[$file]); }
  else db()->prepare("INSERT INTO $t(".implode(',',$cols).') VALUES('.implode(',',array_fill(0,count($cols),'?')).')')->execute(array_values($d));
  go($self);
 }catch(PDOException $x){ removeFile($new); $err='Database error. Nothing was saved.'; }
 catch(Exception $x){ removeFile($new); $err=$x->getMessage(); }
}
$f=fn($k)=>e($_POST[$k]??$row[$k]??'');
$at=$_POST['publish_at']??(new DateTime($row['publish_at']??'now',$utc))->setTimezone($ist)->format('Y-m-d\TH:i');
top('Manage '.$t); ?>
<p class="text-danger"><?=e($err)?></p>
<form method="post" enctype="multipart/form-data" class="ec-card row g-3 mx-0 mb-4"><?=csrf()?><h2 class="h5"><i class="ec-ico fa-solid fa-<?=$v?'circle-play':'image'?>"></i><?=$row?'Edit':'Add'?> <?=$v?'video':'poster'?></h2>
<label class="col-md-6">Title<input class="form-control" name="title" value="<?=$f('title')?>" required></label>
<label class="col-md-6">Category (optional)<input class="form-control" name="category" value="<?=$f('category')?>"></label>
<?php if($v): ?><label class="col-md-8">Video link<input class="form-control" type="url" name="video_url" value="<?=$f('video_url')?>" required></label><label class="col-md-4">Duration<input class="form-control" name="duration" value="<?=$f('duration')?>"></label>
<?php else: ?><label class="col-md-4"><input type="checkbox" name="enable_enquiry" <?=!empty($row['enable_enquiry'])?'checked':''?>> Enable enquiry</label><label class="col-md-8">Session topic (optional)<input class="form-control" name="session_topic" value="<?=$f('session_topic')?>"></label><?php endif ?>
<label class="col-12">Description<textarea class="form-control" name="description"><?=$f('description')?></textarea></label>
<label class="col-md-4"><?=$v?'Thumbnail':'Poster image'?><input class="form-control" type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
<label class="col-md-4">Publish at (India time)<input class="form-control" type="datetime-local" name="publish_at" value="<?=e($at)?>" required></label>
<label class="col-md-4">Status<select class="form-select" name="status"><?php foreach(['draft','published','inactive'] as $s) echo '<option '.($s===($_POST['status']??$row['status']??'draft')?'selected':'').">$s</option>"; ?></select></label>
<div><button class="btn ec-btn">Save</button></div></form>
<?php $s=(string)($_GET['q']??''); $st=(string)($_GET['status']??''); $pg=max(1,(int)($_GET['page']??1));
$dt=(string)($_GET['date']??''); $pl=$v?(string)($_GET['platform']??''):'';
$q=db()->prepare("SELECT * FROM $t WHERE title LIKE ? AND (?='' OR status=?) AND (?='' OR DATE(publish_at + INTERVAL 330 MINUTE)=?)".($v?" AND (?='' OR platform=?)":'')." ORDER BY publish_at DESC LIMIT 11 OFFSET ".(($pg-1)*10)); $q->execute(['%'.$s.'%',$st,$st,$dt,$dt,...($v?[$pl,$pl]:[])]); $rows=$q->fetchAll(PDO::FETCH_ASSOC); ?>
<form class="d-flex gap-2 mb-3"><input type="hidden" name="type" value="<?=$t?>"><input class="form-control" name="q" value="<?=e($s)?>" placeholder="Search title"><select class="form-select w-auto" name="status"><option value="">All</option><?php foreach(['draft','published','inactive'] as $o) echo '<option '.($o===$st?'selected':'').">$o</option>"; ?></select><input class="form-control w-auto" type="date" name="date" value="<?=e($dt)?>" aria-label="Date"><?php if($v): ?><select class="form-select w-auto" name="platform"><option value="">All platforms</option><?php foreach(['youtube','instagram'] as $o) echo '<option '.($o===$pl?'selected':'').">$o</option>"; ?></select><?php endif ?><button class="btn ec-btn-line">Filter</button></form>
<div class="table-responsive"><table class="table align-middle"><tr><th>Image</th><th>Title</th><th>Publish time</th><th>Status</th><th>Actions</th></tr>
<?php foreach(array_slice($rows,0,10) as $r): $img=$r[$file]?url($r[$file]):"https://i.ytimg.com/vi/{$r['video_id']}/default.jpg"; $d=new DateTime($r['publish_at'],$utc); ?>
<tr><td><a href="<?=e($v?$r['video_url']:$img)?>" target="_blank" rel="noopener"><img src="<?=e($img)?>" width="60" alt="View"></a></td><td><?=e($r['title'])?></td><td><?=$d->setTimezone($ist)->format('d M Y, h:i A')?></td><td><?=$r['status']==='published'&&$d>new DateTime()?'Scheduled':ucfirst($r['status'])?></td>
<td><a class="btn btn-sm ec-btn-line" href="<?=e("$self&edit={$r['id']}")?>">Edit</a>
<?php foreach(['toggle'=>$r['status']==='published'?'Unpublish':'Publish','delete'=>'Delete'] as $a=>$l): ?><form method="post" class="d-inline" <?=$a==='delete'?'onsubmit="return confirm(\'Delete this entry?\')"':''?>><?=csrf()?><input type="hidden" name="action" value="<?=$a?>"><input type="hidden" name="id" value="<?=(int)$r['id']?>"><button class="btn btn-sm ec-btn-line"><?=$l?></button></form> <?php endforeach ?></td></tr>
<?php endforeach ?></table></div><?php if(!$rows) echo '<p class="ec-empty">No entries found.</p>';
foreach([$pg-1=>'Previous',count($rows)>10?$pg+1:0=>'Next'] as $n=>$l) if($n>0) echo '<a class="me-3" href="'.e("$self&".http_build_query(['q'=>$s,'status'=>$st,'date'=>$dt,'platform'=>$pl,'page'=>$n])).'">'.$l.'</a>';
