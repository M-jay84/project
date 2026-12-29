<?php
declare(strict_types=1);
use App\Libs\PublicContent;
$slug=(string)($_GET['slug']??'');
if($slug!==''){$category=PublicContent::category('kids',$slug);if($category===null){http_response_code(404);view('Errors/404',['pageTitle'=>'Page not found']);return;}view('Kids/list',['pageTitle'=>$category['name'],'intro'=>$category['description']??'','items'=>PublicContent::categoryItems('kids',(int)$category['id'])],'kids');return;}
view('Kids/categories',['pageTitle'=>'Explore activities','categories'=>PublicContent::categories('kids')],'kids');
