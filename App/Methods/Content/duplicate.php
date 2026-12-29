<?php
declare(strict_types=1);
use App\Libs\AuditLog;
use App\Libs\Auth;
use App\Libs\ContentManager;
use App\Libs\DB;
use App\Libs\Session;
$actor=Auth::requirePermission('content.create');
if($_SERVER['REQUEST_METHOD']!=='POST'||!csrf_verify()){http_response_code(419);exit('Invalid request.');}
$id=(int)$id;
$source=DB::fetch('SELECT * FROM content_items WHERE id=?',[$id]);
if($source===null){http_response_code(404);exit('Not found.');}
$data=$source;
$data['title']=$source['title'].' (copy)';
$data['slug']='';
$data['topic_ids']=array_column(DB::fetchAll('SELECT topic_id FROM content_topics WHERE content_id=?',[$id]),'topic_id');
$data['category_ids']=array_column(DB::fetchAll('SELECT category_id FROM content_categories WHERE content_id=?',[$id]),'category_id');
$data['tag_names']=implode(', ',array_column(DB::fetchAll('SELECT t.name FROM tags t INNER JOIN content_tags ct ON ct.tag_id=t.id WHERE ct.content_id=?',[$id]),'name'));
$data['sources']=implode("\n",array_map(static fn(array $r):string=>$r['title'].($r['source_url']?' | '.$r['source_url']:''),DB::fetchAll('SELECT s.title,s.source_url FROM sources s INNER JOIN content_sources cs ON cs.source_id=s.id WHERE cs.content_id=? ORDER BY cs.sort_order',[$id])));
$rights=DB::fetch('SELECT rights_status,licence_name,rights_holder,attribution FROM rights_records WHERE content_id=? AND media_id IS NULL ORDER BY id DESC LIMIT 1',[$id]);
if($rights!==null)$data=array_merge($data,$rights);
try{
 $newId=ContentManager::save($data,null,(int)$actor['id']);
 AuditLog::write((int)$actor['id'],'content.duplicate','content',$newId,['source_id'=>$id]);
 Session::flash('success','A new draft copy has been created.');
 redirect('content/edit/'.$newId);
}catch(Throwable $e){
 Session::flash('error','The content could not be duplicated.');
 redirect('content');
}
