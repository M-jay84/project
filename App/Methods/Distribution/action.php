<?php
declare(strict_types=1);
use App\Libs\AuditLog;use App\Libs\Auth;use App\Libs\DB;use App\Libs\Session;
$actor=Auth::requirePermission('distribution.approve');if($_SERVER['REQUEST_METHOD']!=='POST'||!csrf_verify()){http_response_code(419);exit('Invalid request.');}
$id=(int)$id;$action=(string)$action;$row=DB::fetch('SELECT id,status,section FROM distribution_items WHERE id=?',[$id]);if($row===null){Session::flash('error','Queue item not found.');redirect('distribution');}
if($action==='approve'&&$row['status']==='draft'){DB::run('UPDATE distribution_items SET status="approved",approved_by=? WHERE id=?',[(int)$actor['id'],$id]);}
elseif($action==='pause'&&in_array($row['status'],['approved','scheduled'],true)){DB::run('UPDATE distribution_items SET status="paused" WHERE id=?',[$id]);}
elseif($action==='draft'&&in_array($row['status'],['paused','approved'],true)){DB::run('UPDATE distribution_items SET status="draft",approved_by=NULL WHERE id=?',[$id]);}
else{Session::flash('error','That queue transition is not allowed.');redirect('distribution');}
AuditLog::write((int)$actor['id'],'distribution.'.$action,'distribution',$id);Session::flash('success','Queue item updated. External publishing is not connected.');redirect('distribution');
