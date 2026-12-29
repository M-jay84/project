<?php
declare(strict_types=1);
use App\Libs\AuditLog;
use App\Libs\Auth;
use App\Libs\ContentManager;
use App\Libs\Session;
if($_SERVER['REQUEST_METHOD']!=='POST'||!csrf_verify()){http_response_code(419);exit('Invalid request.');}
$actor=Auth::requireLogin();
$id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT);$id=$id!==false&&$id>0?(int)$id:null;
if($id!==null)Auth::requirePermission('content.edit');else Auth::requirePermission('content.create');
try{
 $saved=ContentManager::save($_POST,$id,(int)$actor['id']);
 AuditLog::write((int)$actor['id'],'content.save','content',$saved);
 Session::flash('success','Draft saved successfully.');
 redirect('content/edit/'.$saved);
}catch(Throwable $exception){
 error_log('Content save error: '.$exception->getMessage());
 Session::flash('error',$exception instanceof InvalidArgumentException?$exception->getMessage():'The content could not be saved. Check the fields and try again.');
 redirect($id!==null?'content/edit/'.$id:'content/create');
}
