<?php
declare(strict_types=1);
use App\Libs\Auth;
use App\Libs\DB;
use App\Libs\Session;
Auth::requirePermission('dashboard.view');
$counts = [
'draft'=>DB::fetch("SELECT COUNT(*) AS total FROM content_items WHERE status='draft'")['total'] ?? 0,
'in_review'=>DB::fetch("SELECT COUNT(*) AS total FROM content_items WHERE status='in_review'")['total'] ?? 0,
'published'=>DB::fetch("SELECT COUNT(*) AS total FROM content_items WHERE status='published'")['total'] ?? 0,
'staff'=>DB::fetch("SELECT COUNT(*) AS total FROM users WHERE status='active'")['total'] ?? 0,
];
$recent=DB::fetchAll('SELECT id,title,section,status,updated_at FROM content_items ORDER BY updated_at DESC LIMIT 8');
view('Admin/dashboard',['pageTitle'=>'Administration','counts'=>$counts,'recent'=>$recent,'flashSuccess'=>Session::pullFlash('success'),'flashError'=>Session::pullFlash('error')],'admin');
