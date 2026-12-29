<?php
declare(strict_types=1);
namespace App\Controllers;
class Shop{public function index():void{require APPROOT.'/App/Methods/Shop/index.php';}public function view($slug):void{require APPROOT.'/App/Methods/Shop/view.php';}}
