<?php
declare(strict_types=1);
use App\Libs\PublicContent;
$query=trim((string)($_GET['q']??''));$items=$query!==''?PublicContent::search('adult',$query):PublicContent::latest('adult',36);
view('Public/list',['pageTitle'=>$query!==''?'Search: '.$query:'Articles and discoveries','intro'=>'Explore articles, biographies, ancient texts and ideas.','items'=>$items,'search'=>$query,'section'=>'adult'],'main');
