<?php
declare(strict_types=1);
use App\Libs\Auth;use App\Libs\DB;
Auth::requirePermission('distribution.approve');
$content=DB::fetchAll('SELECT id,title,section FROM content_items WHERE status="published" ORDER BY published_at DESC LIMIT 200');
view('Distribution/form',['pageTitle'=>'Prepare external post','content'=>$content],'admin');
