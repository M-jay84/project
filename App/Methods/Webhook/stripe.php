<?php
declare(strict_types=1);
use App\Libs\StripeWebhook;
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);header('Allow: POST');exit;}
$raw=file_get_contents('php://input')?:'';$signature=(string)($_SERVER['HTTP_STRIPE_SIGNATURE']??'');$secret=(string)getenv('STRIPE_WEBHOOK_SECRET');
if(!StripeWebhook::verify($raw,$signature,$secret)){http_response_code(400);exit('Invalid signature.');}
$event=json_decode($raw,true);if(!is_array($event)){http_response_code(400);exit('Invalid event.');}
try{
 $delivery=StripeWebhook::process($event,$raw);
 if($delivery!==[]){$from=trim((string)getenv('MAIL_FROM'));if($from!==''&&filter_var($from,FILTER_VALIDATE_EMAIL)){$body="Your digital download is ready. These secure links expire in 30 days and allow up to five downloads:\n\n".implode("\n",$delivery['links'])."\n";$headers="From: ".$from."\r\nContent-Type: text/plain; charset=UTF-8";if(!@mail($delivery['email'],'Your digital download',$body,$headers)){App\Libs\DB::run('UPDATE provider_events SET last_error="Payment recorded; download email delivery failed." WHERE provider="stripe" AND provider_event_id=?',[(string)$event['id']]);}}}
 http_response_code(200);header('Content-Type: application/json');echo '{"received":true}';
}catch(Throwable $e){http_response_code(500);echo 'Webhook processing failed.';}
