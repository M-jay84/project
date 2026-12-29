<?php
declare(strict_types=1);
namespace App\Controllers;
class Kids{
 public function index():void{require APPROOT.'/App/Methods/Kids/index.php';}
 public function article($slug):void{require APPROOT.'/App/Methods/Kids/article.php';}
 public function topic($slug):void{require APPROOT.'/App/Methods/Kids/topic.php';}
 public function topics():void{require APPROOT.'/App/Methods/Kids/topics.php';}
 public function category():void{require APPROOT.'/App/Methods/Kids/categories.php';}
 public function categories():void{require APPROOT.'/App/Methods/Kids/categories.php';}
 public function search():void{require APPROOT.'/App/Methods/Kids/search.php';}
}
