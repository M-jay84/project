<?php
declare(strict_types=1);
use App\Libs\Auth;use App\Libs\DB;use App\Libs\Session;
Auth::requirePermission('commerce.manage');
$products=DB::fetchAll('SELECT id,title,slug,product_type,status,currency,price_minor,updated_at FROM products WHERE section="adult" ORDER BY updated_at DESC LIMIT 200');
$orders=DB::fetchAll('SELECT id,order_reference,status,currency,total_minor,customer_email,created_at FROM orders ORDER BY created_at DESC LIMIT 50');
view('Commerce/index',['pageTitle'=>'Products and orders','products'=>$products,'orders'=>$orders,'flashSuccess'=>Session::pullFlash('success'),'flashError'=>Session::pullFlash('error')],'admin');
