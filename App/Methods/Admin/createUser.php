<?php
declare(strict_types=1);
use App\Libs\AuditLog;
use App\Libs\Auth;
use App\Libs\DB;
use App\Libs\Session;
$actor=Auth::requirePermission('users.manage');
if ($_SERVER['REQUEST_METHOD']!=='POST' || !csrf_verify()) { http_response_code(419); exit('Invalid request.'); }
$username=trim((string)($_POST['username']??''));
$email=trim((string)($_POST['email']??''));
$displayName=trim((string)($_POST['display_name']??''));
$password=(string)($_POST['password']??'');
$roleId=filter_var($_POST['role_id']??null,FILTER_VALIDATE_INT);
try {
 if (!preg_match('/^[a-zA-Z0-9_.-]{3,80}$/',$username)) throw new RuntimeException('Username must be 3–80 characters and use letters, numbers, dots, underscores or hyphens.');
 if (!filter_var($email,FILTER_VALIDATE_EMAIL) || mb_strlen($email)>190) throw new RuntimeException('Enter a valid email address.');
 if ($displayName==='' || mb_strlen($displayName)>120) throw new RuntimeException('Enter a display name.');
 if (strlen($password)<12) throw new RuntimeException('Use a password with at least 12 characters.');
 if (!$roleId || DB::fetch('SELECT id FROM roles WHERE id=?',[$roleId])===null) throw new RuntimeException('Choose a valid staff role.');
 $id=DB::transaction(function(PDO $pdo) use($username,$email,$displayName,$password,$roleId):int {
  $q=$pdo->prepare("INSERT INTO users (username,email,password_hash,display_name,status) VALUES (?,?,?,?,'active')");
  $q->execute([$username,$email,password_hash($password,PASSWORD_DEFAULT),$displayName]);
  $id=(int)$pdo->lastInsertId();
  $pdo->prepare('INSERT INTO user_roles (user_id,role_id) VALUES (?,?)')->execute([$id,$roleId]);
  return $id;
 });
 AuditLog::write((int)$actor['id'],'users.create','user',$id,['username'=>$username,'role_id'=>$roleId]);
 Session::flash('success','Staff account created.');
} catch(Throwable $exception) {
 $message=$exception instanceof PDOException && (string)$exception->getCode()==='23000' ? 'That username or email address is already in use.' : $exception->getMessage();
 Session::flash('error',$message);
}
redirect('admin/users');
