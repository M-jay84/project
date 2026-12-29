<?php
declare(strict_types=1);
namespace App\Controllers;
class Distribution{public function index():void{require APPROOT.'/App/Methods/Distribution/index.php';}public function create():void{require APPROOT.'/App/Methods/Distribution/form.php';}public function save():void{require APPROOT.'/App/Methods/Distribution/save.php';}public function action($id,$action):void{require APPROOT.'/App/Methods/Distribution/action.php';}}
