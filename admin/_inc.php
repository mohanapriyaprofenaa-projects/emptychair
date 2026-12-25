<?php
require __DIR__.'/../includes/functions.php';
header('Cache-Control: no-store'); header('X-Frame-Options: DENY'); header('X-Robots-Tag: noindex');
function go($p){ header('Location: '.url("admin/$p")); exit; }
function guard(){ if(empty($_SESSION['admin']) || time()-($_SESSION['seen']??0)>1800){ unset($_SESSION['admin']); go('index.php'); } $_SESSION['seen']=time(); }
function csrf(){ return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">'; }
function check(){ if(!hash_equals($_SESSION['csrf'],(string)($_POST['csrf']??''))){ http_response_code(403); exit('Invalid request. Go back and reload.'); } }
function top($title){ ?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($title)?> | Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@700&family=Inter:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"><link href="<?=url('assets/css/style.css')?>" rel="stylesheet"></head><body class="ec-admin">
<script>document.addEventListener('DOMContentLoaded',()=>document.querySelectorAll('input[type=password]').forEach(i=>{const w=document.createElement('span'),b=document.createElement('button');w.className='ec-pass';b.type='button';b.ariaLabel='Show password';b.innerHTML='<i class="fa-solid fa-eye"></i>';i.before(w);w.append(i,b);b.onclick=()=>{const show=i.type==='password';i.type=show?'text':'password';b.ariaLabel=show?'Hide password':'Show password';b.firstChild.className='fa-solid fa-eye'+(show?'-slash':'');};}));</script>
<?php if(!empty($_SESSION['admin'])): $here=basename($_SERVER['SCRIPT_NAME']).(isset($_GET['type'])?'?type='.$_GET['type']:''); ?><aside class="ec-side"><div class="ec-logo"><img src="<?=url('assets/images/logo/logo.jpg')?>" alt="" width="44" height="44"><b>Empty Chair</b></div>
<?php foreach(['dashboard.php'=>['gauge-high','Dashboard'],'manage.php?type=posters'=>['image','Posters'],'manage.php?type=videos'=>['circle-play','Videos'],'enquiries.php'=>['envelope-open-text','Enquiries'],'change-password.php'=>['key','Password']] as $h=>[$i,$l]) echo '<a class="'.($here===$h?'on':'').'" href="'.url("admin/$h").'"><i class="fa-solid fa-'.$i.'"></i>'.$l.'</a>'; ?>
<a href="<?=url()?>" target="_blank"><i class="fa-solid fa-globe"></i>View website</a>
<form method="post" action="<?=url('admin/logout.php')?>"><?=csrf()?><button><i class="fa-solid fa-right-from-bracket"></i>Logout</button></form></aside><?php endif ?>
<main class="container py-4"><h1 class="h3 mb-4"><?=e($title)?></h1><?php }
