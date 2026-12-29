<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit("Not found.\n");}
require_once dirname(__DIR__).'/App/Libs/DB.php';
try{
 $ids=\App\Libs\DB::transaction(function(PDO $pdo):array{
  $q=$pdo->query("SELECT id FROM content_items WHERE status='scheduled' AND scheduled_at<=UTC_TIMESTAMP() ORDER BY scheduled_at FOR UPDATE");
  $ids=array_map('intval',$q->fetchAll(PDO::FETCH_COLUMN));
  if($ids===[])return [];
  $update=$pdo->prepare("UPDATE content_items SET status='published',published_at=UTC_TIMESTAMP(),scheduled_at=NULL WHERE id=? AND status='scheduled'");
  foreach($ids as $id){$update->execute([$id]);\App\Libs\AuditLog::write(null,'content.scheduled_publish','content',$id);}
  return $ids;
 });
 echo 'Published '.count($ids).' scheduled item(s).'.PHP_EOL;
}catch(Throwable $e){fwrite(STDERR,'Scheduled publishing failed: '.$e->getMessage().PHP_EOL);exit(1);}
