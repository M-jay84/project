<?php
declare(strict_types=1);
use App\Libs\Auth;
use App\Libs\DB;
use App\Libs\Session;
Auth::requirePermission('media.manage');
$media=DB::fetchAll('SELECT id,section,original_name,mime_type,file_size,alt_text,created_at FROM media ORDER BY created_at DESC LIMIT 200');
view('Media/index',['pageTitle'=>'Media library','media'=>$media,'flashSuccess'=>Session::pullFlash('success'),'flashError'=>Session::pullFlash('error')],'admin');
