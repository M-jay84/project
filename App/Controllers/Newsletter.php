<?php
declare(strict_types=1);
namespace App\Controllers;
class Newsletter{
 public function index():void{require APPROOT.'/App/Methods/Newsletter/index.php';}
 public function subscribe():void{require APPROOT.'/App/Methods/Newsletter/subscribe.php';}
 public function confirm($token):void{require APPROOT.'/App/Methods/Newsletter/confirm.php';}
 public function unsubscribe($token=null):void{require APPROOT.'/App/Methods/Newsletter/unsubscribe.php';}
 public function manage():void{require APPROOT.'/App/Methods/NewsletterAdmin/index.php';}
 public function save():void{require APPROOT.'/App/Methods/NewsletterAdmin/save.php';}
}
