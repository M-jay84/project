<?php
declare(strict_types=1);
namespace App\Controllers;
class Auth
{
    public function login():void{require APPROOT.'/App/Methods/Auth/login.php';}
    public function logout():void{require APPROOT.'/App/Methods/Auth/logout.php';}
    public function forgot():void{require APPROOT.'/App/Methods/Auth/forgot.php';}
    public function reset($token):void{require APPROOT.'/App/Methods/Auth/reset.php';}
}
