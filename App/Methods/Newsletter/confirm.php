<?php
declare(strict_types=1);
use App\Libs\DB;
$token=(string)($token??($params[0]??''));if(!preg_match('/^[a-f0-9]{64}$/',$token)){http_response_code(400);view('Newsletter/result',['pageTitle'=>'Confirmation','message'=>'This confirmation link is not valid.'],'main');return;}
$row=DB::fetch('SELECT t.id,t.contact_id,t.expires_at,t.used_at,c.email,c.status FROM newsletter_action_tokens t INNER JOIN newsletter_contacts c ON c.id=t.contact_id WHERE t.token_hash=? AND t.purpose="confirm" AND t.expires_at>UTC_TIMESTAMP() AND c.status="pending" LIMIT 1',[hash('sha256',$token)]);
if($row===null||$row['used_at']!==null){view('Newsletter/result',['pageTitle'=>'Confirmation','message'=>'This confirmation link has expired or has already been used.'],'main');return;}
DB::transaction(function(PDO $pdo)use($row):void{$pdo->prepare('UPDATE newsletter_action_tokens SET used_at=UTC_TIMESTAMP() WHERE id=? AND used_at IS NULL')->execute([(int)$row['id']]);$pdo->prepare('UPDATE newsletter_contacts SET status="subscribed" WHERE id=? AND status="pending"')->execute([(int)$row['contact_id']]);$pdo->prepare('UPDATE newsletter_consents SET consent_status="granted",consented_at=UTC_TIMESTAMP() WHERE contact_id=? AND purpose="adult_newsletter" AND consent_status="pending"')->execute([(int)$row['contact_id']]);});
view('Newsletter/result',['pageTitle'=>'Subscription confirmed','message'=>'Your email subscription is confirmed. You can unsubscribe at any time using the link in a newsletter email.'],'main');
