<?php
declare(strict_types=1);
use App\Libs\PublicContent;
$slug=(string)($slug??($params[0]??''));$topic=PublicContent::topic('kids',$slug);
if($topic===null){http_response_code(404);view('Errors/404',['pageTitle'=>'Topic not found']);return;}
view('Kids/list',['pageTitle'=>$topic['name'],'intro'=>$topic['description']??'Explore this topic.','items'=>PublicContent::topicItems('kids',(int)$topic['id'])],'kids');
