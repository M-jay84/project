<?php
declare(strict_types=1);
use App\Libs\AuditLog;
use App\Libs\Auth;
use App\Libs\DB;
use App\Libs\Session;
$actor=Auth::requirePermission('media.manage');
if($_SERVER['REQUEST_METHOD']!=='POST'||!csrf_verify()){http_response_code(419);exit('Invalid request.');}
$file=$_FILES['image']??null;$section=(string)($_POST['section']??'adult');$alt=trim((string)($_POST['alt_text']??''));
try{
 if(!in_array($section,['adult','kids'],true))throw new RuntimeException('Choose a valid section.');
 if(!is_array($file)||($file['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK)throw new RuntimeException('Choose an image to upload.');
 if((int)$file['size']<1||(int)$file['size']>5*1024*1024)throw new RuntimeException('Images must be no larger than 5 MB.');
 $tmp=(string)$file['tmp_name'];$mime=(new finfo(FILEINFO_MIME_TYPE))->file($tmp);
 $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];
 if(!isset($allowed[$mime])||@getimagesize($tmp)===false)throw new RuntimeException('Only valid JPG, PNG, WebP or GIF images are allowed.');
 $directory=APPROOT.'/storage/private/media';
 if(!is_dir($directory)&&!mkdir($directory,0750,true)&&!is_dir($directory))throw new RuntimeException('Private media folder could not be created.');
 $filename=bin2hex(random_bytes(24)).'.'.$allowed[$mime];$destination=$directory.'/'.$filename;
 if(!move_uploaded_file($tmp,$destination))throw new RuntimeException('The image could not be stored.');
 $size=getimagesize($destination);
 $mediaId=DB::insert('INSERT INTO media (section,media_type,storage_disk,storage_path,original_name,mime_type,file_size,width,height,alt_text,uploaded_by) VALUES (?, "image", "private", ?, ?, ?, ?, ?, ?, ?, ?)',[$section,'media/'.$filename,mb_substr(basename((string)$file['name']),0,255),$mime,(int)$file['size'],$size[0]??null,$size[1]??null,$alt?:null,(int)$actor['id']]);
 AuditLog::write((int)$actor['id'],'media.upload','media',(int)$mediaId);
 Session::flash('success','Image uploaded to the private media library.');
}catch(Throwable $exception){
 if(isset($destination)&&is_file($destination))unlink($destination);
 Session::flash('error',$exception->getMessage());
}
redirect('media');
