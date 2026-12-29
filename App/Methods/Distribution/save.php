<?php
declare(strict_types=1);
use App\Libs\AuditLog;use App\Libs\Auth;use App\Libs\DB;use App\Libs\Session;
$actor=Auth::requirePermission('distribution.approve');
if($_SERVER['REQUEST_METHOD']!=='POST'||!csrf_verify()){http_response_code(419);exit('Invalid request.');}
$contentId=filter_var($_POST['content_id']??null,FILTER_VALIDATE_INT);$destination=(string)($_POST['destination']??'');$text=trim((string)($_POST['prepared_text']??''));$media=trim((string)($_POST['media_reference']??''));
if(!in_array($destination,['buffer','youtube','manual'],true)||$text===''||mb_strlen($text)>20000){Session::flash('error','Choose a destination and enter the prepared post text.');redirect('distribution/create');}
$section='adult';if($contentId!==false&&$contentId>0){$content=DB::fetch('SELECT id,section FROM content_items WHERE id=? AND status="published"',[(int)$contentId]);if($content===null){Session::flash('error','Choose published content.');redirect('distribution/create');}$section=(string)$content['section'];}
if($section==='kids'&&$destination!=='manual'){Session::flash('error','Children’s content must use a separate supervised manual review before any external platform publishing.');redirect('distribution/create');}
$id=DB::insert('INSERT INTO distribution_items (content_id,destination,section,status,prepared_text,media_reference) VALUES (?,?,?,"draft",?,?)',[$contentId!==false&&$contentId>0?(int)$contentId:null,$destination,$section,$text,$media?:null]);
AuditLog::write((int)$actor['id'],'distribution.created','distribution',(int)$id);
Session::flash('success','Prepared item saved as a draft. It is not published externally.');redirect('distribution');
