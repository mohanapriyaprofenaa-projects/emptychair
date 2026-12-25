<?php $title='Home'; require 'includes/header.php'; require 'includes/page.php';
$services=['Inner Conflict'=>'When your thoughts and feelings pull in opposite directions, we help you slow down, name the struggle and find a calmer way forward.',
'Relationship Conflict'=>'Repeated arguments and silence can wear a bond down. Explore what each side needs and practise clearer, kinder communication.',
'Self-Doubt & Fear'=>'Fear and second-guessing can hold you back. Understand where they come from and build confidence through small, steady steps.',
'Career & Education Confusion'=>'Unsure which course, career or change is right? Weigh your interests, strengths and options before you choose.',
'Unfinished Business'=>'Words left unsaid and unresolved feelings can stay with us for years. Find a safe space to express them and move towards closure.',
'Tough Decision Making'=>'When every option has a cost, talk it through, clarify what matters most and decide with greater clarity.']; ?>
<section class="ec-hero"><div class="container"><div class="row align-items-center g-5">
<div class="col-lg-7"><h1>Take a seat.<br><em>Find your direction.</em></h1>
<p>Psychological guidance for individuals, couples, students and professionals – to build clarity, improve relationships, strengthen emotional health and move forward with confidence.</p>
<a class="btn ec-btn" href="https://wa.me/<?=e($cfg['whatsapp'])?>?text=<?=rawurlencode('Hello, I have a general enquiry.')?>">Message on WhatsApp</a>
<button class="btn ec-btn-line" data-enquire="hero">Book a Session Now</button>
<div class="ec-stats"><?php foreach([['award','24 Yrs+','Counselling experience'],['layer-group','6','Guidance domains'],['people-arrows','2 Ways','Online and in-person']] as [$n,$b,$l]) echo "<div><i class='fa-solid fa-$n'></i><span><b>$b</b>$l</span></div>"; ?></div></div>
<div class="col-lg-5"><figure class="ec-portrait"><div class="ec-photo"><img src="<?=url('assets/images/home/founder.jpg')?>" alt="Dr. Saravanan Parthasarathy" fetchpriority="high"></div>
<figcaption><b>Dr. Saravanan Parthasarathy</b><span>Indian Army Veteran</span><span>Author</span><span>Mentor</span><span>Applied Psychologist</span></figcaption></figure></div></div></div></section>
<section class="container py-4"><div class="ec-reg"><i class="fa-solid fa-building-shield"></i><div><small>Empty Chair · Dr. Saravanan Parthasarathy</small><h2>Sit With Us, Discover Your Path.</h2></div>
<p><i class="fa-solid fa-circle-check"></i> Register No: <b>UDYAM-TN-03-0370717</b></p></div></section>
<section class="container py-5"><h2>Six kinds of guidance, one honest conversation.</h2><p class="ec-intro">Every person arrives with a different question. Choose the area closest to yours, or simply tell us what is on your mind. You do not need the right words to begin, and you can raise more than one concern in the same conversation.</p><div class="row g-4 mt-2">
<?php foreach($services as $n=>$t): ?><div class="col-md-6 col-lg-4"><article class="ec-card <?=$n==='Tough Decision Making'?'ec-feature':''?>">
<i class="ec-ico fa-solid fa-<?=ic($n)?>"></i><h3><?=e($n)?></h3><p><?=e($t)?></p><button class="btn ec-btn-line" data-enquire="service card" data-topic="<?=e($n)?>">Get Guidance</button></article></div>
<?php endforeach ?></div></section>
<?php require 'sections/home-more.php'; require 'includes/footer.php';
