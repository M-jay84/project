<?php
declare(strict_types=1);
use App\Libs\PublicContent;
$slug=isset($params[0])?(string)$params[0]:(string)($slug??'');$item=PublicContent::find('adult',$slug);
if($item===null){http_response_code(404);view('Errors/404',['pageTitle'=>'Article not found']);return;}
$sources=PublicContent::sources((int)$item['id']);$related=PublicContent::related((int)$item['id'],'adult');
view('Public/article',['pageTitle'=>$item['seo_title']?:$item['title'],'item'=>$item,'sources'=>$sources,'related'=>$related,'section'=>'adult'],'main');
