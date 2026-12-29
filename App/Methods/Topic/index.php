<?php
declare(strict_types=1);
use App\Libs\PublicContent;
view('Public/topics',['pageTitle'=>'Topics','topics'=>PublicContent::topics('adult'),'section'=>'adult'],'main');
