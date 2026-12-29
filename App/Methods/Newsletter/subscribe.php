<?php
declare(strict_types=1);
use App\Libs\DB;use App\Libs\Session;
if($_SERVER['REQUEST_METHOD']!=='POST'||!csrf_verify()){http_response_code(419);exit('Invalid request.');}
$email=filter_var(trim((string)($_POST['email']??'')),FILTER_VALIDATE_EMAIL);
if(!$email||empty($_POST['consent'])){Session::flash('error','Enter a valid email address and confirm that you want to receive the newsletter.');redirect('newsletter');}
$email=mb_strtolower($email);$confirm=bin2hex(random_bytes(32));$unsubscribe=bin2hex(random_bytes(32));
try{
 $contact=DB::fetch('SELECT id,status FROM newsletter_contacts WHERE email=? AND contact_type="adult" LIMIT 1',[$email]);
 if($contact===null){$contactId=(int)DB::insert('INSERT INTO newsletter_contacts (email,contact_type,status) VALUES (?,"adult","pending")',[$email]);}
 else{$contactId=(int)$contact['id'];if($contact['status']==='subscribed'){Session::flash('success','This address is already subscribed.');redirect('newsletter');}DB::run('UPDATE newsletter_contacts SET status="pending" WHERE id=?',[$contactId]);}
 DB::run('INSERT INTO newsletter_consents (contact_id,purpose,consent_status,source) VALUES (?,"adult_newsletter","pending","website_signup")',[$contactId]);
 DB::run('INSERT INTO newsletter_action_tokens (contact_id,purpose,token_hash,expires_at) VALUES (?, "confirm", ?, DATE_ADD(UTC_TIMESTAMP(),INTERVAL 48 HOUR)), (?, "unsubscribe", ?, DATE_ADD(UTC_TIMESTAMP(),INTERVAL 10 YEAR))',[$contactId,hash('sha256',$confirm),$contactId,hash('sha256',$unsubscribe)]);
 $base=rtrim(URLROOT,'/');$confirmUrl=$base.'/newsletter/confirm/'.$confirm;$unsubscribeUrl=$base.'/newsletter/unsubscribe/'.$unsubscribe;
 $from=trim((string)getenv('MAIL_FROM'));
 if($from!==''&&filter_var($from,FILTER_VALIDATE_EMAIL)){ $subject='Confirm your newsletter subscription';$body="Please confirm your request to receive the newsletter by visiting:\n\n".$confirmUrl."\n\nYou can withdraw your request at any time:\n".$unsubscribeUrl."\n";$headers="From: ".$from."\r\nContent-Type: text/plain; charset=UTF-8";@mail($email,$subject,$body,$headers); }
 Session::flash('success','If the address can receive mail, a confirmation message will arrive shortly.');
}catch(Throwable $e){Session::flash('error','The subscription request could not be saved. Please try again later.');}
redirect('newsletter');
