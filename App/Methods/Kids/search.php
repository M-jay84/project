<?php
declare(strict_types=1);
use App\Libs\PublicContent;
$query=trim((string)($_GET['q']??''));view('Kids/list',['pageTitle'=>'Search','intro'=>$query!==''?'Results for “'.$query.'”':'Search children’s content.','items'=>PublicContent::search('kids',$query),'search'=>$query],'kids');
