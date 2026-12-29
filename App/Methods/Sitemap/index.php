<?php
declare(strict_types=1);
use App\Libs\DB;
header('Content-Type: application/xml; charset=UTF-8');
$base=rtrim(URLROOT,'/');
$items=DB::fetchAll('SELECT section,content_type,slug,updated_at FROM content_items WHERE status="published" AND published_at<=UTC_TIMESTAMP() ORDER BY updated_at DESC LIMIT 5000');
$products=DB::fetchAll('SELECT slug,updated_at FROM products WHERE section="adult" AND status="active" ORDER BY updated_at DESC LIMIT 1000');
$xml='<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
$add=static function(string $loc,?string $date=null)use(&$xml):void{$xml.='<url><loc>'.htmlspecialchars($loc,ENT_XML1|ENT_QUOTES,'UTF-8').'</loc>';if($date)$xml.='<lastmod>'.gmdate('Y-m-d',strtotime($date)).'</lastmod>';$xml.='</url>';};
$add($base.'/');$add($base.'/article');$add($base.'/book');$add($base.'/topic');$add($base.'/kids');$add($base.'/shop');
foreach($items as $item){$path=$item['section']==='kids'?'kids/article/':($item['content_type']==='book'?'book/view/':'article/view/');$add($base.'/'.$path.rawurlencode($item['slug']),$item['updated_at']);}
foreach($products as $product)$add($base.'/shop/view/'.rawurlencode($product['slug']),$product['updated_at']);
$xml.='</urlset>';echo $xml;
