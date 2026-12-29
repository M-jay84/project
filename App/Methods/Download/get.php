<?php
declare(strict_types=1);
use App\Libs\Auth;use App\Libs\DB;
$token=(string)($token??'');if(!preg_match('/^[a-f0-9]{64}$/',$token)){http_response_code(404);exit('Not found.');}
try{
 $file=DB::transaction(function(PDO $pdo)use($token):array{
  $q=$pdo->prepare('SELECT dt.id,dt.user_id,dt.download_count,dt.max_downloads,dt.expires_at,dt.revoked_at,oi.product_id AS item_product_id,o.status AS order_status,m.storage_path,m.mime_type,m.original_name FROM download_tokens dt INNER JOIN order_items oi ON oi.id=dt.order_item_id INNER JOIN orders o ON o.id=oi.order_id INNER JOIN payments p ON p.order_id=o.id AND p.status="succeeded" INNER JOIN product_files pf ON pf.product_id=dt.product_id AND pf.is_primary=1 INNER JOIN media m ON m.id=pf.media_id WHERE dt.token_hash=? AND dt.product_id=oi.product_id AND o.status="paid" LIMIT 1 FOR UPDATE');
  $q->execute([hash('sha256',$token)]);$row=$q->fetch(PDO::FETCH_ASSOC);
  if(!$row||$row['revoked_at']!==null||strtotime($row['expires_at'])<time()||(int)$row['download_count']>=(int)$row['max_downloads'])throw new RuntimeException('This download link is invalid or has expired.');
  if($row['user_id']!==null){$user=Auth::user();if(!$user||(int)$user['id']!==(int)$row['user_id'])throw new RuntimeException('This download link is not available for this account.');}
  $base=realpath(APPROOT.'/storage/private');$path=realpath(APPROOT.'/storage/private/'.(string)$row['storage_path']);
  if($base===false||$path===false||!str_starts_with($path,$base.DIRECTORY_SEPARATOR)||!is_file($path))throw new RuntimeException('The download file is not available.');
  if(!in_array($row['mime_type'],['application/pdf','application/epub+zip','application/zip'],true))throw new RuntimeException('This file type cannot be downloaded.');
  $u=$pdo->prepare('UPDATE download_tokens SET download_count=download_count+1 WHERE id=? AND download_count<max_downloads');$u->execute([(int)$row['id']]);if($u->rowCount()!==1)throw new RuntimeException('The download limit has been reached.');
  return ['path'=>$path,'mime'=>$row['mime_type'],'name'=>$row['original_name']];
 });
 $name=preg_replace('/[^a-zA-Z0-9._-]+/','-',basename((string)$file['name']))?:'download';
 header('Content-Type: '.$file['mime']);header('Content-Length: '.(string)filesize($file['path']));header('Content-Disposition: attachment; filename="'.$name.'"');header('X-Content-Type-Options: nosniff');header('Cache-Control: no-store');readfile($file['path']);
}catch(Throwable $e){http_response_code(404);echo 'This download link is invalid or no longer available.';}
