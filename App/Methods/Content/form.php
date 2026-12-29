<?php
declare(strict_types=1);
use App\Libs\Auth;
use App\Libs\DB;
use App\Libs\Session;
$editing=isset($id);
Auth::requirePermission($editing?'content.edit':'content.create');
$content=['id'=>null,'section'=>'adult','content_type'=>'article','title'=>'','slug'=>'','summary'=>'','body'=>'','seo_title'=>'','seo_description'=>'','canonical_url'=>'','featured_media_id'=>null,'tag_names'=>'','sources'=>'','rights_status'=>'unknown','licence_name'=>'','rights_holder'=>'','attribution'=>''];
$selectedTopics=[]; $selectedCategories=[];
if($editing){
 $content=DB::fetch('SELECT * FROM content_items WHERE id=?',[(int)$id]);
 if($content===null){http_response_code(404);view('Errors/404',[],null);return;}
 $selectedTopics=array_map('intval',array_column(DB::fetchAll('SELECT topic_id FROM content_topics WHERE content_id=?',[(int)$id]),'topic_id'));
 $selectedCategories=array_map('intval',array_column(DB::fetchAll('SELECT category_id FROM content_categories WHERE content_id=?',[(int)$id]),'category_id'));
 $content['tag_names']=implode(', ',array_column(DB::fetchAll('SELECT t.name FROM tags t INNER JOIN content_tags ct ON ct.tag_id=t.id WHERE ct.content_id=?',[(int)$id]),'name'));
 $content['sources']=implode("\n",array_map(static fn(array $r):string=>$r['title'].($r['source_url']?' | '.$r['source_url']:''),DB::fetchAll('SELECT s.title,s.source_url FROM sources s INNER JOIN content_sources cs ON cs.source_id=s.id WHERE cs.content_id=? ORDER BY cs.sort_order',[(int)$id])));
 $rights=DB::fetch('SELECT * FROM rights_records WHERE content_id=? AND media_id IS NULL ORDER BY id DESC LIMIT 1',[(int)$id]);
 if($rights!==null)$content=array_merge($content,$rights);
}
$topics=DB::fetchAll('SELECT id,name FROM topics ORDER BY name');
$categories=DB::fetchAll('SELECT id,name,section FROM categories ORDER BY section,sort_order,name');
$media=DB::fetchAll("SELECT id,original_name,alt_text FROM media WHERE media_type='image' ORDER BY created_at DESC LIMIT 100");
view('Content/form',['pageTitle'=>$editing?'Edit content':'Create content','content'=>$content,'editing'=>$editing,'topics'=>$topics,'categories'=>$categories,'media'=>$media,'selectedTopics'=>$selectedTopics,'selectedCategories'=>$selectedCategories,'flashError'=>Session::pullFlash('error')],'admin');
