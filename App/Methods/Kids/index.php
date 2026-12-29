<?php
declare(strict_types=1);
use App\Libs\PublicContent;
view('Kids/home',['pageTitle'=>'Kids Corner','featured'=>PublicContent::latest('kids',3),'latest'=>PublicContent::latest('kids',18),'topics'=>PublicContent::topics('kids'),'categories'=>PublicContent::categories('kids')],'kids');
