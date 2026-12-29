<?php
declare(strict_types=1);
namespace App\Controllers;
class Taxonomy
{
    public function index():void{require APPROOT.'/App/Methods/Taxonomy/index.php';}
    public function save():void{require APPROOT.'/App/Methods/Taxonomy/save.php';}
}
