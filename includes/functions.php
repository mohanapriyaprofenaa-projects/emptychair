<?php
date_default_timezone_set('UTC');
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])]);
session_start();
$cfg = require __DIR__.'/../config/app.php';
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function url($p=''){ global $cfg; return $cfg['base'].$p; }
function db(){ global $cfg; static $pdo;
  return $pdo ??= new PDO($cfg['db']['dsn'],$cfg['db']['user'],$cfg['db']['pass'],
   [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES=>false]); }
