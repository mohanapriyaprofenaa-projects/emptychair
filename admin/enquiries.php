<?php require '_inc.php'; guard();
$states=['new'=>'New','contacted'=>'Contacted','confirmed'=>'Session Confirmed','completed'=>'Completed','cancelled'=>'Cancelled'];
if($_SERVER['REQUEST_METHOD']==='POST'){ check(); $id=(int)($_POST['id']??0); $s=(string)($_POST['status']??'');
 if(isset($_POST['delete'])) db()->prepare('DELETE FROM enquiries WHERE id=?')->execute([$id]);
 elseif(isset($states[$s])) db()->prepare('UPDATE enquiries SET status=? WHERE id=?')->execute([$s,$id]);
 go('enquiries.php?'.http_build_query($_GET)); }
$g=fn($k)=>is_string($_GET[$k]??null)?$_GET[$k]:'';
$w=['1=1']; $a=[];
if($g('q')!==''){ $w[]='(full_name LIKE ? OR mobile LIKE ? OR reference_number LIKE ?)'; array_push($a,...array_fill(0,3,'%'.$g('q').'%')); }
foreach(['status'=>'status=?','mode'=>'session_mode=?','from'=>"DATE(created_at + INTERVAL 330 MINUTE)>=?",'to'=>"DATE(created_at + INTERVAL 330 MINUTE)<=?"] as $k=>$c) if($g($k)!==''){ $w[]=$c; $a[]=$g($k); }
$csv=isset($_GET['csv']); $pg=max(1,(int)$g('page'));
db()->exec("SET time_zone='+00:00'");
$q=db()->prepare('SELECT * FROM enquiries WHERE '.implode(' AND ',$w).' ORDER BY id DESC'.($csv?'':' LIMIT 16 OFFSET '.(($pg-1)*15))); $q->execute($a); $rows=$q->fetchAll(PDO::FETCH_ASSOC);
$cols=['reference_number','full_name','mobile','email','session_topic','session_mode','preferred_date','message','source_page','source_type','status','whatsapp_status','consent_at','created_at'];
if($csv){ header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename="enquiries.csv"'); $o=fopen('php://output','w'); fputcsv($o,$cols,',','"','');
 foreach($rows as $r) fputcsv($o,array_map(fn($c)=>preg_match('/^[=+\-@\t\r]/',(string)$r[$c])?"'".$r[$c]:$r[$c],$cols),',','"',''); exit; }
top('Session enquiries'); ?>
<form class="row g-2 mb-3"><div class="col-md-3"><input class="form-control" name="q" value="<?=e($g('q'))?>" placeholder="Name, mobile or reference"></div>
<?php foreach(['status'=>$states,'mode'=>['online'=>'Online','in_person'=>'In-Person','flexible'=>'Flexible']] as $k=>$opts){ echo "<div class='col-md-2'><select class='form-select' name='$k'><option value=''>All $k</option>"; foreach($opts as $v=>$l) echo "<option value='$v' ".($g($k)===$v?'selected':'').">$l</option>"; echo '</select></div>'; }
foreach(['from','to'] as $k) echo "<div class='col-md-2'><input class='form-control' type='date' name='$k' value='".e($g($k))."' aria-label='$k date'></div>"; ?>
<div class="col-12"><button class="btn ec-btn">Filter</button> <button class="btn ec-btn-line" name="csv" value="1">Export CSV</button></div></form>
<div class="table-responsive"><table class="table align-middle"><tr><th>Enquiry</th><th>Contact</th><th>Status</th><th>Actions</th></tr>
<?php foreach(array_slice($rows,0,15) as $r): ?><tr><td><details><summary><?=e($r['reference_number'])?> - <?=e($r['full_name'])?></summary><?php foreach($cols as $c) echo '<div><b>'.e(ucfirst(str_replace('_',' ',$c))).':</b> '.e($r[$c]).'</div>'; ?><small>Times are UTC. Consent given.</small></details></td>
<td><?php $m=preg_replace('/\D/','',$r['mobile']); if(strlen($m)===10) $m="91$m"; ?><a href="https://wa.me/<?=e($m)?>" target="_blank" rel="noopener"><?=e($r['mobile'])?></a></td>
<td><form method="post" class="d-flex gap-2"><?=csrf()?><input type="hidden" name="id" value="<?=(int)$r['id']?>"><select class="form-select" name="status"><?php foreach($states as $v=>$l) echo "<option value='$v' ".($r['status']===$v?'selected':'').">$l</option>"; ?></select><button class="btn btn-sm ec-btn-line">Update</button></form></td>
<td><form method="post" onsubmit="return confirm('Delete this enquiry?')"><?=csrf()?><input type="hidden" name="id" value="<?=(int)$r['id']?>"><button class="btn btn-sm ec-btn-line" name="delete" value="1">Delete</button></form></td></tr>
<?php endforeach ?></table></div><?php if(!$rows) echo '<p class="ec-empty">No enquiries found.</p>';
foreach(['Previous'=>$pg-1,'Next'=>count($rows)>15?$pg+1:0] as $l=>$n) if($n>0) echo '<a class="me-3" href="?'.e(http_build_query(['page'=>$n]+$_GET)).'">'.$l.'</a>';
