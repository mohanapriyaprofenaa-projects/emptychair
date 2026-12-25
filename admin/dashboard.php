<?php require '_inc.php'; guard(); top('Dashboard');
$n=fn($sql)=>db()->query($sql)->fetchColumn(); echo '<div class="row g-3">';
foreach(['Total posters'=>'posters','Published posters'=>"posters WHERE status='published'",'Draft posters'=>"posters WHERE status='draft'",'Total videos'=>'videos','Instagram videos'=>"videos WHERE platform='instagram'",'YouTube videos'=>"videos WHERE platform='youtube'",'Total enquiries'=>'enquiries','New enquiries'=>"enquiries WHERE status='new'"] as $l=>$f)
 echo "<div class='col-6 col-xl-3'><div class='ec-card ec-stat'><i class='ec-ico fa-solid fa-".(str_contains($l,'enquir')?'envelope':(str_contains($l,'Instagram')?'camera':(str_contains($l,'video')?'circle-play':(str_contains($l,'Draft')?'pen':(str_contains($l,'Published')?'circle-check':'image')))))."'></i><span>$l</span><div class='h2'>".$n("SELECT COUNT(*) FROM $f").'</div></div></div>';
echo '</div>';
echo '<div class="row g-3 mt-2">';
foreach(['Recent posters'=>['image','SELECT title FROM posters'],'Recent videos'=>['circle-play','SELECT title FROM videos'],'Recent enquiries'=>['envelope',"SELECT CONCAT(reference_number,' - ',full_name,' - ',mobile) FROM enquiries"]] as $h=>[$i,$sql]){
 $rows=db()->query("$sql ORDER BY id DESC LIMIT 5")->fetchAll(PDO::FETCH_COLUMN);
 echo "<div class='col-lg-4'><div class='ec-card'><i class='ec-ico fa-solid fa-$i'></i><h2 class='h5'>$h</h2>"; foreach($rows as $r) echo "<div class='border-top py-2'>".e($r).'</div>'; if(!$rows) echo '<p>Nothing yet.</p>'; echo '</div></div>'; } echo '</div>';
