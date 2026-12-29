<?php
declare(strict_types=1);
use App\Libs\Auth;
use App\Libs\ContentManager;
use App\Libs\Session;
if($_SERVER['REQUEST_METHOD']!=='POST'||!csrf_verify()){http_response_code(419);exit('Invalid request.');}
$actor=Auth::requireLogin();$id=(int)$id;$action=(string)$action;
$permissions=['submit'=>'content.edit','approve'=>'content.review','publish'=>'content.publish','schedule'=>'content.publish','archive'=>'content.archive','restore'=>'content.archive'];
if(!isset($permissions[$action])){http_response_code(404);exit('Not found.');}
Auth::requirePermission($permissions[$action]);
try{ContentManager::changeStatus($id,$action,(int)$actor['id'],(string)($_POST['scheduled_at']??''));Session::flash('success','Content workflow updated.');}
catch(Throwable $exception){Session::flash('error',$exception->getMessage());}
redirect('content');
