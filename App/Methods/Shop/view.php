<?php
declare(strict_types=1);
use App\Libs\DB;
$slug=(string)($slug??($params[0]??''));$product=DB::fetch('SELECT p.* FROM products p WHERE p.section="adult" AND p.status="active" AND p.slug=? LIMIT 1',[$slug]);
if($product===null){http_response_code(404);view('Errors/404',['pageTitle'=>'Product not found']);return;}
view('Shop/view',['pageTitle'=>$product['title'],'product'=>$product],'main');
