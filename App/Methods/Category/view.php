<?php
declare(strict_types=1);
use App\Libs\PublicContent;
$slug=(string)($slug??($params[0]??''));$category=PublicContent::category('adult',$slug);
if($category===null){http_response_code(404);view('Errors/404',['pageTitle'=>'Category not found']);return;}
view('Public/list',['pageTitle'=>$category['name'],'intro'=>$category['description']??'','items'=>PublicContent::categoryItems('adult',(int)$category['id']),'search'=>'','section'=>'adult'],'main');
