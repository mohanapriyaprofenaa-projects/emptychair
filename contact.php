<?php $title='Contact'; require 'includes/header.php'; require 'includes/page.php';
banner('Contact Us','Let’s start a conversation.','Contact'); $type='contact page form'; ?>
<section class="container py-5"><div class="row g-5"><div class="col-lg-5"><h2>We would like to hear from you</h2><p>Ask about sessions, guidance and availability. Online and in-person sessions are by prior arrangement.</p><p>You do not need to explain everything in your first message. Share the general area you want help with, your preferred mode and a convenient date. Our team will get in touch to discuss the next step.</p>
<a class="ec-contact" href="tel:+<?=e($cfg['whatsapp'])?>"><i class="fa-solid fa-phone"></i><span><small>Call us</small><b><?=e($cfg['phone'])?></b></span><em class="fa-solid fa-arrow-right"></em></a>
<a class="ec-contact" href="https://wa.me/<?=e($cfg['whatsapp'])?>"><i class="fa-brands fa-whatsapp"></i><span><small>WhatsApp us</small><b>Start a chat</b></span><em class="fa-solid fa-arrow-right"></em></a>
<div class="ec-contact"><i class="fa-solid fa-calendar-check"></i><span><small>Sessions</small><b>Online and in-person</b></span></div></div>
<div class="col-lg-7"><div class="ec-card"><h2 class="h4">Request a Guidance Session</h2><?php require 'includes/enquiry-form.php'; ?></div></div></div></section>
<?php cards('How to book a session',['1. Submit'=>'Send your enquiry.','2. Connect'=>'Our team gets in touch.','3. Confirm'=>'Agree the session details.']); require 'includes/footer.php';
