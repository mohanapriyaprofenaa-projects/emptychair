<?php require_once __DIR__.'/functions.php'; $page=basename($_SERVER['SCRIPT_NAME'],'.php'); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($title)?> | Empty Chair Guidance Studio</title>
<?php $desc=['index'=>'Psychological, relationship, academic and career guidance at Empty Chair Guidance Studio.','about'=>'About Empty Chair Guidance Studio, its founder, team and approach.','service'=>'Six guidance areas, session modes and common questions at Empty Chair.','contact'=>'Send a session enquiry or contact Empty Chair Guidance Studio.'][$page]??''; ?>
<meta name="description" content="<?=e($desc)?>"><meta property="og:title" content="<?=e($title)?> | Empty Chair"><meta property="og:description" content="<?=e($desc)?>"><meta property="og:type" content="website"><meta name="twitter:card" content="summary">
<?php if(!empty($cfg['site'])): $canon=rtrim($cfg['site'],'/').url($page==='index'?'':"$page.php"); ?><link rel="canonical" href="<?=e($canon)?>"><meta property="og:url" content="<?=e($canon)?>"><meta property="og:image" content="<?=e(rtrim($cfg['site'],'/').url('assets/images/logo/logo.jpg'))?>"><?php endif ?>
<link rel="icon" href="<?=url('assets/images/logo/logo.jpg')?>"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.css" rel="stylesheet">
<link href="<?=url('assets/css/style.css')?>" rel="stylesheet"></head><body>
<div class="ec-topbar">Weekly couple sessions | Academic &amp; career guidance | Mental wellbeing | Call: <?=e($cfg['phone'])?></div>
<nav class="navbar navbar-expand-lg sticky-top ec-nav"><div class="container">
<a class="navbar-brand ec-brand" href="<?=url()?>"><img src="<?=url('assets/images/logo/logo.jpg')?>" alt="" width="52" height="52"> Empty Chair</a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#ecMenu" aria-label="Open menu"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="ecMenu"><ul class="navbar-nav mx-auto">
<?php foreach(['index'=>'Home','about'=>'About','service'=>'Service','contact'=>'Contact'] as $f=>$l): ?>
<li class="nav-item"><a class="nav-link <?=$page===$f?'active':''?>" href="<?=url("$f.php")?>"><?=$l?></a></li>
<?php endforeach ?></ul>
<a class="btn ec-btn" href="https://wa.me/<?=e($cfg['whatsapp'])?>">WhatsApp Us</a></div></div></nav><main>
