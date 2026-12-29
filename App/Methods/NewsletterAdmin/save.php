<?php
declare(strict_types=1);
use App\Libs\Auth;use App\Libs\DB;use App\Libs\Session;
$actor=Auth::requirePermission('newsletter.manage');if($_SERVER['REQUEST_METHOD']!=='POST'||!csrf_verify()){http_response_code(419);exit('Invalid request.');}
$title=trim((string)($_POST['title']??''));$subject=trim((string)($_POST['subject']??''));
if($title===''||$subject===''||mb_strlen($title)>255||mb_strlen($subject)>255){Session::flash('error','Enter a campaign title and email subject.');redirect('newsletter/manage');}
$id=DB::insert('INSERT INTO newsletter_campaigns (section,title,subject,status,created_by) VALUES ("adult",?,?,"draft",?)',[$title,$subject,(int)$actor['id']]);
App\Libs\AuditLog::write((int)$actor['id'],'newsletter.campaign_created','newsletter_campaign',(int)$id);
Session::flash('success','Campaign draft created. Sending is not connected to an email provider yet.');redirect('newsletter/manage');
