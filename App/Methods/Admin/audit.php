<?php
declare(strict_types=1);
use App\Libs\Auth;
use App\Libs\DB;
Auth::requirePermission('audit.view');
$logs=DB::fetchAll('SELECT a.action,a.entity_type,a.entity_id,a.details,a.created_at,u.username,u.display_name FROM audit_logs a LEFT JOIN users u ON u.id=a.user_id ORDER BY a.created_at DESC LIMIT 200');
view('Admin/audit',['pageTitle'=>'Audit log','logs'=>$logs],'admin');
