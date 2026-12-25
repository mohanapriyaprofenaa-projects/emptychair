<?php require '_inc.php'; guard(); $msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){ check(); $q=db()->prepare('SELECT password_hash FROM admins WHERE id=?'); $q->execute([$_SESSION['admin']]);
 $new=(string)($_POST['new']??'');
 if(!password_verify((string)($_POST['current']??''),$q->fetchColumn())) $msg='Current password is wrong.';
 elseif(strlen($new)<10||!preg_match('/[A-Z]/',$new)||!preg_match('/[0-9]/',$new)) $msg='Use 10+ characters with a capital letter and a number.';
 else{ db()->prepare('UPDATE admins SET password_hash=? WHERE id=?')->execute([password_hash($new,PASSWORD_DEFAULT),$_SESSION['admin']]); session_regenerate_id(true); $msg='Password changed.'; } }
top('Change password'); ?><p><?=e($msg)?></p><form method="post" class="ec-card" style="max-width:420px;height:auto"><?=csrf()?><i class="ec-ico fa-solid fa-key"></i>
<label class="form-label w-100">Current password<input class="form-control" type="password" name="current" required></label>
<label class="form-label w-100">New password<input class="form-control" type="password" name="new" required></label><button class="btn ec-btn">Change password</button></form>
