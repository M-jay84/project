<?php
declare(strict_types=1);
use App\Libs\Auth;
use App\Libs\DB;
use App\Libs\Session;
Auth::requirePermission('users.manage');
$users=DB::fetchAll('SELECT u.id,u.username,u.email,u.display_name,u.status,u.last_login_at,GROUP_CONCAT(r.name ORDER BY r.name SEPARATOR ", ") AS roles FROM users u LEFT JOIN user_roles ur ON ur.user_id=u.id LEFT JOIN roles r ON r.id=ur.role_id GROUP BY u.id ORDER BY u.created_at DESC');
$roles=DB::fetchAll('SELECT id,name,description FROM roles ORDER BY name');
view('Admin/users',['pageTitle'=>'Staff accounts','users'=>$users,'roles'=>$roles,'flashSuccess'=>Session::pullFlash('success'),'flashError'=>Session::pullFlash('error')],'admin');
