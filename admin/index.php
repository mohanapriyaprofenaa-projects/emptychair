<?php require '_inc.php'; $err='';
$log=__DIR__.'/../storage/login-'.hash('sha256',$_SERVER['REMOTE_ADDR']??'').'.log';
if($_SERVER['REQUEST_METHOD']==='POST'){ check();
 $tries=is_file($log)&&time()-filemtime($log)<900?filesize($log):0;
 if($tries>=5) $err='Too many attempts. Try again in 15 minutes.';
 else{ $q=db()->prepare('SELECT * FROM admins WHERE email=?'); $q->execute([(string)($_POST['email']??'')]); $a=$q->fetch(PDO::FETCH_ASSOC);
  if($a && password_verify((string)($_POST['password']??''),$a['password_hash'])){ session_regenerate_id(true); $_SESSION['admin']=$a['id']; $_SESSION['seen']=time(); @unlink($log);
   db()->prepare('UPDATE admins SET last_login_at=UTC_TIMESTAMP() WHERE id=?')->execute([$a['id']]); go('dashboard.php'); }
  file_put_contents($log,$tries?'x':'x',$tries?FILE_APPEND:0); $err='Invalid email or password.'; } }
top('Sign in'); ?><form method="post" class="ec-card mx-auto" style="max-width:400px;height:auto"><?=csrf()?><i class="ec-ico fa-solid fa-user-shield mx-auto"></i><p class="text-danger"><?=e($err)?></p>
<label class="form-label w-100">Email<input class="form-control" type="email" name="email" required></label>
<label class="form-label w-100">Password<input class="form-control" type="password" name="password" required></label><button class="btn ec-btn w-100">Sign in</button></form>
