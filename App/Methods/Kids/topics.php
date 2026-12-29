<?php
declare(strict_types=1);
use App\Libs\PublicContent;
view('Kids/topics',['pageTitle'=>'Explore topics','topics'=>PublicContent::topics('kids')],'kids');
