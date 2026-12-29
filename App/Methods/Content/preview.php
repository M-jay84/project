<?php
declare(strict_types=1);
use App\Libs\Auth;
use App\Libs\DB;
Auth::requirePermission('content.view');
$content=DB::fetch('SELECT * FROM content_items WHERE id=?',[(int)$id]);
if($content===null){http_response_code(404);view('Errors/404',[],null);return;}
view('Content/preview',['pageTitle'=>'Preview: '.$content['title'],'content'=>$content],'admin');
