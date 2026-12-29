<?php
declare(strict_types=1);
use App\Libs\Auth;
use App\Libs\DB;
use App\Libs\Session;
Auth::requirePermission('content.view');
$search=trim((string)($_GET['q']??'')); $status=trim((string)($_GET['status']??'')); $section=trim((string)($_GET['section']??''));
$sql='SELECT c.id,c.title,c.section,c.content_type,c.status,c.updated_at,u.display_name AS author_name FROM content_items c LEFT JOIN users u ON u.id=c.author_id WHERE 1=1';
$args=[];
if($search!==''){$sql.=' AND (c.title LIKE ? OR c.summary LIKE ?)';$args[]='%'.$search.'%';$args[]='%'.$search.'%';}
if(in_array($status,['draft','in_review','approved','scheduled','published','archived'],true)){$sql.=' AND c.status=?';$args[]=$status;}
if(in_array($section,['adult','kids'],true)){$sql.=' AND c.section=?';$args[]=$section;}
$sql.=' ORDER BY c.updated_at DESC LIMIT 100';
$items=DB::fetchAll($sql,$args);
view('Content/index',['pageTitle'=>'Content library','items'=>$items,'search'=>$search,'status'=>$status,'section'=>$section,'canCreate'=>Auth::can('content.create'),'canReview'=>Auth::can('content.review'),'canPublish'=>Auth::can('content.publish'),'canArchive'=>Auth::can('content.archive'),'flashSuccess'=>Session::pullFlash('success'),'flashError'=>Session::pullFlash('error')],'admin');
