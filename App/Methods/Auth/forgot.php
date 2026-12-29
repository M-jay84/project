<?php
declare(strict_types=1);
use App\Libs\PasswordReset;
use App\Libs\Session;
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!csrf_verify()){http_response_code(419);$message='Your session expired. Refresh the page and try again.';}
 else{
  try{PasswordReset::request((string)($_POST['email']??''));}catch(Throwable $e){error_log('Password reset request error: '.$e->getMessage());}
  $message='If that address belongs to an active staff account, a reset link will be sent if email delivery is configured.';
 }
}
view('Auth/forgot',['pageTitle'=>'Reset password','message'=>$message??null,'flashError'=>Session::pullFlash('error')],null);
