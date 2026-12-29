<?php
declare(strict_types=1);
namespace App\Libs;
use PDO;use RuntimeException;
final class StripeWebhook
{
 public static function verify(string $payload,string $header,string $secret,int $tolerance=300):bool{
  if($secret===''||$header==='')return false;$timestamp=null;$signatures=[];
  foreach(explode(',',$header) as $part){$pair=explode('=',trim($part),2);if(count($pair)!==2)continue;if($pair[0]==='t')$timestamp=$pair[1];if($pair[0]==='v1')$signatures[]=$pair[1];}
  if($timestamp===null||!ctype_digit($timestamp)||abs(time()-(int)$timestamp)>$tolerance)return false;$expected=hash_hmac('sha256',$timestamp.'.'.$payload,$secret);
  foreach($signatures as $signature){if(hash_equals($expected,$signature))return true;}return false;
 }
 /** @return array{email:string,links:string[]}|array{} */
 public static function process(array $event,string $raw):array{
  $eventId=(string)($event['id']??'');$type=(string)($event['type']??'');if($eventId===''||$type==='')throw new RuntimeException('The provider event is incomplete.');
  DB::run('INSERT IGNORE INTO provider_events (provider,provider_event_id,event_type,processing_status,payload_hash) VALUES ("stripe",?,?, "received",?)',[$eventId,$type,hash('sha256',$raw)]);
  try{
   return DB::transaction(function(PDO $pdo)use($eventId,$type,$event):array{
    $q=$pdo->prepare('SELECT id,processing_status FROM provider_events WHERE provider="stripe" AND provider_event_id=? FOR UPDATE');$q->execute([$eventId]);$stored=$q->fetch(PDO::FETCH_ASSOC);
    if(!$stored||$stored['processing_status']==='processed')return [];
    $pdo->prepare('UPDATE provider_events SET processing_status="processing",last_error=NULL WHERE id=?')->execute([(int)$stored['id']]);$delivery=[];
    if($type==='checkout.session.completed'){
     $object=$event['data']['object']??[];if(($object['payment_status']??'')!=='paid')throw new RuntimeException('Checkout session is not marked as paid.');
     if(($object['livemode']??true)!==false)throw new RuntimeException('Only Stripe test-mode events are accepted by this integration.');
     $reference=(string)($object['metadata']['order_reference']??'');if($reference==='')throw new RuntimeException('Checkout session is missing the order reference.');
     $orderQ=$pdo->prepare('SELECT id,user_id,total_minor,currency,status,customer_email FROM orders WHERE order_reference=? FOR UPDATE');$orderQ->execute([$reference]);$order=$orderQ->fetch(PDO::FETCH_ASSOC);
     if(!$order)throw new RuntimeException('The order reference was not found.');
     $amount=(int)($object['amount_total']??-1);$currency=strtoupper((string)($object['currency']??''));
     if($amount!==(int)$order['total_minor']||$currency!==strtoupper((string)$order['currency']))throw new RuntimeException('The provider amount does not match the order.');
     $sessionId=(string)($object['id']??'');if($sessionId==='')throw new RuntimeException('The provider session ID is missing.');
     $pdo->prepare('UPDATE orders SET status="paid",provider_reference=? WHERE id=?')->execute([$sessionId,(int)$order['id']]);
     $pdo->prepare('INSERT INTO payments (order_id,provider,provider_payment_id,status,currency,amount_minor) VALUES (?,"stripe",?,"succeeded",?,?) ON DUPLICATE KEY UPDATE status="succeeded",amount_minor=VALUES(amount_minor),currency=VALUES(currency)')->execute([(int)$order['id'],$sessionId,$currency,$amount]);
     $files=$pdo->prepare('SELECT oi.id AS order_item_id,oi.product_id,p.title FROM order_items oi INNER JOIN products p ON p.id=oi.product_id INNER JOIN product_files pf ON pf.product_id=p.id AND pf.is_primary=1 INNER JOIN media m ON m.id=pf.media_id AND m.media_type="document" WHERE oi.order_id=? AND p.fulfilment_method="download"');$files->execute([(int)$order['id']]);$links=[];
     foreach($files->fetchAll(PDO::FETCH_ASSOC) as $item){$existing=$pdo->prepare('SELECT id FROM download_tokens WHERE order_item_id=? AND revoked_at IS NULL LIMIT 1');$existing->execute([(int)$item['order_item_id']]);if($existing->fetchColumn())continue;$plain=bin2hex(random_bytes(32));$pdo->prepare('INSERT INTO download_tokens (token_hash,product_id,order_item_id,user_id,expires_at,max_downloads) VALUES (?,?,?,?,DATE_ADD(UTC_TIMESTAMP(),INTERVAL 30 DAY),5)')->execute([hash('sha256',$plain),(int)$item['product_id'],(int)$item['order_item_id'],$order['user_id']!==null?(int)$order['user_id']:null]);$links[]=rtrim(URLROOT,'/').'/download/get/'.$plain;}
     if($links!==[]&&filter_var((string)$order['customer_email'],FILTER_VALIDATE_EMAIL))$delivery=['email'=>(string)$order['customer_email'],'links'=>$links];
    }
    $pdo->prepare('UPDATE provider_events SET processing_status="processed",processed_at=UTC_TIMESTAMP() WHERE id=?')->execute([(int)$stored['id']]);return $delivery;
   });
  }catch(\Throwable $e){DB::run('UPDATE provider_events SET processing_status="failed",last_error=? WHERE provider="stripe" AND provider_event_id=?',[mb_substr($e->getMessage(),0,1000),$eventId]);throw $e;}
 }
}
