<?php
declare(strict_types=1);
namespace App\Controllers;
class Commerce{public function index():void{require APPROOT.'/App/Methods/Commerce/index.php';}public function create():void{require APPROOT.'/App/Methods/Commerce/form.php';}public function edit($id):void{require APPROOT.'/App/Methods/Commerce/form.php';}public function save():void{require APPROOT.'/App/Methods/Commerce/save.php';}public function savePlan():void{require APPROOT.'/App/Methods/Commerce/savePlan.php';}}
