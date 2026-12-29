<?php
declare(strict_types=1);
use App\Libs\PublicContent;
$featured=PublicContent::latest('adult',4);$latest=PublicContent::latest('adult',12);$topics=PublicContent::topics('adult');$categories=PublicContent::categories('adult');
view('Pages/home',['pageTitle'=>'Explore','featured'=>$featured,'latest'=>$latest,'topics'=>$topics,'categories'=>$categories],'main');
