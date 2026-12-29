<?php
declare(strict_types=1);
namespace App\Libs;
use InvalidArgumentException;
final class ProductManager
{
 public static function save(array $data,?int $id, int $userId):int{
  $title=trim((string)($data['title']??''));$description=trim((string)($data['description']??''));$type=(string)($data['product_type']??'digital_download');$status=(string)($data['status']??'draft');$currency=strtoupper((string)($data['currency']??'GBP'));$price=filter_var($data['price_minor']??0,FILTER_VALIDATE_INT);$fulfilment=(string)($data['fulfilment_method']??'download');
  if($title===''||mb_strlen($title)>255)throw new InvalidArgumentException('Enter a product title.');
  if(!in_array($type,['digital_download','ebook','print','book','resource'],true))throw new InvalidArgumentException('Choose a valid product type.');
  if(!in_array($status,['draft','active','archived'],true))throw new InvalidArgumentException('Choose a valid product status.');
  if(!in_array($currency,['GBP','USD','EUR'],true))throw new InvalidArgumentException('Choose a supported currency.');
  if($price===false||$price<0||$price>100000000)throw new InvalidArgumentException('Enter a valid price in minor currency units (pence for GBP).');
  if(!in_array($fulfilment,['download','manual','external'],true))throw new InvalidArgumentException('Choose a valid fulfilment method.');
  $slug=ContentManager::slugify((string)($data['slug']??''));if(trim((string)($data['slug']??''))==='')$slug=ContentManager::slugify($title);
  $created = $id === null;
  return DB::transaction(function(\PDO $pdo)use($id,$title,$description,$type,$status,$currency,$price,$fulfilment,$slug,$data,$userId,$created):int{
   $base=$slug;$n=2;while(true){$sql='SELECT id FROM products WHERE section="adult" AND slug=?';$args=[$slug];if($id!==null){$sql.=' AND id<>?';$args[]=$id;}if(DB::fetch($sql.' LIMIT 1',$args)===null)break;$slug=$base.'-'.$n++;}
   if($id===null){$q=$pdo->prepare('INSERT INTO products (section,product_type,status,title,slug,description,currency,price_minor,fulfilment_method) VALUES ("adult",?,?,?,?,?,?,?,?)');$q->execute([$type,$status,$title,$slug,$description,$currency,$price,$fulfilment]);$id=(int)$pdo->lastInsertId();}
   else{$q=$pdo->prepare('UPDATE products SET product_type=?,status=?,title=?,slug=?,description=?,currency=?,price_minor=?,fulfilment_method=? WHERE id=? AND section="adult"');$q->execute([$type,$status,$title,$slug,$description,$currency,$price,$fulfilment,$id]);if($q->rowCount()===0&&DB::fetch('SELECT id FROM products WHERE id=? AND section="adult"',[$id])===null)throw new InvalidArgumentException('Product not found.');}
   $mediaId=filter_var($data['media_id']??null,FILTER_VALIDATE_INT);if($mediaId!==false&&$mediaId>0){$media=DB::fetch('SELECT id FROM media WHERE id=? AND section="adult" AND storage_disk="private" AND media_type="document"',[$mediaId]);if($media===null)throw new InvalidArgumentException('Choose a private adult-section media file.');$pdo->prepare('DELETE FROM product_files WHERE product_id=?')->execute([$id]);$pdo->prepare('INSERT INTO product_files (product_id,media_id,is_primary) VALUES (?,?,1)')->execute([$id,$mediaId]);}
   if($fulfilment==='download'&&$status==='active'&&DB::fetch('SELECT id FROM product_files WHERE product_id=? LIMIT 1',[$id])===null)throw new InvalidArgumentException('Attach a private PDF, EPUB or ZIP file before activating a download product.');
   AuditLog::write($userId,$created?'commerce.product_created':'commerce.product_saved','product',$id);return (int)$id;
  });
 }
}
