<?php
if(PHP_SAPI!=='cli') exit;
require __DIR__.'/../includes/functions.php';
[$x,$name,$email,$pass]=array_pad($argv,4,'');
if(!$name || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($pass)<10) exit("Usage: php create-admin.php \"Name\" email password(10+ characters)\n");
db()->prepare('INSERT INTO admins(name,email,password_hash) VALUES(?,?,?)')->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]);
echo "Admin created.\n";
