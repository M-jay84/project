<?php
declare(strict_types=1);
use App\Libs\Auth;use App\Libs\DB;use App\Libs\Session;
$editing=isset($id);Auth::requirePermission('commerce.manage');
$product=['id'=>null,'title'=>'','slug'=>'','description'=>'','product_type'=>'digital_download','status'=>'draft','currency'=>'GBP','price_minor'=>0,'fulfilment_method'=>'download','media_id'=>null];
if($editing){$product=DB::fetch('SELECT p.*,pf.media_id FROM products p LEFT JOIN product_files pf ON pf.product_id=p.id AND pf.is_primary=1 WHERE p.id=? AND p.section="adult"',[(int)$id]);if($product===null){http_response_code(404);view('Errors/404',[],null);return;}}
$media=DB::fetchAll('SELECT id,original_name FROM media WHERE section="adult" AND storage_disk="private" AND media_type="document" ORDER BY created_at DESC LIMIT 200');
view('Commerce/form',['pageTitle'=>$editing?'Edit product':'Create product','product'=>$product,'editing'=>$editing,'media'=>$media,'flashError'=>Session::pullFlash('error')],'admin');
