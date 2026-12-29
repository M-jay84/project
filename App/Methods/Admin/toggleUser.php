<?php
declare(strict_types=1);
use App\Libs\AuditLog;
use App\Libs\Auth;
use App\Libs\DB;
use App\Libs\Session;
$actor=Auth::requirePermission('users.manage');
if ($_SERVER['REQUEST_METHOD']!=='POST' || !csrf_verify()) { http_response_code(419); exit('Invalid request.'); }
$id=(int)$id;
if ($id<1 || $id===(int)$actor['id']) { Session::flash('error','You cannot change your own account status here.'); redirect('admin/users'); }
$user=DB::fetch('SELECT id,status FROM users WHERE id=?',[$id]);
if ($user===null) { Session::flash('error','Staff account not found.'); redirect('admin/users'); }
$status=$user['status']==='active'?'disabled':'active';
DB::run('UPDATE users SET status=? WHERE id=?',[$status,$id]);
AuditLog::write((int)$actor['id'],'users.status','user',$id,['status'=>$status]);
Session::flash('success','Staff account updated.');
redirect('admin/users');
