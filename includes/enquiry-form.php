<form class="ec-form row g-3" action="<?=url('api/submit-enquiry.php')?>">
<input type="hidden" name="csrf" value="<?=e($_SESSION['csrf'])?>"><input type="hidden" name="token"><input type="hidden" name="source_page" value="<?=e($page)?>"><input type="hidden" name="source_type" value="<?=e($type??'')?>">
<input name="website" class="d-none" tabindex="-1" autocomplete="off">
<?php foreach([['full_name','Full name','text','required','user'],['mobile','Mobile number','tel','required','phone'],['email','Email (optional)','email','','envelope'],['session_topic','Topic (optional)','text','','comment'],['preferred_date','Preferred date (optional)','date','','calendar']] as [$n,$l,$t,$r,$i]): ?>
<label class="col-md-6 ec-label"><span><i class="fa-solid fa-<?=$i?>"></i> <?=$l?></span><input class="form-control" name="<?=$n?>" type="<?=$t?>" <?=$r?>></label>
<?php endforeach ?>
<label class="col-md-6 ec-label"><span><i class="fa-solid fa-video"></i> Session mode</span><select class="form-select" name="session_mode"><option value="flexible">Flexible</option><option value="online">Online</option><option value="in_person">In-Person</option></select></label>
<label class="col-12 ec-label"><span>Enquiry (optional)</span><textarea class="form-control" name="message" rows="3" maxlength="1000"></textarea></label>
<div class="col-12"><p class="ec-note"><i class="fa-solid fa-shield-halved"></i> Please give only general details. Do not include sensitive medical, counselling or personal information.</p>
<label class="small d-flex gap-2 mb-3"><input type="checkbox" class="form-check-input flex-shrink-0" name="consent" value="1" required> I agree to be contacted regarding my session enquiry and understand that my enquiry details will be shared with Empty Chair Guidance Studio.</label>
<button class="btn ec-btn ec-submit w-100">Submit &amp; Continue to WhatsApp <i class="fa-solid fa-arrow-right"></i></button><div class="ec-result mt-3" role="status"></div></div>
</form>
