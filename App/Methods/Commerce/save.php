<?php
declare(strict_types=1);
use App\Libs\Auth;use App\Libs\ProductManager;use App\Libs\Session;use App\Libs\DB;
$actor=Auth::requirePermission('commerce.manage');
if($_SERVER['REQUEST_METHOD']!=='POST'||!csrf_verify()){http_response_code(419);exit('Invalid request.');}
$destination=null;$mediaId=null;
try{
 $file=$_FILES['product_file']??null;
 if(is_array($file)&&($file['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE){
  if(($file['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK)throw new RuntimeException('The product file upload failed.');
  if((int)$file['size']<1||(int)$file['size']>50*1024*1024)throw new RuntimeException('Product files must be no larger than 50 MB.');
  $tmp=(string)$file['tmp_name'];$mime=(new finfo(FILEINFO_MIME_TYPE))->file($tmp);
  $allowed=['application/pdf'=>'pdf','application/epub+zip'=>'epub','application/zip'=>'zip'];
  if(!isset($allowed[$mime]))throw new RuntimeException('Only PDF, EPUB and ZIP product files are accepted.');
  $directory=APPROOT.'/storage/private/products';if(!is_dir($directory)&&!mkdir($directory,0750,true)&&!is_dir($directory))throw new RuntimeException('Private product storage could not be created.');
  $filename=bin2hex(random_bytes(24)).'.'.$allowed[$mime];$destination=$directory.'/'.$filename;
  if(!move_uploaded_file($tmp,$destination))throw new RuntimeException('The product file could not be stored.');
  $mediaId=(int)DB::insert('INSERT INTO media (section,media_type,storage_disk,storage_path,original_name,mime_type,file_size,uploaded_by) VALUES ("adult","document","private",?,?,?,?,?)',['products/'.$filename,mb_substr(basename((string)$file['name']),0,255),$mime,(int)$file['size'],(int)$actor['id']]);
  $_POST['media_id']=$mediaId;
 }
 $id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT);ProductManager::save($_POST,$id!==false&&$id>0?(int)$id:null,(int)$actor['id']);
 Session::flash('success','Product saved.');redirect('commerce');
}catch(Throwable $e){
 if($mediaId!==null){try{DB::run('DELETE FROM media WHERE id=? AND NOT EXISTS (SELECT 1 FROM product_files WHERE media_id=?)',[$mediaId,$mediaId]);}catch(Throwable $ignored){}}
 if($destination!==null&&is_file($destination))@unlink($destination);
 Session::flash('error',$e instanceof InvalidArgumentException||$e instanceof RuntimeException?$e->getMessage():'The product could not be saved.');
 redirect(isset($_POST['id'])?'commerce/edit/'.(int)$_POST['id']:'commerce/create');
}
