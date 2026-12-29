<?php
declare(strict_types=1);
use App\Libs\DB;
$products=DB::fetchAll('SELECT p.id,p.title,p.slug,p.description,p.currency,p.price_minor,p.product_type FROM products p WHERE p.section="adult" AND p.status="active" ORDER BY p.created_at DESC LIMIT 60');
view('Shop/index',['pageTitle'=>'Shop','products'=>$products],'main');
