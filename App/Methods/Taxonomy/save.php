<?php
declare(strict_types=1);
use App\Libs\AuditLog;
use App\Libs\Auth;
use App\Libs\ContentManager;
use App\Libs\DB;
use App\Libs\Session;
$actor=Auth::requirePermission('taxonomy.manage');
if($_SERVER['REQUEST_METHOD']!=='POST'||!csrf_verify()){http_response_code(419);exit('Invalid request.');}
$type=(string)($_POST['type']??'');$name=trim((string)($_POST['name']??''));$description=trim((string)($_POST['description']??''));$section=(string)($_POST['section']??'adult');
try{
 if($name===''||mb_strlen($name)>160)throw new RuntimeException('Enter a name up to 160 characters.');
 $slug=ContentManager::slugify((string)($_POST['slug']??$name));
 if($type==='topic'){
  DB::run('INSERT INTO topics (name,slug,description) VALUES (?,?,?)',[$name,$slug,$description?:null]);
  $id=(int)DB::lastInsertId();
 }elseif($type==='category'){
  if(!in_array($section,['adult','kids'],true))throw new RuntimeException('Choose a valid section.');
  DB::run('INSERT INTO categories (name,slug,description,section) VALUES (?,?,?,?)',[$name,$slug,$description?:null,$section]);
  $id=(int)DB::lastInsertId();
 }else{throw new RuntimeException('Choose a valid taxonomy type.');}
 AuditLog::write((int)$actor['id'],'taxonomy.create',$type,$id);
 Session::flash('success',ucfirst($type).' created.');
}catch(Throwable $e){
 $message=$e instanceof PDOException&&(string)$e->getCode()==='23000'?'That slug is already in use.':$e->getMessage();
 Session::flash('error',$message);
}
redirect('taxonomy');
