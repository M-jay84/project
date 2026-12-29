<?php
declare(strict_types=1);
namespace App\Controllers;
class Download{public function get($token):void{require APPROOT.'/App/Methods/Download/get.php';}}
