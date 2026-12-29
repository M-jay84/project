<?php
declare(strict_types=1);
use App\Libs\DB;use App\Libs\Session;
$token=(string)($token??($_POST['token']??($params[0]??'')));
if(!preg_match('/^[a-f0-9]{64}$/',$token)){http_response_code(400);view('Newsletter/result',['pageTitle'=>'Unsubscribe','message'=>'This unsubscribe link is not valid.'],'main');return;}
$row=DB::fetch('SELECT t.id,t.contact_id,t.expires_at,t.used_at FROM newsletter_action_tokens t WHERE t.token_hash=? AND t.purpose="unsubscribe" AND t.expires_at>UTC_TIMESTAMP() LIMIT 1',[hash('sha256',$token)]);
if($row===null||$row['used_at']!==null){view('Newsletter/result',['pageTitle'=>'Unsubscribe','message'=>'This unsubscribe link has expired or has already been used.'],'main');return;}
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!csrf_verify()){http_response_code(419);exit('Invalid request.');}
 DB::transaction(function(PDO $pdo)use($row):void{$pdo->prepare('UPDATE newsletter_contacts SET status="unsubscribed" WHERE id=?')->execute([(int)$row['contact_id']]);$pdo->prepare('UPDATE newsletter_consents SET consent_status="withdrawn",withdrawn_at=UTC_TIMESTAMP() WHERE contact_id=? AND purpose="adult_newsletter"')->execute([(int)$row['contact_id']]);$pdo->prepare('UPDATE newsletter_action_tokens SET used_at=UTC_TIMESTAMP() WHERE id=?')->execute([(int)$row['id']]);});
 view('Newsletter/result',['pageTitle'=>'Unsubscribed','message'=>'This email address has been unsubscribed.'],'main');return;
}
view('Newsletter/unsubscribe',['pageTitle'=>'Unsubscribe','token'=>$token],'main');
