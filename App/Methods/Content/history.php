<?php
declare(strict_types=1);
use App\Libs\Auth;
use App\Libs\DB;
Auth::requirePermission('content.view');
$content=DB::fetch('SELECT id,title FROM content_items WHERE id=?',[(int)$id]);
if($content===null){http_response_code(404);view('Errors/404',[],null);return;}
$revisions=DB::fetchAll('SELECT r.id,r.title,r.summary,r.revision_note,r.created_at,u.display_name FROM content_revisions r LEFT JOIN users u ON u.id=r.editor_id WHERE r.content_id=? ORDER BY r.created_at DESC LIMIT 100',[(int)$id]);
view('Content/history',['pageTitle'=>'Revision history','content'=>$content,'revisions'=>$revisions],'admin');
