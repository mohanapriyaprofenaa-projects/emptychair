<?php
require __DIR__.'/../includes/functions.php';
header('Content-Type: application/json');
function out($code,$d){ http_response_code($code); echo json_encode($d); exit; }
$p = fn($k,$max=255)=>mb_substr(trim(is_string($_POST[$k]??null)?$_POST[$k]:''),0,$max);
if($_SERVER['REQUEST_METHOD']!=='POST') out(405,['error'=>'POST only.']);
if(!hash_equals($_SESSION['csrf'],$p('csrf'))) out(403,['error'=>'Please reload the page and try again.']);
if($p('website')!=='') out(400,['error'=>'Request rejected.']);
$hits=array_filter($_SESSION['hits']??[],fn($t)=>$t>time()-600);
if(count($hits)>=5) out(429,['error'=>'Too many attempts. Try again in a few minutes.']);
$name=$p('full_name',150); $mobile=$p('mobile',25); $email=$p('email',150); $mode=$p('session_mode');
$date=$p('preferred_date'); $token=$p('token',100);
$d=DateTime::createFromFormat('!Y-m-d',$date);
if(mb_strlen($name)<2 || !preg_match('/^\+?[0-9 \-]{10,15}$/',$mobile) || ($email!=='' && !filter_var($email,FILTER_VALIDATE_EMAIL))
 || !in_array($mode,['online','in_person','flexible'],true) || ($date!=='' && (!$d || $d->format('Y-m-d')!==$date))
 || $p('consent')!=='1' || strlen($token)<16) out(422,['error'=>'Check your name, mobile number, email, date and consent.']);
$_SESSION['hits']=[...$hits,time()];
try{
 $q=db()->prepare('SELECT reference_number FROM enquiries WHERE submission_token=?'); $q->execute([$token]);
 $ref=$q->fetchColumn();
 if(!$ref){
  $ref='EC-'.date('Ymd').'-'.strtoupper(bin2hex(random_bytes(4)));
  db()->prepare('INSERT INTO enquiries(reference_number,submission_token,full_name,mobile,email,session_topic,session_mode,preferred_date,message,source_page,source_type,consent_given,consent_at,whatsapp_status) VALUES(?,?,?,?,?,?,?,?,?,?,?,1,UTC_TIMESTAMP(),?)')
   ->execute([$ref,$token,$name,$mobile,$email?:null,$p('session_topic')?:null,$mode,$date?:null,$p('message',1000)?:null,$p('source_page',100),$p('source_type',100),'WhatsApp Link Generated']);
 }
}catch(PDOException $x){ error_log('Enquiry save failed: '.$x->getCode()); out(500,['error'=>'We could not save your enquiry. Please try again.']); }
$lines=['Hello Empty Chair Guidance Studio,','I would like to enquire about a guidance session.',"Enquiry Reference: $ref","Name: $name","Mobile Number: $mobile"];
foreach(['Email'=>$email,'Session Topic'=>$p('session_topic'),'Preferred Session Mode'=>ucwords(str_replace('_','-',$mode),'-'),'Preferred Date'=>$date,'Appointment Enquiry'=>$p('message',1000)] as $k=>$v) if($v!=='') $lines[]="$k: $v";
$lines[]='Please share the session details and availability. Thank you.';
out(200,['reference'=>$ref,'whatsapp'=>'https://wa.me/'.$cfg['whatsapp'].'?text='.rawurlencode(implode("\n",$lines))]);
