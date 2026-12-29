<?php
declare(strict_types=1);
use App\Libs\PublicContent;
$slug=isset($params[0])?(string)$params[0]:(string)($slug??'');$topic=PublicContent::topic('adult',$slug);
if($topic===null){http_response_code(404);view('Errors/404',['pageTitle'=>'Topic not found']);return;}
view('Public/list',['pageTitle'=>$topic['name'],'intro'=>$topic['description']??'Explore this topic.','items'=>PublicContent::topicItems('adult',(int)$topic['id']),'search'=>'','section'=>'adult'],'main');
