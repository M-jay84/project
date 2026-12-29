<?php
declare(strict_types=1);
use App\Libs\Auth;use App\Libs\DB;use App\Libs\Session;
Auth::requirePermission('distribution.approve');
$items=DB::fetchAll('SELECT d.*,c.title AS content_title,u.display_name AS approver_name FROM distribution_items d LEFT JOIN content_items c ON c.id=d.content_id LEFT JOIN users u ON u.id=d.approved_by ORDER BY d.created_at DESC LIMIT 200');
view('Distribution/index',['pageTitle'=>'External publishing queue','items'=>$items,'flashSuccess'=>Session::pullFlash('success'),'flashError'=>Session::pullFlash('error')],'admin');
