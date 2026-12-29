<?php
declare(strict_types=1);
namespace App\Controllers;
class Media{public function index():void{require APPROOT.'/App/Methods/Media/index.php';}public function upload():void{require APPROOT.'/App/Methods/Media/upload.php';}public function view($id):void{require APPROOT.'/App/Methods/Media/view.php';}}
