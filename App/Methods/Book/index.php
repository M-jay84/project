<?php
declare(strict_types=1);
use App\Libs\PublicContent;
$items=PublicContent::latest('adult',36,'book');
view('Public/list',['pageTitle'=>'Books','intro'=>'Books, reading guides and recommended texts.','items'=>$items,'search'=>'','section'=>'adult'],'main');
