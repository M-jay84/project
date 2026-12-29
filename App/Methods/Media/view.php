<?php
declare(strict_types=1);
use App\Libs\DB;
$id=filter_var($id??($params[0]??null),FILTER_VALIDATE_INT);
if(!$id){http_response_code(404);exit;}
$media=DB::fetch('SELECT m.storage_path,m.mime_type FROM media m WHERE m.id=? AND m.media_type="image" AND EXISTS (SELECT 1 FROM content_items c WHERE c.featured_media_id=m.id AND c.status="published" AND c.published_at<=UTC_TIMESTAMP() AND c.section=m.section) LIMIT 1',[(int)$id]);
if($media===null){http_response_code(404);exit;}
$base=realpath(APPROOT.'/storage/private');$file=realpath(APPROOT.'/storage/private/'.(string)$media['storage_path']);
if($base===false||$file===false||!str_starts_with($file,$base.DIRECTORY_SEPARATOR)||!is_file($file)){http_response_code(404);exit;}
if(!in_array($media['mime_type'],['image/jpeg','image/png','image/webp','image/gif'],true)){http_response_code(404);exit;}
header('Content-Type: '.$media['mime_type']);header('Content-Length: '.(string)filesize($file));header('X-Content-Type-Options: nosniff');header('Cache-Control: public, max-age=86400');readfile($file);
