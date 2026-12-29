<?php
declare(strict_types=1);
use App\Libs\Auth;
use App\Libs\DB;
use App\Libs\Session;
Auth::requirePermission('taxonomy.manage');
$topics=DB::fetchAll('SELECT id,name,slug FROM topics ORDER BY name');
$categories=DB::fetchAll('SELECT id,name,slug,section,sort_order FROM categories ORDER BY section,sort_order,name');
view('Taxonomy/index',['pageTitle'=>'Topics and categories','topics'=>$topics,'categories'=>$categories,'flashSuccess'=>Session::pullFlash('success'),'flashError'=>Session::pullFlash('error')],'admin');
