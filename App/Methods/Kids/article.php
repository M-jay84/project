<?php
declare(strict_types=1);
use App\Libs\PublicContent;
$slug=(string)($slug??($params[0]??''));$item=PublicContent::find('kids',$slug);
if($item===null){http_response_code(404);view('Errors/404',['pageTitle'=>'Page not found']);return;}
view('Kids/article',['pageTitle'=>$item['title'],'item'=>$item,'related'=>PublicContent::related((int)$item['id'],'kids')],'kids');
