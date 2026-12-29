<?php
declare(strict_types=1);
use App\Libs\PasswordReset;
$message=null;$success=false;
$token=is_string($token)?$token:'';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!csrf_verify()){http_response_code(419);$message='Your session expired. Refresh the page and try again.';}
 else{
  $password=(string)($_POST['password']??'');$confirm=(string)($_POST['password_confirm']??'');
  if($password!==$confirm){$message='The passwords do not match.';}
  elseif(strlen($password)<12){$message='Use a password with at least 12 characters.';}
  else{
   try{$success=PasswordReset::reset($token,$password);$message=$success?'Password updated. You can now sign in.':'This reset link is invalid, expired or has already been used.';}
   catch(Throwable $e){error_log('Password reset error: '.$e->getMessage());$message='The password could not be updated. Please request a new link.';}
  }
 }
}
view('Auth/reset',['pageTitle'=>'Choose a new password','token'=>$token,'message'=>$message,'success'=>$success],null);
